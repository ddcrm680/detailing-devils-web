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
<title>Thank You — Detailing Devils PPF</title>

<meta name="robots" content="noindex, nofollow">
{{-- Advertising tags and triggers are managed by the advertising team inside GTM. --}}
<style>
  :root{--bg:#f4f5f7;--card:#fff;--ink:#1a1a1a;--mut:#6b7280;--line:#e4e7ec;--accent:#e11d2a;--wa:#1faa53;--glow:rgba(225,29,42,.28)}
  *{margin:0;padding:0;box-sizing:border-box}
  body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;display:flex;flex-direction:column}
  header{background:#fff;border-bottom:1px solid var(--line)}
  .nav{max-width:1080px;margin:0 auto;padding:0 18px;height:64px;display:flex;align-items:center}
  .nav img{height:36px}
  .main{flex:1;display:flex;align-items:center;justify-content:center;padding:40px 18px}
  .card{background:var(--card);border:1px solid var(--line);border-radius:20px;max-width:520px;width:100%;padding:40px 30px;text-align:center;box-shadow:0 18px 50px rgba(16,24,40,.1)}
  .ok{width:76px;height:76px;border-radius:50%;background:#e3f4ea;color:var(--wa);display:flex;align-items:center;justify-content:center;font-size:40px;margin:0 auto 18px}
  h1{font-size:28px;font-weight:900;letter-spacing:-.02em;margin-bottom:10px}
  p{color:var(--mut);font-size:15.5px;margin-bottom:8px}
  .sub{font-size:14px}
  .btns{display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-top:24px}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:800;border-radius:12px;padding:14px 22px;font-size:15px;text-decoration:none}
  .btn-wa{background:var(--wa);color:#fff}
  .btn-ghost{background:#fff;color:var(--ink);border:1.5px solid var(--line)}
  .note{margin-top:22px;font-size:12.5px;color:#9aa0a8}
  footer{text-align:center;color:#9aa0a8;font-size:12.5px;padding:20px}
</style>
</head>
<body>
@if ($ppfGtmEnabled)
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $ppfGtmId }}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
@endif
<header><div class="nav"><img src="{{ asset('img/logo.png') }}" alt="Detailing Devils"></div></header>

<div class="main">
  <div class="card">
    <div class="ok">✓</div>
    <h1>Thank you! 🎉</h1>
    <p>Please confirm your PPF quote request with our team.</p>
    <p class="sub">If you have already sent an enquiry, please contact us to confirm receipt and get an exact price for your car.</p>
    <div class="btns">
      <a class="btn btn-wa" href="https://wa.me/919599587023?text=Hi%2C%20I%20just%20requested%20a%20PPF%20quote">💬 Continue on WhatsApp</a>
      <a class="btn btn-ghost" href="{{ route('landing.ppf') }}">← Back to site</a>
    </div>
    <div class="note">📞 +91 95995 87023 · Dragon PPF · 5-year warranty</div>
  </div>
</div>

<footer>© Detailing Devils · A Blend of Perfection &amp; Protection</footer>
</body>
</html>
