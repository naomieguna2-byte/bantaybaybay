@extends('layouts.app')

@section('content')

<style>
    .dash-greet h2{margin:0;font-size:28px;color:#0b2f4d}
    .dash-greet p{margin:4px 0 22px;color:#6b8196}

    .dash-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:20px}
    .dash-stat{display:flex;align-items:center;gap:16px;background:#fff;border-radius:14px;padding:20px;box-shadow:0 4px 18px rgba(11,47,77,.07)}
    .dash-icon{width:54px;height:54px;border-radius:12px;display:grid;place-items:center;font-size:22px;font-weight:700}
    .dash-stat small{display:block;color:#6b8196;font-weight:600;font-size:13px}
    .dash-stat b{font-size:32px;line-height:1.1}
    .i-teal{background:#d9f1f2;color:#0e8b99}.n-teal{color:#0e8b99}
    .i-amber{background:#fdebc8;color:#c27a00}.n-amber{color:#c27a00}
    .i-green{background:#d5f2e3;color:#1c7a48}.n-green{color:#1c7a48}

    .dash-cta{display:block;text-align:center;background:#0e8b99;color:#fff;font-weight:700;letter-spacing:.5px;font-size:17px;padding:16px;border-radius:12px;margin-bottom:20px;box-shadow:0 6px 16px rgba(14,139,153,.3)}
    .dash-cta:hover{background:#0b7a87}

    .dash-bottom{display:grid;grid-template-columns:2fr 1fr;gap:18px}
    .dash-card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 4px 18px rgba(11,47,77,.07)}
    .dash-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    .dash-head h3{margin:0;font-size:19px;color:#0b2f4d}
    .dash-head a{color:#0e8b99;font-weight:700;font-size:14px}

    .dash-table{width:100%;border-collapse:collapse;font-size:14px}
    .dash-table th{text-align:left;color:#6b8196;font-size:12px;padding:10px 8px;background:#f4f8fa}
    .dash-table td{padding:16px 8px;border-top:1px solid #eef3f6}
    .dash-table .code{color:#6b8196}
    .dash-badge{padding:4px 12px;border-radius:99px;font-size:11px;font-weight:700;white-space:nowrap}
    .s-review{background:#fdebc8;color:#a05e00}
    .s-verified{background:#dbe8ff;color:#2058c0}
    .s-resolved{background:#d5f2e3;color:#1c7a48}
    .s-rejected{background:#fde0e0;color:#b3262b}

    .dash-alert{border-left:5px solid #e5484d;display:flex;flex-direction:column}
    .dash-alert small{color:#6b8196;font-weight:600}
    .dash-alert h4{margin:6px 0;font-size:20px;color:#0b2f4d}
    .dash-alert p{color:#6b8196;font-size:14px;margin:0 0 18px}
    .dash-alert a{margin-top:auto;text-align:center;border:1.5px solid #0e8b99;color:#0e8b99;font-weight:700;padding:12px;border-radius:8px}
    .dash-empty{color:#6b8196;text-align:center;padding:24px 0}

    @media(max-width:900px){.dash-stats,.dash-bottom{grid-template-columns:1fr}}
</style>

<div class="portal">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="side-brand">
            <span>🌊</span>
            <b>BANTAY BAYBAY</b>
            <small>Coastal Reporting System</small>
        </a>

        <div class="side-label">MAIN MENU</div>

        <a class="side-link active" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="side-link" href="{{ route('reports.create') }}">⚠ <span>Report Incident</span></a>
        <a class="side-link" href="{{ route('reports.index') }}">▤ <span>My Reports</span></a>
        <a class="side-link" href="{{ url('/alerts') }}">⚠ <span>Coastal Alerts</span></a>
        <a class="side-link" href="{{ route('notifications.index') }}">♧ <span>Notifications</span></a>
        <a class="side-link" href="{{ url('/profile') }}">♙ <span>Profile</span></a>

        <div class="side-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="side-link logout" type="submit">⇥ <span>Logout</span></button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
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

            @php
                $hour  = now()->hour;
                $greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
                $first = explode(' ', trim(Auth::user()->name))[0];

                $labels = [
                    'pending'      => ['Under Review', 's-review'],
                    'under_review' => ['Under Review', 's-review'],
                    'verified'     => ['Verified', 's-verified'],
                    'resolved'     => ['Resolved', 's-resolved'],
                    'rejected'     => ['Rejected', 's-rejected'],
                ];
            @endphp

            <div class="dash-greet">
                <h2>{{ $greet }}, {{ $first }}!</h2>
                <p>Report coastal incidents quickly and help protect our community.</p>
            </div>

            <!-- STAT CARDS -->
            <div class="dash-stats">
                <div class="dash-stat">
                    <div class="dash-icon i-teal">▤</div>
                    <div><small>My Reports</small><b class="n-teal">{{ $total }}</b></div>
                </div>
                <div class="dash-stat">
                    <div class="dash-icon i-amber">⚠</div>
                    <div><small>Under Review</small><b class="n-amber">{{ $review }}</b></div>
                </div>
                <div class="dash-stat">
                    <div class="dash-icon i-green">✓</div>
                    <div><small>Resolved</small><b class="n-green">{{ $resolved }}</b></div>
                </div>
            </div>

            <!-- REPORT BUTTON -->
            <a href="{{ route('reports.create') }}" class="dash-cta">+ &nbsp;REPORT INCIDENT</a>

            <!-- RECENT REPORTS + ALERT -->
            <div class="dash-bottom">

                <div class="dash-card">
                    <div class="dash-head">
                        <h3>Recent Reports</h3>
                        <a href="{{ route('reports.index') }}">View All</a>
                    </div>

                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                                @php $s = $labels[$report->status] ?? ['Under Review', 's-review']; @endphp
                                <tr>
                                    <td class="code">{{ $report->report_code }}</td>
                                    <td><b>{{ $report->incident_type }}</b></td>
                                    <td>{{ $report->location }}</td>
                                    <td><span class="dash-badge {{ $s[1] }}">{{ $s[0] }}</span></td>
                                    <td>{{ $report->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="dash-empty">No reports yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="dash-card dash-alert">
                    @if($alert)
                        <small>Coastal alert · {{ $alert->created_at->format('M d, Y') }}</small>
                        <h4>{{ $alert->title }}</h4>
                        <p>{{ $alert->message }}</p>
                        <a href="{{ route('alerts.index') }}">View Details</a>
                    @else
                        <div class="dash-empty">No active alerts.</div>
                    @endif
                </div>

            </div>

        </main>

    </div>

</div>

@endsection