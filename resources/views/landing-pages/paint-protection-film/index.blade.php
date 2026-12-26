<!DOCTYPE html>
<html lang="en">
<head>
@php
    $ppfGtmId = config('services.ppf_gtm_id');
    $ppfGtmEnabled = is_string($ppfGtmId) && preg_match('/\AGTM-[A-Z0-9]+\z/', $ppfGtmId) === 1;
@endphp
@if ($ppfGtmEnabled)
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer',@json($ppfGtmId));</script>
<!-- End Google Tag Manager -->
@endif
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Paint Protection Film (PPF) — Detailing Devils | Dragon PPF · From ₹70,000</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@29.1.2/dist/css/intlTelInput.css">
<style>
  :root{
    --bg:#f4f5f7; --card:#ffffff; --soft:#eef1f4;
    --ink:#1a1a1a; --mut:#6b7280; --line:#e4e7ec;
    --accent:#e11d2a; --accent2:#b3121d; --glow:rgba(225,29,42,.28);
    --wa:#1faa53; --note:#fff7ed; --noteline:#fdba74; --noteink:#9a3412;
  }
  *{margin:0;padding:0;box-sizing:border-box}
  html{scroll-behavior:smooth}
  body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--ink);line-height:1.55;-webkit-font-smoothing:antialiased}
  .wrap{max-width:1080px;margin:0 auto;padding:0 18px}
  a{text-decoration:none;color:inherit}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:800;border-radius:12px;padding:14px 22px;font-size:15px;cursor:pointer;border:none;transition:.15s}
  .btn-red{background:linear-gradient(180deg,#f0333f,var(--accent));color:#fff;box-shadow:0 8px 22px var(--glow)}
  .btn-red:hover{transform:translateY(-1px)}
  .btn-wa{background:var(--wa);color:#fff}
  .btn-dark{background:var(--ink);color:#fff}
  .btn-ghost{background:#fff;color:var(--ink);border:1.5px solid var(--line)}

  /* header */
  header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
  .nav{display:flex;align-items:center;justify-content:space-between;height:64px;gap:12px}
  .logo{display:flex;align-items:center;gap:10px}
  .logo img{height:36px;width:auto;display:block}
  .nav .right{display:flex;align-items:center;gap:12px}
  .nav .ph{color:var(--ink);font-weight:800;font-size:14px;white-space:nowrap}
  @media(max-width:640px){.nav .ph{display:none}}

  /* hero */
  .hero{position:relative;background:var(--ink);color:#fff;overflow:hidden}
  .hero::before{content:"";position:absolute;inset:0;background:radial-gradient(760px 360px at 80% -10%,rgba(225,29,42,.30),transparent 60%);pointer-events:none}
  .hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:36px;align-items:center;position:relative;padding:54px 0 50px}
  @media(max-width:880px){.hero-grid{grid-template-columns:1fr;gap:26px}}
  .eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:11.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#ffd9dc;border:1px solid #3a2a2c;background:rgba(225,29,42,.12);padding:7px 13px;border-radius:999px;margin-bottom:18px}
  .hero h1{font-size:42px;line-height:1.06;font-weight:900;letter-spacing:-.025em}
  @media(max-width:640px){.hero h1{font-size:30px}}
  .hero h1 em{color:#ff5460;font-style:normal}
  .hero .tagline{color:#9aa0a8;margin-top:8px;font-weight:600;letter-spacing:.14em;font-size:12px;text-transform:uppercase}
  .pricebar{display:flex;align-items:baseline;gap:10px;margin:22px 0 6px;flex-wrap:wrap}
  .pricebar .from{color:#9aa0a8;font-size:14px}
  .pricebar .amt{font-size:36px;font-weight:900;color:#fff}
  .pricebar .unit{color:#9aa0a8;font-size:14px;font-weight:700}
  .hero p.sub{color:#d6d9de;font-size:16px;margin-bottom:22px;max-width:520px}
  .hero .cta{display:flex;gap:12px;flex-wrap:wrap}
  .hero .microtrust{margin-top:20px;display:flex;gap:20px;flex-wrap:wrap;color:#9aa0a8;font-size:13px;font-weight:600}
  .hero .microtrust b{color:#fff}
  .hero-media{position:relative;aspect-ratio:4/3;border-radius:18px;overflow:hidden;border:1px solid #333;background:#000;box-shadow:0 20px 50px rgba(0,0,0,.4)}
  .hero-media video{width:100%;height:100%;object-fit:cover;display:block}

  /* trust strip */
  .strip{background:var(--card);border-bottom:1px solid var(--line)}
  .strip-in{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;padding:22px 0;text-align:center}
  @media(max-width:640px){.strip-in{grid-template-columns:repeat(2,1fr);gap:20px 8px}}
  .strip .n{font-size:24px;font-weight:900;color:var(--ink)}
  .strip .n span{color:var(--accent)}
  .strip .l{color:var(--mut);font-size:12.5px;font-weight:600;margin-top:3px}

  section{padding:50px 0}
  .h2{font-size:28px;font-weight:900;letter-spacing:-.015em;margin-bottom:7px}
  .h2 em{color:var(--accent);font-style:normal}
  .lead{color:var(--mut);font-size:15px;max-width:640px;margin-bottom:28px}

  .why{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
  @media(max-width:880px){.why{grid-template-columns:repeat(2,1fr)}}
  @media(max-width:480px){.why{grid-template-columns:1fr}}
  .wcard{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:20px;box-shadow:0 1px 3px rgba(16,24,40,.04);transition:.15s}
  .wcard:hover{box-shadow:0 10px 26px rgba(16,24,40,.09);transform:translateY(-2px)}
  .wcard .ic{width:44px;height:44px;border-radius:12px;background:#fdecec;color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:21px;margin-bottom:13px}
  .wcard h3{font-size:16px;font-weight:800;margin-bottom:6px}
  .wcard p{color:var(--mut);font-size:13.5px}

  .band{background:var(--soft);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
  .band-grid{display:grid;grid-template-columns:1fr 1fr;gap:34px;align-items:center}
  @media(max-width:820px){.band-grid{grid-template-columns:1fr;gap:22px}}
  .band-media{position:relative;aspect-ratio:16/11;border-radius:16px;overflow:hidden;border:1px solid var(--line);background:#000}
  .band-media video{width:100%;height:100%;object-fit:cover;display:block}
  .feat-list{list-style:none}
  .feat-list li{display:flex;gap:13px;align-items:flex-start;margin-bottom:17px}
  .feat-list .ic{width:38px;height:38px;border-radius:10px;background:linear-gradient(145deg,#f0333f,var(--accent));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;flex-shrink:0;box-shadow:0 6px 16px var(--glow)}
  .feat-list h3{font-size:16px;font-weight:800}
  .feat-list p{color:var(--mut);font-size:13.5px}

  /* single package */
  .pkg{max-width:440px;margin:0 auto}
  .pcard{background:var(--card);border:1px solid var(--accent);border-radius:18px;padding:30px 26px;position:relative;box-shadow:0 0 0 1px var(--accent),0 18px 44px var(--glow);text-align:center}
  .pcard .badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:var(--accent);color:#fff;font-size:11px;font-weight:800;padding:5px 14px;border-radius:999px;letter-spacing:.05em}
  .pcard .pt{font-size:16px;font-weight:800;color:var(--ink);margin-top:4px}
  .pcard .pdesc{color:var(--mut);font-size:13px;margin-top:3px}
  .pcard .pp{font-size:40px;font-weight:900;margin:14px 0 2px;color:var(--ink)}
  .pcard .pp .cur{font-size:22px;vertical-align:top;line-height:1.6}
  .pcard .pp small{font-size:14px;color:var(--mut);font-weight:700}
  .pcard ul{list-style:none;margin:16px 0 22px;text-align:left;display:inline-block}
  .pcard li{font-size:14px;color:#3f4652;padding:7px 0 7px 26px;position:relative}
  .pcard li::before{content:"✓";position:absolute;left:0;color:var(--accent);font-weight:900}
  .pcard .btn{width:100%}
  .pricenote{color:var(--mut);font-size:12.5px;margin-top:18px;text-align:center}

  .warr{background:var(--note);border:1px solid var(--noteline);border-radius:20px;padding:30px;display:flex;gap:24px;align-items:center;flex-wrap:wrap;justify-content:center;text-align:center}
  .warr .big{font-size:42px;font-weight:900;color:var(--accent)}
  .warr .lab{color:var(--noteink);font-size:14px;margin-top:2px;font-weight:700}
  .warr .txt{flex:1;min-width:260px;text-align:left}
  .warr h3{font-size:20px;font-weight:800;margin-bottom:6px;color:var(--noteink)}
  .warr p{color:#a85a2e;font-size:14px}

  .proc{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
  @media(max-width:760px){.proc{grid-template-columns:repeat(2,1fr)}}
  .pstep{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:20px;text-align:center;box-shadow:0 1px 3px rgba(16,24,40,.04)}
  .pstep .num{width:40px;height:40px;border-radius:50%;background:var(--ink);color:#fff;font-weight:900;display:flex;align-items:center;justify-content:center;margin:0 auto 13px;font-size:16px}
  .pstep h3{font-size:15px;font-weight:800;margin-bottom:4px}
  .pstep p{color:var(--mut);font-size:13px}

  /* video wall (Our Work) */
  .vwall{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
  @media(max-width:900px){.vwall{grid-template-columns:repeat(2,1fr)}}
  @media(max-width:560px){.vwall{grid-template-columns:1fr 1fr}}
  .vitem{background:var(--card);border:1px solid var(--line);border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(16,24,40,.05)}
  .vitem video{width:100%;aspect-ratio:9/16;object-fit:cover;display:block;background:#000;cursor:pointer}
  .vitem .cap{font-size:12px;font-weight:700;color:#3f4652;padding:9px 11px}

  .faq details{border-bottom:1px solid var(--line);padding:15px 0}
  .faq summary{font-weight:700;font-size:15.5px;cursor:pointer;list-style:none;display:flex;justify-content:space-between;align-items:center;gap:12px}
  .faq summary::-webkit-details-marker{display:none}
  .faq summary::after{content:"+";color:var(--accent);font-size:22px;font-weight:400}
  .faq details[open] summary::after{content:"–"}
  .faq p{color:var(--mut);font-size:14px;padding-top:10px}

  .formsec{background:var(--soft);border-top:1px solid var(--line)}
  .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start}
  @media(max-width:860px){.form-grid{grid-template-columns:1fr}}
  .form-left h2{font-size:29px;font-weight:900;margin-bottom:10px}
  .form-left h2 em{color:var(--accent);font-style:normal}
  .form-left p{color:var(--mut);font-size:15px;margin-bottom:22px}
  .flist{list-style:none}
  .flist li{display:flex;gap:11px;align-items:flex-start;margin-bottom:14px;font-size:14.5px}
  .flist .ic{width:28px;height:28px;border-radius:8px;background:#e3f4ea;color:var(--wa);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:800}
  .leadform{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:26px;box-shadow:0 14px 40px rgba(16,24,40,.1)}
  .leadform h3{font-size:18px;font-weight:800;margin-bottom:4px}
  .leadform .sm{color:var(--mut);font-size:13px;margin-bottom:17px}
  .field{margin-bottom:13px}
  .field label{display:block;font-size:12.5px;font-weight:700;color:var(--mut);margin-bottom:6px}
  .field input,.field textarea{width:100%;background:#fff;border:1px solid #d5d9e0;border-radius:10px;padding:12px 13px;color:var(--ink);font-size:14.5px;font-family:inherit}
  .field input:focus,.field textarea:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--glow)}
  .field textarea{resize:vertical;min-height:62px}
  .ppf-phone-field{min-width:0}
  @media(max-width:480px){.leadform .ppf-phone-row{grid-template-columns:1fr}}
  .ppf-phone.iti--input-container{width:100%;min-width:0}
  .ppf-phone{font-family:inherit;font-size:14.5px;--iti-border-color:#d5d9e0;--iti-border-radius:10px;--iti-country-selector-bg:#fff;--iti-hover-color:var(--soft)}
  .ppf-phone .iti__country-selector{max-width:calc(100vw - 36px)}
  .ppf-phone.iti--fullscreen-popup{padding-inline:var(--iti-mobile-popup-margin)!important}
  .ppf-phone .iti__search-input{min-height:44px;font:inherit}
  .ppf-phone .iti__selected-country:focus-visible{outline:2px solid var(--accent);outline-offset:-2px}
  #ppf-phone-error{display:block;color:var(--accent);font-size:12px;margin-top:5px}
  #ppf-phone-error:empty{display:none}
  .two{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .leadform .btn{width:100%;margin-top:6px;font-size:16px;padding:15px}
  .consent{color:#9aa0a8;font-size:11.5px;margin-top:10px;text-align:center}

  .mbar{position:fixed;bottom:0;left:0;right:0;z-index:60;display:none;gap:10px;padding:10px 14px;background:rgba(255,255,255,.97);backdrop-filter:blur(8px);border-top:1px solid var(--line);box-shadow:0 -6px 18px rgba(16,24,40,.06)}
  .mbar .btn{flex:1;padding:13px}
  @media(max-width:760px){.mbar{display:flex} body{padding-bottom:72px}}

  footer{background:var(--ink);color:#c7cace;padding:34px 0 44px;font-size:13px}
  footer .logo{margin-bottom:12px}
  footer .logo img{height:40px}

  /* Responsive campaign polish; desktop layout remains unchanged. */
  #quote{scroll-margin-top:80px}
  @media(max-width:880px){
    section{padding:36px 0}
    .nav .btn{min-height:44px}
    .hero{padding:0}
    .hero-grid{padding:36px 18px 32px;gap:24px}
    .hero h1{font-size:clamp(28px,7.5vw,34px);line-height:1.1}
    .eyebrow{padding:6px 10px;letter-spacing:.08em;margin-bottom:14px}
    .pricebar{gap:6px 10px;margin:18px 0 6px}
    .pricebar .amt{font-size:clamp(30px,8vw,36px)}
    .hero p.sub{font-size:15px;line-height:1.6;margin-bottom:18px}
    .hero .cta{max-width:440px;gap:10px}
    .hero .cta .btn{flex:1 1 140px;min-height:48px;padding:13px 16px}
    .hero .microtrust{gap:8px 16px;margin-top:16px;font-size:12.5px}
    .hero-media{width:100%;max-width:560px;justify-self:center}
    .h2{font-size:clamp(25px,6.5vw,28px);line-height:1.2}
    .lead{font-size:14px;line-height:1.6;margin-bottom:22px}
    .why,.proc,.vwall{gap:12px}
    .wcard{padding:16px}
    .feat-list li:last-child{margin-bottom:0}
    .pcard{padding:24px 18px}
    .pcard .pp{font-size:36px}
    .warr{padding:22px 20px;gap:16px}
    .warr .txt{min-width:0;flex:1 1 220px}
    .warr .big{font-size:36px}
    .pstep{padding:16px 12px}
    .vitem .cap{padding:9px 10px;font-size:12.5px;line-height:1.4;min-height:53px}
    .form-grid{gap:24px}
    .form-left h2{font-size:27px;line-height:1.2}
    .form-left p{margin-bottom:18px}
    .flist li{margin-bottom:12px}
    .leadform{padding:22px 20px}
    .field label{font-size:13px}
    .field input,.field textarea,.ppf-phone,.ppf-phone .iti__search-input{font-size:16px}
    .field input,.field textarea{scroll-margin-top:90px;scroll-margin-bottom:calc(90px + env(safe-area-inset-bottom,0px))}
    .consent{font-size:12.5px;color:var(--mut);line-height:1.6}
    .faq details{padding:0}
    .faq summary{min-height:48px;padding:12px 0;font-size:15px}
    .faq p{padding:0 0 14px;font-size:14px}
    footer{padding:28px 0;font-size:14px}
    footer a{display:inline-flex;align-items:center;min-height:44px;vertical-align:middle}
  }
  @media(min-width:700px) and (max-width:900px){
    .vwall{grid-template-columns:repeat(3,minmax(0,1fr))}
  }
  @media(max-width:760px){
    body{padding-bottom:calc(72px + env(safe-area-inset-bottom,0px))}
    .mbar{padding-bottom:calc(10px + env(safe-area-inset-bottom,0px));padding-left:max(14px,env(safe-area-inset-left,0px));padding-right:max(14px,env(safe-area-inset-right,0px))}
    .mbar .btn{min-height:48px}
    .formsec:focus-within ~ .mbar{display:none}
  }
  @media(max-width:359px){
    .proc{grid-template-columns:1fr}
    .pstep{display:grid;grid-template-columns:36px minmax(0,1fr);column-gap:12px;padding:14px;text-align:left}
    .pstep .num{grid-row:1/3;width:36px;height:36px;margin:0}
    .pstep h3{margin-bottom:3px}
    .pstep p{grid-column:2}
  }
</style>
</head>
<body>
@if ($ppfGtmEnabled)
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $ppfGtmId }}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@endif

<header>
  <div class="wrap nav">
    <div class="logo">
      <img src="{{ asset('img/logo.png') }}" alt="Detailing Devils">
    </div>
    <div class="right">
      <a class="ph" href="tel:+919599587023">📞 +91 95995 87023</a>
      <a class="btn btn-red" style="padding:10px 18px" href="#quote">Get Quote</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow">🛡️ Dragon PPF · Self-Healing · 5-Year Warranty</span>
      <h1>Paint Protection Film<br><em>Invisible armour</em> for your car</h1>
      <div class="tagline">A Blend of Perfection &amp; Protection</div>
      <div class="pricebar"><span class="from">Full Car PPF</span><span class="amt">From ₹70,000</span><span class="unit">· final price on quote</span></div>
      <p class="sub">Dragon PPF — a crystal-clear, self-healing film that guards your paint from stone chips, scratches and swirls, keeping that showroom gloss for years. Fitted by trained specialists in a dust-free bay.</p>
      <div class="cta">
        <a class="btn btn-red" href="#quote">Get My Quote →</a>
        <a class="btn btn-wa" href="https://wa.me/919599587023?text=Hi%2C%20I%20want%20a%20PPF%20quote">💬 WhatsApp Us</a>
      </div>
      <div class="microtrust">
        <div>Since <b>2016</b></div>
        <div><b>150+</b> studios</div>
        <div><b>Dragon PPF</b></div>
        <div><b>5-yr</b> warranty</div>
      </div>
    </div>
    <div class="hero-media">
      <video src="{{ asset('ppf-assets/videos/hilux.mp4') }}" autoplay muted loop playsinline preload="metadata"></video>
    </div>
  </div>
</section>

<!-- TRUST STRIP -->
<div class="strip"><div class="wrap strip-in">
  <div><div class="n">2016</div><div class="l">Serving India since</div></div>
  <div><div class="n">150<span>+</span></div><div class="l">Studios nationwide</div></div>
  <div><div class="n">Dragon<span> PPF</span></div><div class="l">Genuine film</div></div>
  <div><div class="n">5<span>-yr</span></div><div class="l">Film warranty</div></div>
</div></div>

<!-- WHY -->
<section>
  <div class="wrap">
    <div class="h2">Why protect with <em>Detailing Devils</em></div>
    <p class="lead">India's leading detailing &amp; nano-ceramic brand — the same standards that protect luxury cars across 150+ studios.</p>
    <div class="why">
      <div class="wcard"><div class="ic">✨</div><h3>Self-healing film</h3><p>Minor swirls &amp; scratches vanish with the sun's heat — the surface stays flawless.</p></div>
      <div class="wcard"><div class="ic">🛡️</div><h3>Genuine Dragon PPF</h3><p>Premium Dragon PPF film — no cheap, yellowing imports.</p></div>
      <div class="wcard"><div class="ic">📜</div><h3>5-year warranty</h3><p>Manufacturer-backed warranty covering yellowing, cracking &amp; peeling.</p></div>
      <div class="wcard"><div class="ic">🎯</div><h3>Precision install</h3><p>Computer-cut patterns, dust-free bay, trained specialists — zero-edge finish.</p></div>
    </div>
  </div>
</section>

<!-- FEATURE BAND -->
<div class="band"><section><div class="wrap band-grid">
  <div class="band-media">
    <video src="{{ asset('ppf-assets/videos/lexus.mp4') }}" autoplay muted loop playsinline preload="metadata"></video>
  </div>
  <div>
    <div class="h2" style="margin-bottom:18px">Real protection, <em>invisible finish</em></div>
    <ul class="feat-list">
      <li><div class="ic">1</div><div><h3>Stops stone chips &amp; scratches</h3><p>An impact-absorbing layer takes the damage so your paint doesn't.</p></div></li>
      <li><div class="ic">2</div><div><h3>Keeps resale value high</h3><p>Original factory paint stays pristine underneath — buyers pay more.</p></div></li>
      <li><div class="ic">3</div><div><h3>Hydrophobic &amp; easy to clean</h3><p>Dirt and water slide off; washing takes minutes, not hours.</p></div></li>
    </ul>
  </div>
</div></section></div>

<!-- PACKAGE (single) -->
<section>
  <div class="wrap">
    <div class="h2" style="text-align:center">Full Car <em>PPF Package</em></div>
    <p class="lead" style="margin:0 auto 28px;text-align:center">Complete Dragon PPF protection for your car. Final price depends on model &amp; film grade — share your car for an exact quote.</p>
    <div class="pkg">
      <div class="pcard">
        <span class="badge">DRAGON PPF</span>
        <div class="pt">Full Body PPF</div>
        <div class="pdesc">Edge-to-edge paint protection</div>
        <div class="pp"><span class="cur">₹</span>70,000<small> onwards</small></div>
        <ul>
          <li>Full-body Dragon PPF coverage</li>
          <li>Self-healing, gloss or matte finish</li>
          <li>5-year manufacturer warranty</li>
          <li>Hydrophobic, stain &amp; UV resistant</li>
          <li>Computer-cut, dust-free install</li>
        </ul>
        <a class="btn btn-red" href="#quote">Get My Exact Quote →</a>
      </div>
    </div>
    <p class="pricenote">Price varies by car size &amp; coverage. Share your car model on WhatsApp for an exact quote in minutes.</p>
  </div>
</section>

<!-- WARRANTY HIGHLIGHT -->
<section style="background:var(--card);border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
  <div class="wrap">
    <div class="warr">
      <div><div class="big">5 yrs</div><div class="lab">Dragon PPF warranty</div></div>
      <div class="txt">
        <h3>Backed by a written warranty</h3>
        <p>Genuine Dragon PPF means a manufacturer-backed 5-year warranty against yellowing, cracking, bubbling and peeling — not a verbal promise.</p>
      </div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section>
  <div class="wrap">
    <div class="h2">Our <em>install process</em></div>
    <p class="lead">Precision work — the reason the finish is flawless and lasts.</p>
    <div class="proc">
      <div class="pstep"><div class="num">1</div><h3>Inspect &amp; prep</h3><p>Paint decontaminated and cleaned to a perfect surface.</p></div>
      <div class="pstep"><div class="num">2</div><h3>Computer-cut film</h3><p>Dragon PPF cut to your exact model for a seamless fit.</p></div>
      <div class="pstep"><div class="num">3</div><h3>Precision install</h3><p>Film applied &amp; wrapped edge-to-edge in a dust-free bay.</p></div>
      <div class="pstep"><div class="num">4</div><h3>Cure &amp; QC</h3><p>Cured, inspected and handed over gleaming.</p></div>
    </div>
  </div>
</section>

<!-- OUR WORK (self-hosted videos) -->
<section style="background:var(--soft);border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
  <div class="wrap">
    <div class="h2">Our <em>work</em></div>
    <p class="lead">Real Dragon PPF jobs from our studios — tap any clip to play.</p>
    <div class="vwall">
      <div class="vitem"><video src="{{ asset('ppf-assets/videos/hilux.mp4') }}" controls playsinline preload="none"></video><div class="cap">Toyota Hilux · Dragon PPF</div></div>
      <div class="vitem"><video src="{{ asset('ppf-assets/videos/defender.mp4') }}" controls playsinline preload="none"></video><div class="cap">Land Rover Defender · Dragon PPF</div></div>
      <div class="vitem"><video src="{{ asset('ppf-assets/videos/kushaq.mp4') }}" controls playsinline preload="none"></video><div class="cap">Skoda Kushaq · Dragon PPF</div></div>
      <div class="vitem"><video src="{{ asset('ppf-assets/videos/fortuner.mp4') }}" controls playsinline preload="none"></video><div class="cap">Toyota Fortuner · Dragon PPF</div></div>
      <div class="vitem"><video src="{{ asset('ppf-assets/videos/dragon-ppf.mp4') }}" controls playsinline preload="none"></video><div class="cap">Dragon PPF · Built tough</div></div>
      <div class="vitem"><video src="{{ asset('ppf-assets/videos/lexus.mp4') }}" controls playsinline preload="none"></video><div class="cap">Lexus · Dragon PPF</div></div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section style="background:var(--soft);border-top:1px solid var(--line)">
  <div class="wrap" style="max-width:760px">
    <div class="h2">PPF <em>questions</em></div>
    <div class="faq" style="margin-top:18px">
      <details open><summary>How long does PPF last?</summary><p>Dragon PPF comes with a 5-year manufacturer-backed warranty and lasts for years with normal care.</p></details>
      <details><summary>Does it really self-heal?</summary><p>Yes — light swirls and fine scratches disappear with heat (sun or warm water) as the film's top layer re-levels.</p></details>
      <details><summary>How long does the install take?</summary><p>It depends on coverage and your car — most jobs are ready in a day or two. We'll confirm the exact timeline when you book.</p></details>
      <details><summary>Will it damage my paint later?</summary><p>No — quality film is designed to be safely removable, leaving your original paint intact.</p></details>
    </div>
  </div>
</section>

<!-- FORM -->
<section class="formsec" id="quote">
  <div class="wrap form-grid">
    <div class="form-left">
      <h2>Get your <em>free PPF quote</em></h2>
      <p>Fill this and our team will WhatsApp you an exact price for your car. No obligation.</p>
      <ul class="flist">
        <li><span class="ic">✓</span><div><b>Instant response</b> — we reply on WhatsApp within minutes during studio hours.</div></li>
        <li><span class="ic">✓</span><div><b>Exact price for your model</b> — tell us the car, get a firm quote.</div></li>
        <li><span class="ic">✓</span><div><b>Backed by 150+ studios</b> — a brand you can trust since 2016.</div></li>
      </ul>
    </div>

    <div class="leadform">
      <form id="leadForm" method="POST" action="{{ route('landing.ppf.store') }}">
        @csrf
        <h3>Request a call back</h3>
        <div class="sm">Your details are safe with us.</div>

        <div class="field"><label>Full Name *</label><input type="text" name="name" required placeholder="Your name"></div>
        <div class="two ppf-phone-row">
          <div class="field ppf-phone-field">
            <label for="ppf-phone">Phone / WhatsApp *</label>
            <input type="tel" id="ppf-phone" name="phone" required autocomplete="tel" inputmode="tel" aria-describedby="ppf-phone-error">
            <span id="ppf-phone-error" role="alert"></span>
          </div>
          <div class="field"><label>City</label><input type="text" name="city" placeholder="e.g. Delhi"></div>
        </div>
        <div class="field"><label>Car Make &amp; Model</label><input type="text" name="car" placeholder="e.g. Toyota Fortuner"></div>
        <div class="field"><label>Anything else?</label><textarea name="message" placeholder="e.g. Want full-body Dragon PPF, new car"></textarea></div>

        <input type="hidden" name="service" value="PPF">
        <input type="hidden" name="gclid" id="gclid">
        <input type="hidden" name="source" id="source">
        <input type="hidden" name="page" value="PPF">

        <button type="submit" class="btn btn-red" id="submitBtn" disabled>Get My Free Quote →</button>
        <p id="submissionStatus" role="status" aria-live="polite"></p>
        <noscript>JavaScript is required to send this enquiry. Please call or WhatsApp us instead.</noscript>
        <div class="consent">By submitting you agree to be contacted about your enquiry.</div>
      </form>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="logo"><img src="{{ asset('img/logo.png') }}" alt="Detailing Devils"></div>
    <div>India's leading detailing &amp; nano-ceramic coating brand since 2016 · 150+ studios nationwide · Dragon PPF.</div>
    <div style="margin-top:10px">📞 <a href="tel:+919599587023" style="color:#fff">+91 95995 87023</a> &nbsp;·&nbsp; 💬 <a href="https://wa.me/919599587023" style="color:#fff">WhatsApp</a> &nbsp;·&nbsp; <a href="https://www.detailingdevils.com/" style="color:#c7cace;text-decoration:underline">detailingdevils.com</a> &nbsp;·&nbsp; <a href="{{ route('legal.privacy') }}" style="color:#c7cace;text-decoration:underline">Privacy Policy</a></div>
  </div>
</footer>

<div class="mbar">
  <a class="btn btn-wa" href="https://wa.me/919599587023?text=Hi%2C%20I%20want%20a%20PPF%20quote">💬 WhatsApp</a>
  <a class="btn btn-red" href="#quote">Get Quote</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@29.1.2/dist/js/intlTelInput.min.js"></script>
<script>
  // capture gclid / source for Google Ads lead tracking
  (function(){
    var p = new URLSearchParams(location.search);
    var gclid = p.get('gclid') || '';
    document.getElementById('gclid').value = gclid;
    document.getElementById('source').value = p.get('utm_source') || document.referrer || 'direct';
    if(gclid){
      document.querySelectorAll('a[href^="https://wa.me"]').forEach(function(a){
        var whatsapp = new URL(a.href);
        whatsapp.searchParams.set('text', (whatsapp.searchParams.get('text') || 'Hi, I want a PPF quote') + ' (ref:' + gclid + ')');
        a.href = whatsapp.href;
      });
    }
  })();

  // ====== PASTE YOUR GOOGLE APPS SCRIPT WEB APP URL BELOW (see INTEGRATION.md) ======
  var SHEET_ENDPOINT = "https://script.google.com/macros/s/AKfycbyA3FUKqjQwBrvGvBoaeh6B0cPV5TSWKM9LqAjyzMOJj2pLAEHVz9H6G9qQ1m0qBqA/exec";

  var phoneInput = document.getElementById('ppf-phone');
  var phoneError = document.getElementById('ppf-phone-error');
  var phoneIti = window.intlTelInput?.(phoneInput, {
    initialCountry: window.history.state?.ppfPhoneCountry || 'in',
    separateDialCode: true,
    strictMode: true,
    numberDisplayFormat: 'NATIONAL',
    allowedNumberTypes: ['MOBILE', 'FIXED_LINE_OR_MOBILE'],
    containerClass: 'ppf-phone',
    dropdownParent: document.body,
    loadUtils: () => import('https://cdn.jsdelivr.net/npm/intl-tel-input@29.1.2/dist/js/utils.js'),
  });
  var phoneReady = false;
  var phoneUnavailable = !phoneIti;
  function rememberPhoneCountry(){
    window.history.replaceState({...window.history.state, ppfPhoneCountry: phoneIti.getSelectedCountry().iso2}, '');
  }
  function clearPhoneError(){
    phoneError.textContent = '';
    phoneInput.removeAttribute('aria-invalid');
  }
  function resizePhoneDropdown(){
    var dropdown = document.querySelector('.ppf-phone .iti__country-selector');
    if (dropdown?.closest('.iti--inline-country-selector')) dropdown.style.width = phoneInput.offsetWidth + 'px';
  }
  if (phoneIti) {
    phoneIti.promise.then(function(){phoneReady = true; rememberPhoneCountry();}).catch(function(){phoneUnavailable = true;});
    phoneInput.addEventListener('countrychange', function(){rememberPhoneCountry(); clearPhoneError();});
    phoneInput.addEventListener('open:countryselector', resizePhoneDropdown);
    window.addEventListener('resize', resizePhoneDropdown);
  }
  phoneInput.addEventListener('input', clearPhoneError);

  var submitting = false;
  var submitBtn = document.getElementById('submitBtn');
  submitBtn.disabled = false;
  document.getElementById('leadForm').addEventListener('submit', function(e){
    e.preventDefault();
    if (submitting) return;
    clearPhoneError();
    var phoneMessage = phoneUnavailable ? 'Phone verification could not load. Please reload this page.'
      : !phoneReady ? 'Phone verification is loading. Please try again in a moment.'
      : !phoneIti.isValidNumber() ? 'Enter a valid phone number for the selected country.' : '';
    if (phoneMessage) {
      phoneError.textContent = phoneMessage;
      phoneInput.setAttribute('aria-invalid', 'true');
      phoneInput.focus();
      return;
    }
    submitting = true;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending...';
    var data = Object.fromEntries(new FormData(e.target).entries());
    data.phone = phoneIti.getNumber();
    var csrfToken = data._token;
    delete data._token;
    data.timestamp = new Date().toISOString();

    // Preserve the agency's session copy and submission/redirect behavior.
    try { sessionStorage.setItem('dd_lead', JSON.stringify(data)); } catch(error){}
    function go(){ window.location.href = @json(route('landing.ppf.thank-you')); }

    // Preserve the agency's ten-field Sheet request independently of the local save.
    var sheetRequest = SHEET_ENDPOINT.indexOf('http') === 0
      ? fetch(SHEET_ENDPOINT, {method:'POST', mode:'no-cors', headers:{'Content-Type':'application/json'}, body:JSON.stringify(data)}).catch(function(){})
      : Promise.resolve();
    fetch(@json(route('landing.ppf.store')), {
      method:'POST', credentials:'same-origin',
      headers:{'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':csrfToken},
      body:JSON.stringify(data)
    }).then(async function(response){
      var result = await response.json();
      if (!response.ok || result.success !== true) {
        var errors = result.errors ? Object.values(result.errors).flat().join(' ') : result.message;
        throw new Error(errors || 'Your website copy could not be saved.');
      }
      await sheetRequest;
      // The Sheet response remains opaque: redirect is not proof of a Sheet write.
      go();
    }).catch(function(error){
      document.getElementById('submissionStatus').textContent = error.message + ' Your Google Sheets request may already have been sent; please contact us before retrying.';
      submitting = false;
      submitBtn.disabled = false;
      submitBtn.textContent = 'Get My Free Quote \u2192';
    });
  });
</script>
</body>
</html>
