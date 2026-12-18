@extends('layouts.portal')
@section('title','Report Tracking | Bantay Baybay')
@section('page')

@php
    $st = $report->status;
    $hasPin = $report->latitude !== null && $report->longitude !== null;
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .page-heading h1{font-size:28px}
    .page-heading p{font-size:15px}
    .page-heading .btn{font-size:15px;padding:14px 24px}

    .panel{padding:26px}
    .panel-head h3{font-size:24px;margin:0 0 6px;color:#0b2f4d}
    .panel h3{font-size:19px}
    .panel .muted{font-size:15px;margin:0 0 18px}
    .panel p{font-size:16px;line-height:1.7}
    .panel .status{font-size:14px;padding:8px 16px}

    #trackMap{height:360px;border-radius:12px;z-index:1}
    .track-place{display:flex;gap:8px;font-weight:700;font-size:16px;color:#0b2f4d;margin:12px 0 22px}

    .detail-grid small{font-size:14px;margin-bottom:6px}
    .detail-grid b{font-size:17px}

    .timeline{margin-top:20px;padding-left:26px}
    .timeline>div{padding-bottom:34px}
    .timeline>div:before{width:14px;height:14px;left:-34px;top:2px}
    .timeline b{font-size:17px}
    .timeline small{font-size:14px}
</style>

<div class="page-heading">
    <div>
        <h1>Report Tracking</h1>
        <p>Track the progress of your submitted report.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-light">← My Reports</a>
</div>

<div class="content-grid">
    <section class="panel wide">
        <div class="panel-head">
            <h3>{{ $report->incident_type ?: 'Unspecified' }}</h3>
            <span class="status {{ str_replace('_','-',$st) }}">{{ $report->status_label }}</span>
        </div>
        <p class="muted">{{ $report->code }} · {{ $report->specific_incident ?: 'N/A' }}</p>

        @if($hasPin)
            <div id="trackMap"></div>
        @else
            <div class="map-placeholder">
                <span>⌖</span>
                <small>No map location was selected for this report.</small>
            </div>
        @endif

        <div class="track-place">📍 <span>{{ $report->location ?: 'No location selected' }}</span></div>

        <h3>Report Details</h3>
        <p>{{ $report->description }}</p>

        <div class="detail-grid">
            <div><small>Reported Date</small><b>{{ $report->created_at->format('M d, Y h:i A') }}</b></div>
            @if($report->remarks)
                <div><small>Remarks</small><b>{{ $report->remarks }}</b></div>
            @endif
        </div>
    </section>

    <aside class="panel">
        <h3>Report Status</h3>
        <div class="timeline">
            <div class="done"><b>Report Submitted</b><small>{{ $report->created_at->format('M d, Y') }}</small></div>
            <div class="{{ in_array($st, ['under_review','verified','resolved']) ? 'done' : '' }}"><b>Under Review</b></div>
            <div class="{{ in_array($st, ['verified','resolved']) ? 'done' : '' }}"><b>Verified</b></div>
            <div class="{{ $st === 'resolved' ? 'done' : '' }}"><b>Resolved</b></div>
            @if($st === 'rejected')<div class="done"><b>Rejected</b></div>@endif
        </div>
    </aside>
</div>

@if($hasPin)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const pos = [{{ (float) $report->latitude }}, {{ (float) $report->longitude }}];

    const map = L.map('trackMap').setView(pos, 15);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker(pos).addTo(map);
</script>
@endif

@endsection