<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Bantay Baybay</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #0f2a44;
            background: #ffffff;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 48px;
            background: #ffffff;
            position: relative;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand svg {
            width: 36px;
            height: 40px;
        }

        .brand-text h1 {
            font-size: 21px;
            font-weight: 800;
            color: #0f2a44;
            letter-spacing: 0.5px;
            line-height: 1.1;
        }

        .brand-text span {
            font-size: 11px;
            color: #0f766e;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            background: #0f2a44;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 20px;
            margin-left: 6px;
            letter-spacing: 1px;
            vertical-align: middle;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .nav-links a {
            text-decoration: none;
            color: #0f2a44;
            font-weight: 700;
            font-size: 15px;
        }

        .nav-links a:hover { color: #0f8b8d; }

        .btn-login {
            background: #138a8c;
            color: #ffffff !important;
            padding: 14px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(19, 138, 140, 0.35);
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #0e6f71;
            transform: translateY(-2px);
        }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            min-height: 570px;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 60px;
            background: linear-gradient(120deg, #1f4c72 0%, #2f6a96 40%, #4a8cba 75%, #6aa7cf 100%);
        }

        .hero-scene {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .cloud {
            position: absolute;
            border-radius: 50%;
            z-index: 1;
        }

        .cloud-1 {
            width: 380px;
            height: 34px;
            top: -18px;
            left: 370px;
            background: rgba(170, 200, 225, 0.45);
        }

        .cloud-2 {
            width: 460px;
            height: 44px;
            top: 44px;
            right: 14px;
            background: rgba(175, 205, 228, 0.75);
        }

        .boat {
            position: absolute;
            right: 380px;
            bottom: 118px;
            width: 210px;
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            max-width: 680px;
            color: #ffffff;
        }

        .hero-tag {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .hero h2 {
            font-family: 'Arial Black', Arial, sans-serif;
            font-size: 64px;
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: 1px;
            margin-bottom: 26px;
        }

        .hero h3 {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.6;
            max-width: 520px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-primary, .btn-outline {
            text-decoration: none;
            padding: 15px 26px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 16px;
            transition: 0.2s;
        }

        .btn-primary {
            background: #138a8c;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
        }

        .btn-primary:hover {
            background: #0e6f71;
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 2px solid #ffffff;
            color: #ffffff;
        }

        .btn-outline:hover { background: rgba(255, 255, 255, 0.15); }

        /* ===== FEATURES ===== */
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            padding: 70px 60px;
        }

        .feature {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .feature-icon {
            min-width: 62px;
            height: 62px;
            background: #e4f4f3;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-icon svg {
            width: 24px;
            height: 24px;
            stroke: #138a8c;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .feature h4 {
            font-size: 20px;
            font-weight: 800;
            color: #0f2a44;
            margin-bottom: 4px;
        }

        .feature p {
            font-size: 14px;
            color: #138a8c;
        }

        footer {
            text-align: center;
            padding: 24px;
            font-size: 13px;
            color: #6b7c8f;
            border-top: 1px solid #eef2f5;
        }

        footer a {
            color: #138a8c;
            text-decoration: none;
            font-weight: 700;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .navbar { padding: 16px 20px; }
            .nav-links { gap: 16px; }
            .nav-links a:not(.btn-login) { display: none; }
            .hero { padding: 40px 20px; }
            .hero h2 { font-size: 40px; }
            .hero h3 { font-size: 22px; }
            .boat, .cloud-1 { display: none; }
            .features { grid-template-columns: 1fr; padding: 40px 20px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('admin.landing') }}" class="brand">
            <svg viewBox="0 0 36 40" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 1 L34 6 V19 C34 29 27 36 18 39 C9 36 2 29 2 19 V6 Z" fill="#1d6b7c"/>
                <path d="M9 19 C12 16 15 16 18 19 C21 22 24 22 27 19"
                      stroke="#ffffff" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            </svg>
            <div class="brand-text">
                <h1>BANTAY BAYBAY <span class="badge">ADMIN</span></h1>
                <span>Coastal Reporting System</span>
            </div>
        </a>

        <div class="nav-links">
            <a href="{{ route('admin.landing') }}">Home</a>
            <a href="{{ route('home') }}">Resident Site</a>

            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-login">Dashboard</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn-login">My Dashboard</a>
                @endif
            @else
                <a href="{{ route('admin.login') }}" class="btn-login">Login</a>
            @endauth
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <!-- Mountains + Sea -->
        <svg class="hero-scene" viewBox="0 0 1920 570" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sea" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#2b94c9"/>
                    <stop offset="100%" stop-color="#1d5f92"/>
                </linearGradient>
            </defs>

            <!-- Back mountains -->
            <polygon points="0,300 450,255 930,285 1175,205 1500,280 1655,218 1920,268 1920,322 0,322"
                     fill="#7aac9c" opacity="0.9"/>

            <!-- Front mountains -->
            <polygon points="0,322 0,298 600,305 935,282 1300,308 1650,272 1920,290 1920,322"
                     fill="#5a8f7a"/>

            <!-- Sea -->
            <rect x="0" y="318" width="1920" height="252" fill="url(#sea)"/>

            <!-- Waves -->
            <g stroke="rgba(255,255,255,0.28)" stroke-width="2" fill="none">
                <path d="M0 430 Q120 415 240 430 T480 430 T720 430 T960 430 T1200 430 T1440 430 T1680 430 T1920 430"/>
                <path d="M0 500 Q120 485 240 500 T480 500 T720 500 T960 500 T1200 500 T1440 500 T1680 500 T1920 500"/>
                <path d="M0 565 Q120 550 240 565 T480 565 T720 565 T960 565 T1200 565 T1440 565 T1680 565 T1920 565"/>
            </g>
        </svg>

        <!-- Clouds -->
        <div class="cloud cloud-1"></div>
        <div class="cloud cloud-2"></div>

        <!-- Boat -->
        <svg class="boat" viewBox="0 0 210 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="52" y="68" width="66" height="45" fill="#dfe6ea"/>
            <rect x="62" y="82" width="16" height="15" fill="#1f3d5c"/>
            <rect x="88" y="82" width="16" height="15" fill="#1f3d5c"/>
            <line x1="134" y1="2" x2="134" y2="113" stroke="#12263a" stroke-width="4"/>
            <line x1="134" y1="2" x2="202" y2="106" stroke="#12263a" stroke-width="2"/>
            <polygon points="0,113 205,113 172,146 32,146" fill="#8a4f35"/>
            <line x1="15" y1="158" x2="190" y2="158" stroke="rgba(255,255,255,0.4)" stroke-width="2"/>
        </svg>

        <div class="hero-content">
            <span class="hero-tag">🛡 ADMINISTRATOR PORTAL</span>
            <h2>MANAGE &amp; PROTECT OUR COASTS</h2>
            <h3>Monitor, Verify and Resolve Coastal Incident Reports</h3>
            <p>
                Review incoming reports from residents, issue coastal alerts,
                and track illegal fishing and hazard activity across the coastline.
            </p>

            <div class="hero-buttons">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary">Go to Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('admin.login') }}" class="btn-primary">🔐 Admin Login</a>
                @endauth
                <a href="{{ route('home') }}" class="btn-outline">Visit Resident Site</a>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <div class="feature">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                    <path d="M9 4 V2 H15 V4"/>
                    <path d="M8 10 H16 M8 14 H16 M8 18 H12"/>
                </svg>
            </div>
            <div>
                <h4>Report Management</h4>
                <p>Verify and update incident statuses</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 10 V14 H7 L14 19 V5 L7 10 Z"/>
                    <path d="M17 9 C18.5 10.5 18.5 13.5 17 15"/>
                    <path d="M19.5 7 C22 9.5 22 14.5 19.5 17"/>
                </svg>
            </div>
            <div>
                <h4>Coastal Alerts</h4>
                <p>Publish warnings to coastal residents</p>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 20 H20"/>
                    <path d="M7 16 V11 M12 16 V6 M17 16 V9"/>
                </svg>
            </div>
            <div>
                <h4>Analytics &amp; Map</h4>
                <p>View trends and geo-tagged incidents</p>
            </div>
        </div>
    </section>

    <footer>
        © {{ date('Y') }} Bantay Baybay — Admin Portal ·
        <a href="{{ route('home') }}">Back to Resident Site</a>
    </footer>

</body>
</html>