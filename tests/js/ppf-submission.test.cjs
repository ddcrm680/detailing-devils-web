const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const html = fs.readFileSync('resources/views/landing-pages/paint-protection-film/index.blade.php', 'utf8');
const script = [...html.matchAll(/<script>([\s\S]*?)<\/script>/g)].at(-1)[1]
    .replaceAll("@json(route('landing.ppf.thank-you'))", JSON.stringify('https://local.test/paint-protection-film/thank-you'))
    .replaceAll("@json(route('landing.ppf.store'))", JSON.stringify('https://local.test/paint-protection-film/enquiry'));
for (const [scenario, localOk, sheetOk] of [['success', true, true], ['sheet failure', true, false], ['local failure', false, true]]) {
    test(scenario, async () => {
        const fields = {_token:'synthetic-csrf',name:'Synthetic',phone:'9876543210',city:'Jaipur',car:'Test',message:'Test only',service:'PPF',gclid:'test',source:'google',page:'PPF'};
        const nodes = {gclid:{},source:{},submitBtn:{},submissionStatus:{}};
        let handler;
        nodes.leadForm = {addEventListener:(event, callback) => {handler=callback;}};
        const calls=[];
        const sandbox = {URL,URLSearchParams,Date,JSON,Object,Promise,Error,
            FormData: class {entries(){return Object.entries(fields);}},
            document:{getElementById:id=>nodes[id],querySelectorAll:()=>[]},
            location:{search:''},window:{location:{href:''}},sessionStorage:{setItem(){}},
            fetch:(url,options)=>{
                calls.push({url,options});
                if(url.includes('script.google.com')) return sheetOk ? Promise.resolve({type:'opaque'}) : Promise.reject(Error('mock failure'));
                return Promise.resolve({ok:localOk,json:async()=>({success:localOk,message:'Synthetic failure'})});
            }
        };
        vm.createContext(sandbox);vm.runInContext(script,sandbox);
        const event={preventDefault(){},target:{}};
        handler(event);handler(event);
        await new Promise(resolve=>setImmediate(resolve));
        assert.equal(calls.length,2);
        const sheet=calls.find(call=>call.url.includes('script.google.com'));
        const local=calls.find(call=>call.url.includes('local.test'));
        assert.equal(Object.keys(JSON.parse(sheet.options.body)).length,10);
        assert.equal(JSON.parse(sheet.options.body)._token,undefined);
        assert.equal(local.options.headers['X-CSRF-TOKEN'],'synthetic-csrf');
        assert.deepEqual(JSON.parse(sheet.options.body),JSON.parse(local.options.body));
        assert.equal(sandbox.window.location.href,localOk?'https://local.test/paint-protection-film/thank-you':'');
        if(!localOk) assert.match(nodes.submissionStatus.textContent,/may already have been sent/);
    });
}
