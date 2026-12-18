@extends('layouts.admin-portal')

@section('title', 'Dashboard')

@section('admin')

@php
    $h = now()->hour;
    $greet = $h < 12 ? 'Good morning' : ($h < 18 ? 'Good afternoon' : 'Good evening');
    $pct = fn ($n) => $total ? round($n / $total * 100) : 0;
    $labels = [
        'pending'      => ['Pending', 's-pending'],
        'under_review' => ['Under Review', 's-pending'],
        'verified'     => ['Verified', 's-verified'],
        'resolved'     => ['Resolved', 's-resolved'],
        'rejected'     => ['Rejected', 's-rejected'],
    ];
@endphp

<h2 class="ad-hello">{{ $greet }}, Admin!</h2>
<p class="ad-sub">Coastal Incident Overview</p>

<div class="ad-stats">
    <div class="ad-card ad-stat"><div class="ad-ic ic-teal">▤</div><div><small>Total</small><b class="n-teal">{{ $total }}</b></div></div>
    <div class="ad-card ad-stat"><div class="ad-ic ic-amber">⚠</div><div><small>Pending</small><b class="n-amber">{{ $pending }}</b></div></div>
    <div class="ad-card ad-stat"><div class="ad-ic ic-blue">✓</div><div><small>Verified</small><b class="n-blue">{{ $verified }}</b></div></div>
    <div class="ad-card ad-stat"><div class="ad-ic ic-green">✓</div><div><small>Resolved</small><b class="n-green">{{ $resolved }}</b></div></div>
</div>

<div class="ad-2col">

    <div class="ad-card">
        <div class="ad-head">
            <h3>Recent Reports</h3>
            <a class="ad-link" href="{{ route('admin.reports.index') }}">View All</a>
        </div>

        <table class="ad-table">
            <thead>
                <tr><th>ID</th><th>Type</th><th>Location</th><th>Status</th><th>Date</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($reports as $r)
                    @php $s = $labels[$r->status] ?? ['Pending', 's-pending']; @endphp
                    <tr>
                        <td class="mute">{{ $r->report_code }}</td>
                        <td><b>{{ $r->incident_type }}</b></td>
                        <td>{{ \Illuminate\Support\Str::before($r->location ?? '', ',') }}</td>
                        <td><span class="ad-badge {{ $s[1] }}">{{ $s[0] }}</span></td>
                        <td>{{ $r->created_at->format('M d, Y') }}</td>
                        <td><a class="ad-link" href="{{ route('admin.reports.show', $r) }}">Review</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="ad-empty">No reports yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="ad-card">
        <h3>Reports by Status</h3>

        <div style="display:flex;justify-content:space-between;font-weight:600;font-size:14px"><span>Pending</span><span>{{ $pending }}</span></div>
        <div class="ad-bar"><i style="width:{{ $pct($pending) }}%;background:#f5a524"></i></div>

        <div style="display:flex;justify-content:space-between;font-weight:600;font-size:14px"><span>Verified</span><span>{{ $verified }}</span></div>
        <div class="ad-bar"><i style="width:{{ $pct($verified) }}%;background:#2f80ed"></i></div>

        <div style="display:flex;justify-content:space-between;font-weight:600;font-size:14px"><span>Resolved</span><span>{{ $resolved }}</span></div>
        <div class="ad-bar"><i style="width:{{ $pct($resolved) }}%;background:#2fa36b"></i></div>
    </div>

</div>

@endsection