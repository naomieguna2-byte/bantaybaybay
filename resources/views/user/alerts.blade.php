@extends('layouts.portal')

@section('title', 'Coastal Alerts | Bantay Baybay')

@section('page')

<style>
    .alerts-page { color: #15364d; }

    .alerts-heading { margin-bottom: 24px; }
    .alerts-heading h1 { font-size: 32px; font-weight: 800; color: #123650; margin-bottom: 6px; }
    .alerts-heading p  { color: #71869a; font-size: 18px; }

    .important-alert {
        background: #e9484e; color: #fff;
        padding: 16px 20px; border-radius: 10px;
        font-size: 17px; font-weight: 800;
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 22px;
    }

    .alerts-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }

    .alert-card {
        background: #fff; border: 1px solid #e0e9ed; border-radius: 13px;
        overflow: hidden; min-width: 0;
        box-shadow: 0 2px 7px rgba(20, 55, 75, .03);
    }
    .alert-card.red    { border-top: 4px solid #ed555b; }
    .alert-card.orange { border-top: 4px solid #f3a21b; }
    .alert-card.yellow { border-top: 4px solid #d8bd16; }

    .alert-card-content { padding: 22px 20px; }

    .alert-card-title { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
    .alert-icon {
        width: 42px; height: 42px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 19px; flex-shrink: 0;
    }
    .red .alert-icon    { color: #e94c53; background: #ffe6e7; }
    .orange .alert-icon { color: #e99a13; background: #fff0d5; }
    .yellow .alert-icon { color: #bda500; background: #fff8cf; }

    .alert-card-title h3 { font-size: 18px; font-weight: 800; margin: 0; }
    .red .alert-card-title h3    { color: #e34a50; }
    .orange .alert-card-title h3 { color: #dc9414; }
    .yellow .alert-card-title h3 { color: #b69d00; }

    .alert-info { font-size: 15px; line-height: 1.8; color: #526b7e; margin-bottom: 8px; }
    .alert-info strong { color: #173b53; }

    .alerts-page .alert-card .alert-description {
        font-size: 17px !important;
        line-height: 1.7 !important;
        color: #334e60;
        min-height: 50px;
        margin: 10px 0 14px;
    }

    .alert-details {
        display: none;
        margin-bottom: 14px; padding: 12px 14px;
        background: #f3f8fa; border-radius: 8px;
        font-size: 15px; color: #526b7e; line-height: 1.7;
    }
    .alert-details.show { display: block; }

    .view-alert-btn {
        display: inline-block; padding: 11px 20px;
        border: 1px solid #15949b; color: #11858d; background: #fff;
        border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer;
    }
    .view-alert-btn:hover { background: #e8f7f7; }

    @media (max-width: 950px) { .alerts-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 600px) { .alerts-grid { grid-template-columns: 1fr; } }
</style>

<div class="alerts-page">

    <div class="alerts-heading">
        <h1>Coastal Alerts</h1>
        <p>Stay informed about coastal hazards and important community advisories.</p>
    </div>

    <div class="important-alert">
        <span>⚠</span>
        <span>IMPORTANT COMMUNITY ALERTS</span>
    </div>

    <div class="alerts-grid">

        <!-- RED TIDE -->
        <div class="alert-card red">
            <div class="alert-card-content">
                <div class="alert-card-title">
                    <div class="alert-icon">⚠</div>
                    <h3>RED TIDE ADVISORY</h3>
                </div>
                <div class="alert-info">
                    Affected Area: <strong>Brgy. San Juan</strong><br>
                    Issued: <strong>Sep 26, 2026</strong>
                </div>
                <p class="alert-description">
                    Avoid harvesting and consuming shellfish from affected coastal areas.
                </p>
                <div class="alert-details">
                    Residents should follow local government and BFAR instructions. Do not harvest
                    or consume shellfish until authorities announce that it is safe.
                </div>
                <button type="button" class="view-alert-btn" onclick="toggleAlert(this)">View Details</button>
            </div>
        </div>

        <!-- STORM SURGE -->
        <div class="alert-card orange">
            <div class="alert-card-content">
                <div class="alert-card-title">
                    <div class="alert-icon">≋</div>
                    <h3>STORM SURGE WARNING</h3>
                </div>
                <div class="alert-info">
                    Affected Area: <strong>Coastal Barangays</strong><br>
                    Issued: <strong>Sep 27, 2026</strong>
                </div>
                <p class="alert-description">
                    Follow instructions from local authorities and move away from the shoreline.
                </p>
                <div class="alert-details">
                    Stay away from shorelines, monitor official weather announcements, prepare
                    emergency supplies, and evacuate when instructed by local authorities.
                </div>
                <button type="button" class="view-alert-btn" onclick="toggleAlert(this)">View Details</button>
            </div>
        </div>

        <!-- COASTAL EROSION -->
        <div class="alert-card yellow">
            <div class="alert-card-content">
                <div class="alert-card-title">
                    <div class="alert-icon">▤</div>
                    <h3>COASTAL EROSION ALERT</h3>
                </div>
                <div class="alert-info">
                    Affected Area: <strong>Brgy. Rizal</strong><br>
                    Issued: <strong>Sep 29, 2026</strong>
                </div>
                <p class="alert-description">
                    Stay away from eroding banks and report new damage to barangay officials.
                </p>
                <div class="alert-details">
                    Report visible coastal damage to barangay officials. Keep children and other
                    residents away from unstable coastal areas.
                </div>
                <button type="button" class="view-alert-btn" onclick="toggleAlert(this)">View Details</button>
            </div>
        </div>

    </div>
</div>

<script>
    function toggleAlert(button) {
        const details = button.parentElement.querySelector('.alert-details');
        const open = details.classList.toggle('show');
        button.textContent = open ? 'Hide Details' : 'View Details';
    }
</script>

@endsection