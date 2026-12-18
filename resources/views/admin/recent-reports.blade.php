@extends('layouts.admin-portal')

@section('title', 'Reports')

@section('admin')

@php
    $labels = [
        'pending'      => ['Pending', 's-pending'],
        'under_review' => ['Under Review', 's-pending'],
        'verified'     => ['Verified', 's-verified'],
        'resolved'     => ['Resolved', 's-resolved'],
        'rejected'     => ['Rejected', 's-rejected'],
    ];

    // [background tint, accent color] - colors repeat after 6 different days
    $palette = [
        ['#eaf3ff', '#2f80ed'],
        ['#fff4e0', '#f5a524'],
        ['#e8f8ef', '#2fa36b'],
        ['#f3ebff', '#8e5cd0'],
        ['#ffecec', '#e5484d'],
        ['#e4f6f7', '#0e8b99'],
    ];

    $days = $reports->groupBy(fn ($r) => $r->created_at->format('Y-m-d'));

    $dayColors = [];
    $i = 0;
    foreach ($days as $date => $list) {
        $dayColors[$date] = $palette[$i % count($palette)];
        $i++;
    }

    $tabs = ['all' => 'All', 'daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly'];

    $pendingN  = $reports->whereIn('status', ['pending', 'under_review'])->count();
    $verifiedN = $reports->where('status', 'verified')->count();
    $resolvedN = $reports->where('status', 'resolved')->count();
    $rejectedN = $reports->where('status', 'rejected')->count();
@endphp

<style>
    .rr .ad-head h3{font-size:22px}
    .rr .ad-link{font-size:16px}
    .rr .ad-table{font-size:16px}
    .rr .ad-table th{font-size:14px;padding:14px 10px}
    .rr .ad-table td{padding:18px 10px}
    .rr .ad-table td b{font-size:16px;display:inline}
    .rr .ad-badge{font-size:13px;padding:6px 14px}
    .rr .sm{font-size:14px}

    .rr-legend{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 16px}
    .rr-chip{display:flex;align-items:center;gap:8px;padding:7px 14px;border-radius:99px;font-size:14px;font-weight:700;color:#0b2f4d;border:1.5px solid}
    .rr-chip i{width:11px;height:11px;border-radius:50%;display:block}
    .rr-chip em{font-style:normal;font-weight:600;color:#6b8196}
    .rr-today{background:#0b2f4d;color:#fff;font-size:11px;font-weight:700;padding:3px 9px;border-radius:99px;margin-left:6px;vertical-align:middle}

    .rr-tabs{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
    .rr-tabs a{padding:10px 22px;border-radius:99px;border:1.5px solid #0e8b99;color:#0e8b99;font-weight:700;font-size:15px;background:#fff}
    .rr-tabs a.on{background:#0e8b99;color:#fff}
    .rr-nav{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}
    .rr-nav h2{margin:0;font-size:22px;color:#0b2f4d}
    .rr-btns{display:flex;gap:8px;flex-wrap:wrap}
    .rr-sum{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
    .rr-sum span{background:#f4f8fa;border-radius:99px;padding:8px 16px;font-size:14px;font-weight:700;color:#0b2f4d}
    .rr-sum b{color:#0e8b99}

    @media print{.sidebar,.topbar,.rr-tabs,.rr-btns,.ad-link{display:none!important}}
</style>

<div class="ad-card rr">
    <div class="ad-head">
        <h3>All Reports</h3>
        <a class="ad-link" href="{{ route('admin.reports.index') }}">View All</a>
    </div>

    {{-- PERIOD TABS --}}
    <div class="rr-tabs">
        @foreach($tabs as $key => $name)
            <a href="{{ $key === 'all' ? route('admin.recent') : route('admin.recent', ['period' => $key]) }}"
               class="{{ $period === $key ? 'on' : '' }}">{{ $name }}</a>
        @endforeach
    </div>

    <div class="rr-nav">
        <h2>{{ $label }}</h2>
        <div class="rr-btns">
            @if($period !== 'all')
                <a class="ad-btn" href="{{ route('admin.recent', ['period' => $period, 'date' => $prev]) }}">← Previous</a>
                <a class="ad-btn" href="{{ route('admin.recent', ['period' => $period]) }}">Today</a>
                <a class="ad-btn" href="{{ route('admin.recent', ['period' => $period, 'date' => $next]) }}">Next →</a>
            @endif
            <button type="button" class="ad-btn" onclick="window.print()">Print</button>
        </div>
    </div>

    {{-- TOTALS FOR THE SELECTED PERIOD --}}
    <div class="rr-sum">
        <span>Total: <b>{{ $reports->count() }}</b></span>
        <span>Pending: <b>{{ $pendingN }}</b></span>
        <span>Verified: <b>{{ $verifiedN }}</b></span>
        <span>Resolved: <b>{{ $resolvedN }}</b></span>
        <span>Rejected: <b>{{ $rejectedN }}</b></span>
    </div>

    {{-- LEGEND: one chip per day --}}
    <div class="rr-legend">
        @foreach($days as $date => $list)
            @php $c = $dayColors[$date]; $d = \Carbon\Carbon::parse($date); @endphp
            <span class="rr-chip" style="background:{{ $c[0] }};border-color:{{ $c[1] }}">
                <i style="background:{{ $c[1] }}"></i>
                {{ $d->format('M d, Y') }}
                @if($d->isToday())<span class="rr-today">Today</span>@endif
                <em>· {{ $list->count() }} {{ \Illuminate\Support\Str::plural('report', $list->count()) }}</em>
            </span>
        @endforeach
    </div>

    <table class="ad-table">
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Reported By</th>
                <th>Date &amp; Time</th>
                <th>Location</th>
                <th>Status</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $r)
                @php
                    $s = $labels[$r->status] ?? ['Pending', 's-pending'];
                    $c = $dayColors[$r->created_at->format('Y-m-d')];
                @endphp
                <tr style="background:{{ $c[0] }}">
                    <td class="mute" style="border-left:6px solid {{ $c[1] }}">
                        {{ $r->report_code ?: 'BB-' . str_pad($r->id, 6, '0', STR_PAD_LEFT) }}
                    </td>
                    <td>
                        <b>{{ $r->anonymous ? 'Anonymous' : ($r->user->name ?? 'Unknown') }}</b>
                        @if(!$r->anonymous && $r->user)
                            <br>
                            <span class="mute sm">{{ $r->user->email }}</span>
                        @endif
                    </td>
                    <td>
                        <b style="color:{{ $c[1] }}">{{ $r->created_at->format('M d, Y') }}</b>
                        <br>
                        <span class="mute sm">{{ $r->created_at->format('h:i A') }}</span>
                    </td>
                    <td>{{ \Illuminate\Support\Str::before($r->location ?? '', ',') ?: 'Unspecified' }}</td>
                    <td><span class="ad-badge {{ $s[1] }}">{{ $s[0] }}</span></td>
                    <td><b>{{ $r->incident_type ?: 'Unspecified' }}</b></td>
                </tr>
            @empty
                <tr><td colspan="6" class="ad-empty">No reports in this period.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection