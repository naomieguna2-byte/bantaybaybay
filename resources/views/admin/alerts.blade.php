@extends('layouts.admin-portal')

@section('title', 'Alert Management')

@section('admin')

<style>
    .al-grid{display:grid;grid-template-columns:1.7fr 1fr;gap:20px;align-items:start}
    .al-form label.t{display:block;font-weight:700;font-size:13px;color:#0b2f4d;margin:0 0 6px}
    .al-form select,.al-form input[type=text],.al-form textarea{width:100%;padding:13px 14px;border:1px solid #dbe6ec;border-radius:10px;font:inherit;font-size:15px;color:#0b2f4d;box-sizing:border-box;background:#fff}
    .al-form textarea{height:130px;resize:vertical}
    .al-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
    .al-sev{display:flex;gap:10px;margin-bottom:16px}
    .al-sev label{cursor:pointer}
    .al-sev input{display:none}
    .al-sev span{display:inline-block;padding:8px 18px;border:1px solid #dbe6ec;border-radius:99px;font-weight:700;font-size:13px;color:#6b8196}
    .al-sev span:before{content:'○ '}
    .al-sev input:checked + span{background:#0b2f4d;border-color:#0b2f4d;color:#fff}
    .al-sev input:checked + span:before{content:'◉ '}
    .al-rec{display:flex;gap:22px;font-weight:700;font-size:14px;margin:6px 0 22px}
    .al-rec input{accent-color:#0e8b99;width:17px;height:17px;vertical-align:-3px;margin-right:6px}
    .al-actions{display:flex;justify-content:flex-end;gap:14px}
    .al-send{padding:12px 28px;border:0;border-radius:10px;background:#e5484d;color:#fff;font-weight:700;font-size:15px;cursor:pointer;box-shadow:0 6px 14px rgba(229,72,77,.3)}
    .al-prev{border-top:5px solid #e5484d}
    .al-prev .tt{display:flex;align-items:center;gap:12px;font-weight:800;font-size:18px;color:#e5484d;margin-bottom:12px}
    .al-prev .ci{width:42px;height:42px;border-radius:50%;background:#fde0e0;display:grid;place-items:center}
    .al-prev p{margin:6px 0;font-size:14px;color:#0b2f4d}
    .al-prev p span{color:#6b8196}
    .al-recent div{display:flex;justify-content:space-between;padding:10px 0;border-top:1px solid #eef3f6;font-size:14px}
    .al-recent div span{color:#6b8196}
    @media(max-width:900px){.al-grid,.al-row{grid-template-columns:1fr}}
</style>

@if(session('success'))
    <div class="ad-flash">{{ session('success') }}</div>
@endif

<div class="al-grid">

    <form id="alertForm" class="ad-card al-form" method="POST" action="{{ route('admin.alerts.store') }}">
        @csrf

        <h2 style="margin:0;font-size:24px;color:#0b2f4d">Create Coastal Alert</h2>
        <p style="margin:2px 0 18px;color:#6b8196;font-size:13px">Alerts are sent to the recipients you choose.</p>

        <div class="al-row">
            <div>
                <label class="t">Alert Type</label>
                <select name="type">
                    @foreach(['Red Tide','Storm Surge','Coastal Erosion','Illegal Fishing','Pollution','Other'] as $t)
                        <option {{ old('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="t">Affected Area</label>
                <select name="area">
                    @foreach(['Barangay San Juan','Barangay Rizal','Barangay Luna','Barangay Washington','Coastal Barangays'] as $a)
                        <option {{ old('area') === $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="margin-bottom:16px">
            <label class="t">Alert Title</label>
            <input type="text" name="title" value="{{ old('title', 'Red Tide Advisory') }}" required>
            @error('title')<p style="color:#e5484d;font-size:13px">{{ $message }}</p>@enderror
        </div>

        <label class="t">Severity</label>
        <div class="al-sev">
            @foreach(['low' => 'Low', 'moderate' => 'Moderate', 'high' => 'High'] as $v => $l)
                <label><input type="radio" name="severity" value="{{ $v }}" {{ old('severity', 'high') === $v ? 'checked' : '' }}><span>{{ $l }}</span></label>
            @endforeach
        </div>

        <div style="margin-bottom:16px">
            <label class="t">Message</label>
            <textarea name="message" required>{{ old('message', 'Avoid harvesting and consuming shellfish from affected coastal areas.') }}</textarea>
        </div>

        <label class="t">Recipients</label>
        <div class="al-rec">
            @foreach(['Residents','Fisherfolk','Barangay Officials'] as $rc)
                <label><input type="checkbox" name="recipients[]" value="{{ $rc }}" checked>{{ $rc }}</label>
            @endforeach
        </div>

        <div class="al-actions">
            <a href="{{ route('admin.dashboard') }}" class="ad-btn">Cancel</a>
            <button type="submit" class="al-send">Send Alert</button>
        </div>
    </form>

    <div>
        <div style="font-size:12px;font-weight:700;color:#6b8196;margin:0 0 6px">Live preview</div>

        <div class="ad-card al-prev" id="pv" style="margin-bottom:18px">
            <div class="tt" id="pvHead"><span class="ci">⚠</span><span id="pvTitle"></span></div>
            <p><span>Affected Area:</span> <b id="pvArea"></b></p>
            <p><span>Severity:</span> <b id="pvSev"></b></p>
            <p id="pvMsg" style="margin-top:12px"></p>
        </div>

        <div class="ad-card al-recent">
            <h3>Recent Alerts</h3>
            @forelse($alerts->take(5) as $a)
                <div>{{ $a->title }} <span>{{ $a->created_at->format('M d') }}</span></div>
            @empty
                <div><span>No alerts yet.</span></div>
            @endforelse
        </div>
    </div>

</div>

<script>
    const f = document.getElementById('alertForm');
    const el = n => f.elements[n];
    const colors = { high: '#e5484d', moderate: '#f08c1a', low: '#d4a017' };

    function preview() {
        const sev = f.querySelector('input[name=severity]:checked').value;
        document.getElementById('pvTitle').textContent = el('title').value.toUpperCase();
        document.getElementById('pvArea').textContent  = el('area').value;
        document.getElementById('pvSev').textContent   = sev.charAt(0).toUpperCase() + sev.slice(1);
        document.getElementById('pvMsg').textContent   = el('message').value;
        document.getElementById('pv').style.borderTopColor = colors[sev];
        document.getElementById('pvHead').style.color = colors[sev];
    }

    f.addEventListener('input', preview);
    f.addEventListener('change', preview);
    preview();
</script>

@endsection