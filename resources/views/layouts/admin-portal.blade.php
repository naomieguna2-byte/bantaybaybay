@extends('layouts.app')

@section('content')

@php
    $pendingCount = \App\Models\Report::whereIn('status', ['pending', 'under_review'])->count();
    $verifyReport = \App\Models\Report::whereIn('status', ['pending', 'under_review'])->latest()->first();
    $notifReports = \App\Models\Report::with('user')
        ->whereIn('status', ['pending', 'under_review'])
        ->latest()
        ->limit(5)
        ->get();
@endphp

<style>
    .ad-top{display:flex;align-items:center;gap:18px}
    .ad-top h1{margin:0;font-size:20px;color:#0b2f4d;flex:1}
    .ad-top .top-search{flex:0 0 280px}
    .ad-hello{margin:0;font-size:28px;color:#0b2f4d}
    .ad-sub{margin:4px 0 20px;color:#0b2f4d;font-weight:600;font-size:14px}
    .ad-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 4px 18px rgba(11,47,77,.07)}
    .ad-card h3{margin:0 0 14px;font-size:18px;color:#0b2f4d}
    .ad-2col{display:grid;grid-template-columns:2fr 1fr;gap:18px;align-items:start}
    .ad-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:18px}
    .ad-stat{display:flex;align-items:center;gap:14px}
    .ad-ic{width:48px;height:48px;border-radius:12px;display:grid;place-items:center;font-size:20px;font-weight:700}
    .ad-stat small{display:block;color:#6b8196;font-weight:600;font-size:13px}
    .ad-stat b{font-size:32px;line-height:1.1}
    .ic-teal{background:#d9f1f2;color:#0e8b99}.n-teal{color:#0e8b99}
    .ic-amber{background:#fdebc8;color:#c27a00}.n-amber{color:#c27a00}
    .ic-blue{background:#dbe8ff;color:#2058c0}.n-blue{color:#2058c0}
    .ic-green{background:#d5f2e3;color:#1c7a48}.n-green{color:#1c7a48}
    .ad-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    .ad-head h3{margin:0}
    .ad-link{color:#0e8b99;font-weight:700;font-size:14px}
    .ad-table{width:100%;border-collapse:collapse;font-size:14px}
    .ad-table th{text-align:left;color:#6b8196;font-size:12px;padding:10px 8px;background:#f4f8fa}
    .ad-table td{padding:14px 8px;border-top:1px solid #eef3f6}
    .ad-table .mute{color:#6b8196}
    .ad-badge{padding:4px 12px;border-radius:99px;font-size:11px;font-weight:700;white-space:nowrap}
    .s-pending{background:#fdebc8;color:#a05e00}.s-verified{background:#dbe8ff;color:#2058c0}
    .s-resolved{background:#d5f2e3;color:#1c7a48}.s-rejected{background:#fde0e0;color:#b3262b}
    .ad-bar{height:8px;border-radius:99px;background:#e6eef2;margin:6px 0 16px}
    .ad-bar i{display:block;height:100%;border-radius:99px}
    .ad-flash{background:#d5f2e3;color:#1c7a48;padding:10px 14px;border-radius:10px;font-weight:600;margin-bottom:16px}
    .ad-btn{display:inline-block;padding:11px 22px;border-radius:10px;border:1.5px solid #0e8b99;background:#fff;color:#0e8b99;font-weight:700;font-size:14px;cursor:pointer}
    .ad-empty{color:#6b8196;text-align:center;padding:24px 0}

    /* NOTIFICATION BELL */
    .nf-wrap{position:relative}
    .nf-btn{position:relative;width:42px;height:42px;border-radius:50%;border:0;background:#f1f6fa;color:#0b2f4d;display:grid;place-items:center;cursor:pointer;transition:.2s}
    .nf-btn:hover,.nf-btn.open{background:#d9f1f2;color:#0e8b99}
    .nf-btn svg{width:22px;height:22px}
    .nf-badge{position:absolute;top:-4px;right:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:99px;background:#e5484d;color:#fff;font-size:11px;font-weight:700;display:grid;place-items:center;border:2px solid #fff}
    .nf-menu{display:none;position:absolute;right:0;top:54px;width:380px;max-width:92vw;background:#fff;border-radius:14px;box-shadow:0 14px 40px rgba(11,47,77,.22);z-index:999;overflow:hidden}
    .nf-menu.open{display:block}
    .nf-top{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid #eef3f6}
    .nf-top b{font-size:17px;color:#0b2f4d}
    .nf-top span{font-size:12px;font-weight:700;color:#c27a00;background:#fdebc8;padding:4px 10px;border-radius:99px}
    .nf-item{display:flex;gap:12px;padding:14px 18px;border-bottom:1px solid #eef3f6;color:#0b2f4d;transition:.15s}
    .nf-item:hover{background:#f4f8fa}
    .nf-ic{width:38px;height:38px;border-radius:50%;background:#fdebc8;color:#c27a00;display:grid;place-items:center;font-size:16px;flex:none}
    .nf-txt{min-width:0;flex:1}
    .nf-txt b{display:block;font-size:14px}
    .nf-txt p{margin:2px 0;font-size:13px;color:#6b8196;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .nf-txt small{font-size:12px;color:#8aa0b1}
    .nf-none{padding:30px 18px;text-align:center;color:#6b8196;font-size:14px}
    .nf-foot{display:block;text-align:center;padding:14px;font-weight:700;font-size:14px;color:#0e8b99}
    .nf-foot:hover{background:#f4f8fa}

    @media(max-width:900px){.ad-2col,.ad-stats{grid-template-columns:1fr}.ad-top .top-search{display:none}}
</style>

<div class="portal">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('admin.dashboard') }}" class="side-brand">
            <span>🌊</span>
            <b>BANTAY BAYBAY</b>
            <small>Coastal Reporting System</small>
        </a>

        <div class="side-label">MAIN MENU</div>

        <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="side-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">▤ <span>Incident Reports</span></a>
        <a class="side-link {{ request()->routeIs('admin.recent') ? 'active' : '' }}" href="{{ route('admin.recent') }}">▧ <span>Reports</span></a>
        <a class="side-link {{ request()->routeIs('admin.reports.show') ? 'active' : '' }}" href="{{ $verifyReport ? route('admin.reports.show', $verifyReport) : route('admin.reports.index') }}">✓ <span>Verification</span></a>
        <a class="side-link {{ request()->routeIs('admin.map') ? 'active' : '' }}" href="{{ route('admin.map') }}">⌖ <span>Map Dashboard</span></a>
        <a class="side-link {{ request()->routeIs('admin.alerts*') ? 'active' : '' }}" href="{{ route('admin.alerts') }}">♧ <span>Alerts</span></a>
        <a class="side-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">▥ <span>Analytics</span></a>
        <a class="side-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">♙ <span>Users</span></a>

        <div class="side-bottom">
            <a class="side-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}">≡ <span>Settings</span></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="side-link logout" type="submit">‹ <span>Logout</span></button>
            </form>
        </div>

    </aside>


    <div class="portal-main">

        <header class="topbar ad-top">
            <h1>@yield('title')</h1>

            <div class="top-search">
                <input placeholder="Search..." aria-label="Search">
            </div>

            <!-- NOTIFICATION BELL -->
            <div class="nf-wrap" id="nfWrap">
                <button type="button" class="nf-btn" id="nfBtn" aria-label="Notifications">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if($pendingCount)
                        <span class="nf-badge">{{ $pendingCount > 9 ? '9+' : $pendingCount }}</span>
                    @endif
                </button>

                <div class="nf-menu" id="nfMenu">
                    <div class="nf-top">
                        <b>Notifications</b>
                        <span>{{ $pendingCount }} pending</span>
                    </div>

                    @forelse($notifReports as $n)
                        <a class="nf-item" href="{{ route('admin.reports.show', $n) }}">
                            <span class="nf-ic">⚠</span>
                            <span class="nf-txt">
                                <b>New {{ $n->incident_type }} report</b>
                                <p>
                                    {{ $n->report_code ?? 'BB-' . str_pad($n->id, 6, '0', STR_PAD_LEFT) }}
                                    · {{ \Illuminate\Support\Str::before($n->location ?? '', ',') ?: 'Unspecified' }}
                                </p>
                                <small>
                                    {{ $n->anonymous ? 'Anonymous' : ($n->user->name ?? 'Unknown') }}
                                    · {{ $n->created_at->diffForHumans() }}
                                </small>
                            </span>
                        </a>
                    @empty
                        <div class="nf-none">No new notifications.</div>
                    @endforelse

                    <a class="nf-foot" href="{{ route('admin.reports.index') }}">View all reports</a>
                </div>
            </div>

            <div class="profile">
                <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <span>
                    <b>{{ Auth::user()->name }}</b>
                    <small>Administrator</small>
                </span>
            </div>
        </header>

        <main class="page-content">
            @yield('admin')
        </main>

    </div>

</div>

<script>
    (function () {
        const btn = document.getElementById('nfBtn');
        const menu = document.getElementById('nfMenu');
        const wrap = document.getElementById('nfWrap');

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            menu.classList.toggle('open');
            btn.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) {
                menu.classList.remove('open');
                btn.classList.remove('open');
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                menu.classList.remove('open');
                btn.classList.remove('open');
            }
        });
    })();
</script>

@endsection