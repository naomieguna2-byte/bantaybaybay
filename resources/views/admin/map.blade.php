@extends('layouts.admin-portal')

@section('title', 'Map Dashboard')

@section('admin')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

@php
    $total  = $byType->sum();
    $fish   = $byType['Illegal Fishing'] ?? 0;
    $poll   = $byType['Coastal Pollution'] ?? 0;
    $hazard = $total - $fish - $poll;

    $pins = $reports->map(fn ($r) => [
        'code'  => $r->report_code,
        'type'  => $r->incident_type,
        'loc'   => $r->location ?? '',
        'lat'   => (float) $r->latitude,
        'lng'   => (float) $r->longitude,
        'month' => $r->created_at->format('Y-m'),
    ])->values();

    $locations = $reports->pluck('location')->filter()->unique()->values();
    $months    = $reports->map(fn ($r) => $r->created_at->format('Y-m'))->unique()->sortDesc()->values();
@endphp

<style>
    .mp-bar{display:flex;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap}
    .mp-bar h3{margin:0 8px 0 0;font-size:20px;color:#0b2f4d}
    .mp-bar select{padding:11px 14px;border:1px solid #dbe6ec;border-radius:10px;background:#fff;font:inherit;font-size:14px;color:#0b2f4d}
    .mp-grid{display:grid;grid-template-columns:3fr 1fr;gap:18px;align-items:start}
    #adminMap{height:580px;border-radius:14px;z-index:1}
    .mp-side small{color:#6b8196;font-weight:700;font-size:12px}
    .mp-side .big{font-size:42px;font-weight:800;color:#0b2f4d;line-height:1.1;margin-bottom:12px}
    .mp-leg{display:flex;align-items:center;gap:10px;padding:12px 0;border-top:1px solid #eef3f6;font-weight:700;font-size:14px}
    .mp-leg i{width:11px;height:11px;border-radius:50%}
    .mp-leg span{margin-left:auto}
    @media(max-width:900px){.mp-grid{grid-template-columns:1fr}}
</style>

<div class="mp-bar">
    <h3>Incident Hotspot Map</h3>

    <select id="fType">
        <option value="">All Incidents</option>
        @foreach(['Illegal Fishing','Coastal Pollution','Red Tide','Coastal Erosion','Storm Surge','Other'] as $t)
            <option>{{ $t }}</option>
        @endforeach
    </select>

    <select id="fBrgy">
        <option value="">All Barangays</option>
        @foreach($locations as $l)
            <option value="{{ $l }}">{{ \Illuminate\Support\Str::before($l, ',') }}</option>
        @endforeach
    </select>

    <select id="fMonth">
        <option value="">All Months</option>
        @foreach($months as $m)
            <option value="{{ $m }}">{{ \Carbon\Carbon::parse($m . '-01')->format('F Y') }}</option>
        @endforeach
    </select>
</div>

<div class="mp-grid">

    <div class="ad-card" style="padding:10px"><div id="adminMap"></div></div>

    <div class="ad-card mp-side">
        <small>Total Incidents</small>
        <div class="big">{{ $total }}</div>

        <div class="mp-leg"><i style="background:#e5484d"></i>Illegal Fishing<span>{{ $fish }}</span></div>
        <div class="mp-leg"><i style="background:#f08c1a"></i>Pollution<span>{{ $poll }}</span></div>
        <div class="mp-leg"><i style="background:#e6b800"></i>Coastal Hazard<span>{{ $hazard }}</span></div>
    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const pins = @json($pins);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const color = t => t === 'Illegal Fishing' ? '#e5484d' : (t === 'Coastal Pollution' ? '#f08c1a' : '#e6b800');

    const map = L.map('adminMap').setView([9.789, 125.495], 11);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const layer = L.layerGroup().addTo(map);

    function draw() {
        layer.clearLayers();
        const t = fType.value, b = fBrgy.value, m = fMonth.value;
        const pts = [];

        pins.filter(p => (!t || p.type === t) && (!b || p.loc === b) && (!m || p.month === m))
            .forEach(p => {
                L.circleMarker([p.lat, p.lng], { radius: 12, color: '#fff', weight: 2, fillColor: color(p.type), fillOpacity: .95 })
                    .bindPopup('<b>' + esc(p.code) + '</b><br>' + esc(p.type) + '<br>' + esc(p.loc))
                    .addTo(layer);
                pts.push([p.lat, p.lng]);
            });

        if (pts.length) map.fitBounds(pts, { padding: [40, 40], maxZoom: 15 });
    }

    [fType, fBrgy, fMonth].forEach(s => s.addEventListener('change', draw));
    draw();
</script>

@endsection