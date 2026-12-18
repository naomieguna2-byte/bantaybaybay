@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .loc-grid{display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start}
    .loc-card{background:#fff;border-radius:14px;padding:18px;box-shadow:0 4px 18px rgba(11,47,77,.07)}
    #map{height:480px;border-radius:12px;z-index:1}
    .loc-card h3{margin:0 0 14px;font-size:19px;color:#0b2f4d}
    .loc-place{display:flex;gap:8px;font-weight:700;color:#0b2f4d;margin-bottom:14px;line-height:1.4}
    .loc-row{display:flex;justify-content:space-between;background:#f2f7f9;border-radius:8px;padding:10px 12px;margin-bottom:8px;font-size:14px}
    .loc-row span{color:#6b8196}
    .loc-row b{color:#0b2f4d}
    .loc-help{font-size:13px;color:#6b8196;margin:12px 0 18px}
    .loc-actions{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .loc-cancel{text-align:center;padding:12px;border:1.5px solid #0e8b99;border-radius:10px;color:#0e8b99;font-weight:700;background:#fff}
    .loc-confirm{padding:12px;border:0;border-radius:10px;background:#0e8b99;color:#fff;font-weight:700;font-size:15px;cursor:pointer}
    .loc-confirm:hover{background:#0b7a87}
    @media(max-width:900px){.loc-grid{grid-template-columns:1fr}}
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

        <a class="side-link" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="side-link active" href="{{ route('reports.create') }}">⚠ <span>Report Incident</span></a>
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

            <h2 style="margin:0 0 4px;font-size:28px;color:#0b2f4d">Select Incident Location</h2>
            <p style="margin:0 0 18px;color:#6b8196">Pinpoint where the incident happened.</p>

            <div class="loc-grid">

                <!-- MAP -->
                <div class="loc-card">
                    <div id="map"></div>
                </div>

                <!-- LOCATION PANEL -->
                <div class="loc-card">
                    <h3>Location Selected</h3>

                    <div class="loc-place">📍 <span id="placeName">Finding place...</span></div>

                    <div class="loc-row"><span>Latitude</span><b id="latText">-</b></div>
                    <div class="loc-row"><span>Longitude</span><b id="lngText">-</b></div>

                    <p class="loc-help">Click on the map or drag the pin to where the incident happened.</p>

                    <div class="loc-actions">
                        <a href="{{ route('reports.create') }}" class="loc-cancel">Cancel</a>
                        <button type="button" class="loc-confirm" id="confirmBtn">Confirm Location</button>
                    </div>
                </div>

            </div>

        </main>

    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // starting point: Surigao del Norte
    let lat = {{ request('latitude',  9.789) }};
    let lng = {{ request('longitude', 125.495) }};
    let place = '';

    const map = L.map('map').setView([lat, lng], 13);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    async function update(la, ln) {
        lat = la; lng = ln;
        document.getElementById('latText').textContent = la.toFixed(4);
        document.getElementById('lngText').textContent = ln.toFixed(4);
        document.getElementById('placeName').textContent = 'Finding place...';

        try {
            const r = await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=16&addressdetails=1&lat=' + la + '&lon=' + ln);
            const a = (await r.json()).address || {};

            let brgy = a.village || a.suburb || a.neighbourhood || a.quarter || a.hamlet || '';
            if (brgy && !/barangay|brgy/i.test(brgy)) brgy = 'Brgy. ' + brgy;

            const town = a.city || a.town || a.municipality || a.county || '';
            const prov = a.state || a.province || '';

            place = [brgy, town, prov].filter(Boolean).join(', ') || 'Selected location';
        } catch (e) {
            place = 'Selected location';
        }

        document.getElementById('placeName').textContent = place;
    }

    map.on('click', e => { marker.setLatLng(e.latlng); update(e.latlng.lat, e.latlng.lng); });
    marker.on('dragend', () => { const p = marker.getLatLng(); update(p.lat, p.lng); });

    document.getElementById('confirmBtn').addEventListener('click', () => {
        const q = new URLSearchParams({
            location: place || 'Selected location',
            latitude: lat.toFixed(7),
            longitude: lng.toFixed(7)
        });
        window.location.href = "{{ route('reports.create') }}?" + q.toString();
    });

    update(lat, lng);
</script>

@endsection