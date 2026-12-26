const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const html = fs.readFileSync('resources/views/landing-pages/paint-protection-film/index.blade.php', 'utf8');
const script = [...html.matchAll(/<script>([\s\S]*?)<\/script>/g)].at(-1)[1]
    .replaceAll("@json(route('landing.ppf.thank-you'))", JSON.stringify('https://local.test/paint-protection-film/thank-you'))
    .replaceAll("@json(route('landing.ppf.store'))", JSON.stringify('https://local.test/paint-protection-film/enquiry'));

async function setup({ localOk = true, sheetOk = true, phoneLibrary = true, phoneValid = true,
    phoneInit = Promise.resolve(), number = '+919876543210', country = 'in', historyState = null } = {}) {
    const fields = {
        _token: 'synthetic-csrf', name: 'Synthetic', phone: '9876543210', city: 'Jaipur',
        car: 'Test', message: 'Test only', service: 'PPF', gclid: 'test', source: 'google', page: 'PPF',
    };
    const phoneEvents = {};
    const phoneInput = {
        offsetWidth: 240, attributes: {}, focused: false,
        addEventListener(event, handler) { phoneEvents[event] = handler; },
        setAttribute(name, value) { this.attributes[name] = value; },
        removeAttribute(name) { delete this.attributes[name]; },
        focus() { this.focused = true; },
    };
    const nodes = { gclid: {}, source: {}, submitBtn: {}, submissionStatus: {}, 'ppf-phone': phoneInput, 'ppf-phone-error': {} };
    const dropdown = { style: {}, closest: () => ({}) };
    const listeners = {};
    let handler;
    let options;
    nodes.leadForm = { addEventListener(event, callback) { handler = callback; } };
    const calls = [];
    const history = { state: historyState, replaceState(value) { this.state = value; } };
    const sandbox = {
        URL, URLSearchParams, Date, JSON, Object, Promise, Error,
        FormData: class { entries() { return Object.entries(fields); } },
        document: { body: {}, getElementById: id => nodes[id], querySelectorAll: () => [], querySelector: () => dropdown },
        location: { search: '' }, sessionStorage: { setItem() {} },
        fetch(url, request) {
            calls.push({ url, options: request });
            if (url.includes('script.google.com')) {
                return sheetOk ? Promise.resolve({ type: 'opaque' }) : Promise.reject(Error('mock failure'));
            }
            return Promise.resolve({ ok: localOk, json: async () => ({ success: localOk, message: 'Synthetic failure' }) });
        },
    };
    sandbox.window = {
        location: { href: '' }, history,
        addEventListener(event, callback) { listeners[event] = callback; },
        intlTelInput: phoneLibrary ? (input, config) => {
            assert.equal(input, phoneInput);
            options = config;
            return {
                promise: typeof phoneInit === 'function' ? phoneInit() : phoneInit, isValidNumber: () => phoneValid, getNumber: () => number,
                getSelectedCountry: () => ({ iso2: country }),
            };
        } : undefined,
    };
    vm.createContext(sandbox);
    vm.runInContext(script, sandbox);
    await new Promise(resolve => setImmediate(resolve));
    return { sandbox, fields, calls, nodes, options, phoneEvents, dropdown, listeners, history,
        submit: () => handler({ preventDefault() {}, target: {} }) };
}

for (const [scenario, localOk, sheetOk] of [['success', true, true], ['sheet failure', true, false], ['local failure', false, true]]) {
    test(scenario, async () => {
        const page = await setup({ localOk, sheetOk });
        page.submit();
        page.submit();
        await new Promise(resolve => setImmediate(resolve));
        assert.equal(page.calls.length, 2);
        const sheet = page.calls.find(call => call.url.includes('script.google.com'));
        const local = page.calls.find(call => call.url.includes('local.test'));
        assert.equal(Object.keys(JSON.parse(sheet.options.body)).length, 10);
        assert.equal(JSON.parse(sheet.options.body)._token, undefined);
        assert.equal(local.options.headers['X-CSRF-TOKEN'], 'synthetic-csrf');
        assert.deepEqual(JSON.parse(sheet.options.body), JSON.parse(local.options.body));
        assert.equal(JSON.parse(local.options.body).phone, '+919876543210');
        assert.equal(page.sandbox.window.location.href, localOk ? 'https://local.test/paint-protection-film/thank-you' : '');
        if (!localOk) assert.match(page.nodes.submissionStatus.textContent, /may already have been sent/);
    });
}

test('PPF reuses one copy of the existing phone library and its international configuration', async () => {
    assert.equal(html.match(/intl-tel-input@29\.1\.2\/dist\/js\/intlTelInput\.min\.js/g)?.length, 1);
    assert.equal(html.match(/intl-tel-input@29\.1\.2\/dist\/css\/intlTelInput\.css/g)?.length, 1);
    assert.equal(html.includes('pattern="[0-9+ ]{10,15}"'), false);
    const page = await setup({ country: 'us', historyState: { ppfPhoneCountry: 'us' } });
    assert.equal(page.options.initialCountry, 'us');
    assert.equal(page.options.separateDialCode, true);
    assert.equal(page.options.strictMode, true);
    assert.equal(page.options.numberDisplayFormat, 'NATIONAL');
    assert.deepEqual(Array.from(page.options.allowedNumberTypes), ['MOBILE', 'FIXED_LINE_OR_MOBILE']);
    assert.equal(page.options.dropdownParent, page.sandbox.document.body);
    assert.equal(page.history.state.ppfPhoneCountry, 'us');
    page.phoneEvents['open:countryselector']();
    assert.equal(page.dropdown.style.width, '240px');
    page.listeners.resize();
    page.nodes['ppf-phone-error'].textContent = 'Invalid';
    page.phoneEvents.countrychange();
    assert.equal(page.nodes['ppf-phone-error'].textContent, '');
});

test('selected international number is identical in Sheets and Laravel requests', async () => {
    const page = await setup({ number: '+12025550123', country: 'us' });
    page.submit();
    await new Promise(resolve => setImmediate(resolve));
    assert.equal(page.calls.length, 2);
    for (const request of page.calls) assert.equal(JSON.parse(request.options.body).phone, '+12025550123');
});

for (const [reason, config, message] of [
    ['invalid number', { phoneValid: false }, /valid phone number/],
    ['missing library', { phoneLibrary: false }, /could not load/],
    ['loading utilities', { phoneInit: new Promise(() => {}) }, /is loading/],
    ['failed utilities', { phoneInit: () => Promise.reject(Error('mock load failure')) }, /could not load/],
]) {
    test(`${reason} prevents BOTH outgoing submissions`, async () => {
        const page = await setup(config);
        page.submit();
        assert.equal(page.calls.length, 0);
        assert.match(page.nodes['ppf-phone-error'].textContent, message);
        assert.equal(page.nodes['ppf-phone'].attributes['aria-invalid'], 'true');
        assert.equal(page.nodes['ppf-phone'].focused, true);
        assert.equal(page.nodes.submitBtn.disabled, false);
        page.phoneEvents.input();
        assert.equal(page.nodes['ppf-phone-error'].textContent, '');
        assert.equal(page.nodes['ppf-phone'].attributes['aria-invalid'], undefined);
    });
}
