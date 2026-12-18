<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bantay Baybay</title>
<style>
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,Arial,sans-serif;color:#0b2f4d;background:#fff}
    a{text-decoration:none}
    .nav{display:flex;align-items:center;justify-content:space-between;padding:22px 48px}
    .brand{display:flex;align-items:center;gap:10px;color:#0b2f4d}
    .brand b{display:block;font-size:20px;letter-spacing:.5px;line-height:1.1}
    .brand small{font-size:11px;font-weight:700;color:#4b6a85}
    .links{display:flex;align-items:center;gap:34px;font-weight:700;font-size:15px}
    .links a{color:#0b2f4d}
    .links a.on{color:#0b2f4d}
    .links a.login{background:#0e8b99;color:#fff;padding:14px 30px;border-radius:12px;box-shadow:0 6px 14px rgba(14,139,153,.3)}
    .hero{position:relative;height:570px;overflow:hidden}
    .scene{position:absolute;inset:0;width:100%;height:100%}
    .copy{position:relative;z-index:2;max-width:760px;padding:70px 60px;color:#fff}
    .copy h1{margin:0 0 22px;font-size:64px;line-height:1.05;font-weight:800}
    .copy h2{margin:0 0 20px;font-size:30px;line-height:1.25}
    .copy p{margin:0 0 30px;font-size:17px;max-width:520px;line-height:1.5}
    .cta{display:flex;gap:14px}
    .cta a{padding:16px 26px;border-radius:10px;font-weight:700;font-size:16px;color:#fff}
    .cta .p{background:#0e8b99;box-shadow:0 6px 14px rgba(0,0,0,.25)}
    .cta .s{border:2px solid #fff;background:rgba(255,255,255,.12)}
    .features{display:grid;grid-template-columns:repeat(3,1fr);gap:30px;padding:70px 60px}
    .f{display:flex;align-items:center;gap:16px}
    .f i{width:62px;height:62px;border-radius:14px;background:#e1f4f4;color:#0e8b99;display:grid;place-items:center;font-size:26px;font-style:normal}
    .f b{display:block;font-size:19px}
    .f span{font-size:14px;color:#4b6a85}
    @media(max-width:900px){.nav{padding:18px 20px}.links{gap:16px}.copy{padding:40px 24px}.copy h1{font-size:42px}.features{grid-template-columns:1fr;padding:40px 24px}}
</style>
</head>
<body>

<header class="nav">
    <a href="{{ route('home') }}" class="brand">
        <svg width="40" height="40" viewBox="0 0 32 32"><path d="M16 2 4 6v9c0 7 5 12 12 15 7-3 12-8 12-15V6z" fill="#117a8b"/><path d="M9 16c3-3 5 3 7 0s4 3 7 0" stroke="#fff" stroke-width="2" fill="none"/></svg>
        <div><b>BANTAY BAYBAY</b><small>Coastal Reporting System</small></div>
    </a>
    <nav class="links">
        <a class="on" href="{{ route('home') }}">Home</a>
        <a href="#features">About</a>
        <a href="{{ route('alerts.index') }}">Alerts</a>
        <a class="login" href="{{ route('login') }}">Login</a>
    </nav>
</header>

<section class="hero">
    <svg class="scene" viewBox="0 0 1440 570" preserveAspectRatio="xMidYMid slice">
        <defs>
            <linearGradient id="sky" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#15405f"/><stop offset=".5" stop-color="#3b7ea8"/><stop offset="1" stop-color="#96cdee"/></linearGradient>
            <linearGradient id="sea" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a93c4"/><stop offset="1" stop-color="#124c7c"/></linearGradient>
        </defs>
        <rect width="1440" height="570" fill="url(#sky)"/>
        <ellipse cx="420" cy="70" rx="140" ry="14" fill="#fff" opacity=".18"/>
        <ellipse cx="1260" cy="120" rx="170" ry="16" fill="#fff" opacity=".35"/>
        <path d="M0 320 L0 290 L170 245 L340 290 L520 235 L700 285 L880 225 L1060 280 L1240 235 L1440 285 V320 Z" fill="#6fa39b" opacity=".9"/>
        <path d="M0 320 L0 305 L260 270 L480 305 L760 265 L1020 305 L1260 275 L1440 305 V320 Z" fill="#4f8478" opacity=".9"/>
        <rect y="310" width="1440" height="260" fill="url(#sea)"/>
        <g stroke="#fff" stroke-opacity=".25" fill="none">
            <path d="M0 400 q90 -12 180 0 t180 0 t180 0 t180 0 t180 0 t180 0 t180 0 t180 0"/>
            <path d="M0 450 q90 -12 180 0 t180 0 t180 0 t180 0 t180 0 t180 0 t180 0 t180 0"/>
            <path d="M0 500 q90 -12 180 0 t180 0 t180 0 t180 0 t180 0 t180 0 t180 0 t180 0"/>
        </g>
        <g transform="translate(1000 380)">
            <path d="M0 0 H150 L130 24 H22 Z" fill="#7a4a32"/>
            <rect x="40" y="-34" width="48" height="34" fill="#c9ccd1"/>
            <rect x="48" y="-24" width="12" height="12" fill="#3a5f7a"/>
            <rect x="68" y="-24" width="12" height="12" fill="#3a5f7a"/>
            <line x1="100" y1="0" x2="100" y2="-84" stroke="#10243a" stroke-width="3"/>
            <line x1="100" y1="-84" x2="150" y2="-6" stroke="#10243a" stroke-width="2"/>
            <path d="M10 32 H140" stroke="#fff" stroke-opacity=".3"/>
        </g>
    </svg>

    <div class="copy">
        <h1>PROTECT OUR COASTS</h1>
        <h2>Report Coastal Hazards and Illegal Fishing Activities</h2>
        <p>Help protect our coastal communities by reporting incidents quickly and responsibly.</p>
        <div class="cta">
            <a class="p" href="{{ route('reports.create') }}">⚠ Report an Incident</a>
            <a class="s" href="{{ route('alerts.index') }}">View Alerts</a>
        </div>
    </div>
</section>

<section class="features" id="features">
    <div class="f"><i>⚠</i><div><b>Illegal Fishing</b><span>Report destructive fishing methods</span></div></div>
    <div class="f"><i>≈</i><div><b>Coastal Hazards</b><span>Report pollution, red tide and erosion</span></div></div>
    <div class="f"><i>♧</i><div><b>Fast Reporting</b><span>Real-time, geo-tagged reports</span></div></div>
</section>

</body>
</html>