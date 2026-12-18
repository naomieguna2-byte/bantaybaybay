@extends('layouts.app')

@section('content')

<style>
    .rp-grid{display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start}
    .rp-card{background:#fff;border-radius:14px;padding:26px;box-shadow:0 4px 18px rgba(11,47,77,.07)}
    .rp-card h2{margin:0;font-size:26px;color:#0b2f4d}
    .rp-sub{margin:4px 0 20px;color:#6b8196;font-size:14px}
    .rp-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
    .rp-field label{display:block;font-weight:700;font-size:14px;color:#0b2f4d;margin-bottom:6px}
    .rp-field select,.rp-field textarea{width:100%;padding:13px 14px;border:1px solid #dbe6ec;border-radius:10px;font:inherit;font-size:15px;color:#0b2f4d;background:#fff;box-sizing:border-box}
    .rp-field select:focus,.rp-field textarea:focus{outline:0;border-color:#0e8b99}
    .rp-field textarea{height:120px;resize:vertical}
    .rp-btn-loc,.rp-btn-file{display:flex;align-items:center;gap:10px;padding:14px;border-radius:10px;border:1.5px solid #0e8b99;color:#0e8b99;font-weight:700;font-size:15px;background:#fff;cursor:pointer;box-sizing:border-box;width:100%}
    .rp-btn-file{border-style:dashed}
    .rp-btn-file input{display:none}
    .rp-anon{display:flex;align-items:center;gap:10px;font-weight:700;font-size:15px;color:#0b2f4d;margin:6px 0 24px}
    .rp-anon input{width:20px;height:20px}
    .rp-actions{display:flex;justify-content:flex-end;gap:14px}
    .rp-cancel{padding:13px 28px;border:1.5px solid #0e8b99;border-radius:10px;color:#0e8b99;font-weight:700;background:#fff}
    .rp-submit{padding:13px 30px;border:0;border-radius:10px;background:#0e8b99;color:#fff;font-weight:700;font-size:15px;cursor:pointer;box-shadow:0 6px 14px rgba(14,139,153,.3)}
    .rp-submit:hover{background:#0b7a87}
    .rp-error{color:#e5484d;font-size:13px;margin:4px 0 0}

    .rp-types h3{margin:0 0 14px;font-size:20px;color:#0b2f4d}
    .rp-type{display:flex;align-items:center;gap:12px;width:100%;padding:14px;margin-bottom:10px;background:#fff;border:1px solid #e3ecf0;border-radius:10px;font:inherit;font-weight:700;font-size:15px;color:#0b2f4d;cursor:pointer;text-align:left}
    .rp-type:hover{border-color:#0e8b99;background:#f2fafb}
    .rp-type i{font-style:normal;font-size:18px;width:22px;text-align:center}
    .c-red{color:#e5484d}.c-blue{color:#2f80d0}.c-amber{color:#c27a00}.c-gray{color:#6b8196}

    @media(max-width:900px){.rp-grid,.rp-row{grid-template-columns:1fr}}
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

            <div class="rp-grid">

                <!-- FORM -->
                <form id="reportForm" class="rp-card" method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
                    @csrf

                    <h2>Report an Incident</h2>
                    <p class="rp-sub">Tell us what happened.</p>

                    <div class="rp-row">
                        <div class="rp-field">
                            <label>Incident Type</label>
                            <select name="incident_type" id="incident_type" required>
                                <option value="">Select incident type</option>
                                @foreach(['Illegal Fishing','Coastal Pollution','Red Tide','Coastal Erosion','Storm Surge','Other'] as $t)
                                    <option value="{{ $t }}" {{ old('incident_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                            @error('incident_type')<p class="rp-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="rp-field">
                            <label>Specific Incident</label>
                            <select name="specific_incident" id="specific_incident">
                                <option value="">Select specific incident</option>
                            </select>
                        </div>
                    </div>

                    <div class="rp-field" style="margin-bottom:16px">
                        <label>Description</label>
                        <textarea name="description" id="description" placeholder="Describe what you observed..." required>{{ old('description') }}</textarea>
                        @error('description')<p class="rp-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="rp-row">
                        <div class="rp-field">
                            <label>Location</label>
                            <a href="{{ route('reports.location') }}" class="rp-btn-loc">
                                📍 {{ old('location', request('location')) ?: 'Select Location on Map' }}
                            </a>
                            <input type="hidden" name="location"  value="{{ old('location',  request('location')) }}">
                            <input type="hidden" name="latitude"  value="{{ old('latitude',  request('latitude')) }}">
                            <input type="hidden" name="longitude" value="{{ old('longitude', request('longitude')) }}">
                        </div>

                        <div class="rp-field">
                            <label>Evidence</label>
                            <label class="rp-btn-file">
                                📷 <span id="fileName">Upload Photo/Video</span>
                                <input type="file" name="evidence" id="evidence" accept="image/*,video/mp4">
                            </label>
                            @error('evidence')<p class="rp-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <label class="rp-anon">
                        <input type="checkbox" name="anonymous" id="anonymous" value="1" {{ old('anonymous') ? 'checked' : '' }}>
                        Submit report anonymously
                    </label>

                    <div class="rp-actions">
                        <a href="{{ route('dashboard') }}" class="rp-cancel">Cancel</a>
                        <button type="submit" class="rp-submit">Submit Report</button>
                    </div>
                </form>

                <!-- INCIDENT TYPES -->
                <div class="rp-card rp-types">
                    <h3>Incident Types</h3>
                    <button type="button" class="rp-type" data-type="Illegal Fishing"><i class="c-red">⚠</i> Illegal Fishing</button>
                    <button type="button" class="rp-type" data-type="Coastal Pollution"><i class="c-blue">≈</i> Coastal Pollution</button>
                    <button type="button" class="rp-type" data-type="Red Tide"><i class="c-red">⚠</i> Red Tide</button>
                    <button type="button" class="rp-type" data-type="Coastal Erosion"><i class="c-amber">▥</i> Coastal Erosion</button>
                    <button type="button" class="rp-type" data-type="Storm Surge"><i class="c-blue">≈</i> Storm Surge</button>
                    <button type="button" class="rp-type" data-type="Other"><i class="c-gray">≡</i> Other</button>
                </div>

            </div>

        </main>

    </div>

</div>

<script>
    const specifics = {
        'Illegal Fishing':   ['Dynamite Fishing', 'Cyanide Fishing', 'Fine-mesh Net Use', 'Fishing in Protected Area'],
        'Coastal Pollution': ['Waste Dumping', 'Oil Spill', 'Plastic Waste'],
        'Red Tide':          ['Discolored Water', 'Dead Fish', 'Shellfish Warning'],
        'Coastal Erosion':   ['Shoreline Erosion', 'Mangrove Destruction'],
        'Storm Surge':       ['High Waves', 'Coastal Flooding'],
        'Other':             ['Other']
    };

    const form = document.getElementById('reportForm');
    const type = document.getElementById('incident_type');
    const spec = document.getElementById('specific_incident');
    const desc = document.getElementById('description');
    const anon = document.getElementById('anonymous');
    const file = document.getElementById('evidence');
    const KEY  = 'bb_report_draft';

    function fillSpecific(selected) {
        spec.innerHTML = '<option value="">Select specific incident</option>';
        (specifics[type.value] || []).forEach(s => spec.add(new Option(s, s, false, s === selected)));
    }

    type.addEventListener('change', () => fillSpecific());

    document.querySelectorAll('.rp-type').forEach(b => b.addEventListener('click', () => {
        type.value = b.dataset.type;
        fillSpecific();
        save();
    }));

    file.addEventListener('change', () => {
        document.getElementById('fileName').textContent = file.files[0] ? file.files[0].name : 'Upload Photo/Video';
    });

    // keep what was typed while the resident picks a location on the map page
    function save() {
        sessionStorage.setItem(KEY, JSON.stringify({ t: type.value, s: spec.value, d: desc.value, a: anon.checked }));
    }
    form.addEventListener('input', save);
    form.addEventListener('change', save);
    form.addEventListener('submit', () => sessionStorage.removeItem(KEY));

    fillSpecific(@json(old('specific_incident')));

    const draft = JSON.parse(sessionStorage.getItem(KEY) || 'null');
    if (draft && !type.value) {
        type.value = draft.t;
        fillSpecific(draft.s);
        desc.value = draft.d;
        anon.checked = draft.a;
    }
</script>

@endsection