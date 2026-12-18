@extends('layouts.app')

@section('content')

<style>
    .pf-title{text-align:center;font-size:28px;color:#082f49;margin:0 0 4px}
    .pf-sub{text-align:center;color:#718493;font-size:15px;margin:0 0 22px}

    .pf-card{max-width:520px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(8,47,73,.12);border:1px solid #e3ebf0}
    .pf-head{background:linear-gradient(135deg,#082f49 0%,#0b3853 45%,#079b9b 100%);padding:30px 20px 56px;text-align:center;color:#fff}
    .pf-head h3{margin:0;font-size:22px;letter-spacing:.3px}
    .pf-role{display:inline-block;margin-top:8px;padding:5px 16px;border-radius:99px;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.35);font-size:13px;font-weight:700}

    .pf-avatar{width:92px;height:92px;border-radius:50%;background:#dff4f2;color:#079b9b;border:5px solid #fff;display:grid;place-items:center;font-size:38px;font-weight:800;margin:-46px auto 0;position:relative;box-shadow:0 6px 16px rgba(8,47,73,.2)}

    .pf-body{padding:22px 32px 32px}
    .pf-alert{background:#e8f8ef;color:#188657;padding:10px 14px;border-radius:8px;font-size:14px;margin-bottom:14px;text-align:center}
    .pf-body label{display:block;font-weight:700;font-size:14px;color:#082f49;margin-bottom:6px}
    .pf-body input[type=text]{width:100%;padding:13px 14px;border:1px solid #dce6eb;border-radius:10px;font-size:16px;color:#082f49;outline:none;box-sizing:border-box}
    .pf-body input[type=text]:focus{border-color:#079b9b;box-shadow:0 0 0 3px rgba(7,155,155,.15)}
    .pf-err{color:#e5484d;font-size:13px;margin:6px 0 0}

    .pf-info{margin:18px 0 22px;display:grid;gap:10px}
    .pf-row{display:flex;justify-content:space-between;gap:12px;background:#f1f6fa;border-left:4px solid #079b9b;border-radius:8px;padding:12px 14px;font-size:15px}
    .pf-row span{color:#718493}
    .pf-row b{color:#082f49;word-break:break-all;text-align:right}

    .pf-save{width:100%;padding:14px;border:0;border-radius:10px;background:#079b9b;color:#fff;font-weight:700;font-size:16px;cursor:pointer;box-shadow:0 6px 14px rgba(7,155,155,.3);transition:.2s}
    .pf-save:hover{background:#087f85;transform:translateY(-1px)}
</style>

<div class="portal">

    <aside class="sidebar">
        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="side-brand">
            <span>🌊</span>
            <b>BANTAY BAYBAY</b>
            <small>Coastal Reporting System</small>
        </a>

        <div class="side-label">MAIN MENU</div>

        <a class="side-link" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="side-link" href="{{ route('reports.create') }}">⚠ <span>Report Incident</span></a>
        <a class="side-link" href="{{ route('reports.index') }}">▤ <span>My Reports</span></a>
        <a class="side-link" href="{{ route('alerts.index') }}">⚠ <span>Coastal Alerts</span></a>
        <a class="side-link" href="{{ route('notifications.index') }}">♧ <span>Notifications</span></a>
        <a class="side-link active" href="{{ route('profile') }}">♙ <span>Profile</span></a>

        <div class="side-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="side-link logout" type="submit">⇥ <span>Logout</span></button>
            </form>
        </div>
    </aside>

    <div class="portal-main">

        <header class="topbar">
            <button class="mobile-menu" type="button" data-menu>☰</button>

            <div class="top-search">
                <input placeholder="Search..." aria-label="Search">
            </div>

            <div class="profile">
                <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <span>
                    <b>{{ Auth::user()->name }}</b>
                    <small>Resident</small>
                </span>
            </div>
        </header>

        <main class="page-content">

            <h2 class="pf-title">Profile</h2>
            <p class="pf-sub">Manage your account details.</p>

            <div class="pf-card">

                <div class="pf-head">
                    <h3>{{ Auth::user()->name }}</h3>
                    <span class="pf-role">Resident</span>
                </div>

                <div class="pf-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>

                <div class="pf-body">

                    @if(session('success'))
                        <div class="pf-alert">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        @error('name')<p class="pf-err">{{ $message }}</p>@enderror

                        <div class="pf-info">
                            <div class="pf-row"><span>Email</span><b>{{ Auth::user()->email }}</b></div>
                            <div class="pf-row"><span>Member since</span><b>{{ Auth::user()->created_at->format('M d, Y') }}</b></div>
                        </div>

                        <button type="submit" class="pf-save">Save Changes</button>
                    </form>

                </div>
            </div>

        </main>
    </div>
</div>

@endsection