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

    // Calendar picker settings
    $current = \Carbon\Carbon::parse(request('date') ?: now()->toDateString());
    $calMode = $period === 'monthly' ? 'month' : ($period === 'yearly' ? 'year' : 'day');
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
    .rr-btns{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
    .rr-sum{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
    .rr-sum span{background:#f4f8fa;border-radius:99px;padding:8px 16px;font-size:14px;font-weight:700;color:#0b2f4d}
    .rr-sum b{color:#0e8b99}

    /* ===== CUSTOM CALENDAR ===== */
    .cal{position:relative}
    .cal-trigger{display:flex;align-items:center;gap:12px;padding:13px 18px;border:1.5px solid #0e8b99;border-radius:14px;background:#fff;color:#0e8b99;font:inherit;font-size:16px;font-weight:700;cursor:pointer;transition:.15s}
    .cal-trigger:hover,.cal-trigger[aria-expanded="true"]{background:#effafb;box-shadow:0 6px 18px rgba(14,139,153,.18)}
    .cal-trigger svg{width:20px;height:20px;flex:none}
    .cal-trigger .chev{width:16px;height:16px;opacity:.7}

    .cal-pop{position:fixed;z-index:9999;width:360px;max-width:calc(100vw - 24px);padding:20px;background:#fff;border:1px solid #e3eef1;border-radius:22px;box-shadow:0 24px 60px rgba(11,47,77,.22);animation:calIn .16s ease-out}
    .cal-pop[hidden]{display:none}
    @keyframes calIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}

    .cal-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:16px}
    .cal-title{font-size:19px;font-weight:800;color:#0b2f4d}
    .cal-sel{display:flex;gap:6px;flex:1;justify-content:center}
    .cal-sel select{padding:9px 10px;border:1.5px solid #dbe6ec;border-radius:12px;background:#fff;color:#0b2f4d;font:inherit;font-size:15px;font-weight:800;cursor:pointer}
    .cal-sel select:hover{border-color:#0e8b99}
    .cal-sel select:focus{outline:0;border-color:#0e8b99;box-shadow:0 0 0 3px rgba(14,139,153,.15)}
    .cal-nav{width:40px;height:40px;border:0;border-radius:50%;background:#f1f7f9;color:#0b2f4d;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.15s;flex:none}
    .cal-nav:hover{background:#0e8b99;color:#fff}
    .cal-nav svg{width:18px;height:18px}

    .cal-week,.cal-days{display:grid;grid-template-columns:repeat(7,1fr);gap:4px}
    .cal-week{margin-bottom:6px}
    .cal-week span{text-align:center;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#6b8196;padding:6px 0}

    .cal-day{height:44px;border:0;border-radius:50%;background:transparent;font:inherit;font-size:15.5px;font-weight:600;color:#0b2f4d;cursor:pointer;transition:.12s}
    .cal-day:hover{background:#e4f6f7}
    .cal-day.out{color:#b5c4cf;font-weight:500}
    .cal-day.inweek{background:#e4f6f7;border-radius:0}
    .cal-day.today{box-shadow:inset 0 0 0 2px #0e8b99;color:#0e8b99;font-weight:800}
    .cal-day.sel{background:#0e8b99;color:#fff;font-weight:800;border-radius:50%;box-shadow:0 8px 18px rgba(14,139,153,.38)}

    .cal-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
    .cal-cell{height:56px;border:0;border-radius:14px;background:#f4f8fa;font:inherit;font-size:16px;font-weight:700;color:#0b2f4d;cursor:pointer;transition:.12s}
    .cal-cell:hover{background:#e4f6f7}
    .cal-cell.today{box-shadow:inset 0 0 0 2px #0e8b99;color:#0e8b99}
    .cal-cell.sel{background:#0e8b99;color:#fff;box-shadow:0 8px 18px rgba(14,139,153,.38)}

    .cal-foot{display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:14px;border-top:1px solid #eef3f6}
    .cal-foot small{color:#6b8196;font-size:13px}
    .cal-today{border:0;background:#e4f6f7;color:#0e8b99;font:inherit;font-size:14px;font-weight:800;padding:9px 18px;border-radius:99px;cursor:pointer}
    .cal-today:hover{background:#0e8b99;color:#fff}

    @media print{.sidebar,.topbar,.rr-tabs,.rr-btns,.ad-link,.cal{display:none!important}}
</style>

<div class="ad-card rr">
    <div class="ad-head">
        <h3>All Reports</h3>
        <a class="ad-link" href="{{ route('admin.reports.index') }}">View All</a>
    </div>

    @if(session('success'))<div class="ad-flash">{{ session('success') }}</div>@endif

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
                {{-- CALENDAR PICKER --}}
                <div class="cal" id="cal"
                     data-mode="{{ $calMode }}"
                     data-weekly="{{ $period === 'weekly' ? 1 : 0 }}"
                     data-value="{{ $current->toDateString() }}"
                     data-period="{{ $period }}"
                     data-url="{{ route('admin.recent') }}">
                    <button type="button" class="cal-trigger" aria-haspopup="true" aria-expanded="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16.5" rx="3"/><path d="M3 9.5h18M8 3v3M16 3v3"/></svg>
                        <span class="cal-label"></span>
                        <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div class="cal-pop" hidden></div>
                </div>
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
                    $code = $r->report_code ?: 'BB-' . str_pad($r->id, 6, '0', STR_PAD_LEFT);
                @endphp
                <tr style="background:{{ $c[0] }}">
                    <td class="mute" style="border-left:6px solid {{ $c[1] }}">
                        {{ $code }}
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

<script>
(function () {
    const root = document.getElementById('cal');
    if (!root) return;

    const mode   = root.dataset.mode;            // day | month | year
    const weekly = root.dataset.weekly === '1';
    const MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    const SHORT  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const DOW    = ['Mo','Tu','We','Th','Fr','Sa','Su'];

    // selectable year range in the dropdown
    const FIRST_YEAR = 2020, LAST_YEAR = 2035;

    const pad   = n => String(n).padStart(2, '0');
    const fmt   = d => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    const parse = s => { const p = s.split('-').map(Number); return new Date(p[0], p[1] - 1, p[2]); };
    const mondayOf = d => {
        const x = new Date(d.getFullYear(), d.getMonth(), d.getDate());
        x.setDate(x.getDate() - ((x.getDay() + 6) % 7));
        return x;
    };

    const selected = parse(root.dataset.value);
    const selStr   = fmt(selected);
    const todayStr = fmt(new Date());
    const today    = parse(todayStr);

    let viewYear  = selected.getFullYear();
    let viewMonth = selected.getMonth();

    const trigger = root.querySelector('.cal-trigger');
    const label   = root.querySelector('.cal-label');
    const pop     = root.querySelector('.cal-pop');

    const ARROW_L = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>';
    const ARROW_R = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>';

    function yearSelect() {
        const lo = Math.min(FIRST_YEAR, viewYear), hi = Math.max(LAST_YEAR, viewYear);
        let h = '<select data-sel="year" aria-label="Year">';
        for (let y = lo; y <= hi; y++) h += '<option value="' + y + '"' + (y === viewYear ? ' selected' : '') + '>' + y + '</option>';
        return h + '</select>';
    }

    function monthSelect() {
        let h = '<select data-sel="month" aria-label="Month">';
        MONTHS.forEach((m, i) => h += '<option value="' + i + '"' + (i === viewMonth ? ' selected' : '') + '>' + m + '</option>');
        return h + '</select>';
    }

    function labelText() {
        if (mode === 'month') return MONTHS[selected.getMonth()] + ' ' + selected.getFullYear();
        if (mode === 'year')  return String(selected.getFullYear());
        if (weekly) {
            const s = mondayOf(selected);
            const e = new Date(s.getFullYear(), s.getMonth(), s.getDate() + 6);
            const o = { month: 'short', day: 'numeric' };
            return s.toLocaleDateString('en-US', o) + ' – ' + e.toLocaleDateString('en-US', o) + ', ' + e.getFullYear();
        }
        return selected.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function go(value) {
        const url = new URL(root.dataset.url, window.location.origin);
        url.searchParams.set('period', root.dataset.period);
        url.searchParams.set('date', value);
        window.location.href = url.toString();
    }

    function render() {
        let title = '', body = '';

        if (mode === 'day') {
            title = '<div class="cal-sel">' + monthSelect() + yearSelect() + '</div>';
            const first = new Date(viewYear, viewMonth, 1);
            const start = new Date(viewYear, viewMonth, 1 - ((first.getDay() + 6) % 7));
            const selWeek = fmt(mondayOf(selected));

            body += '<div class="cal-week">' + DOW.map(d => '<span>' + d + '</span>').join('') + '</div>';
            body += '<div class="cal-days">';
            for (let i = 0; i < 42; i++) {
                const d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i);
                const s = fmt(d);
                let c = 'cal-day';
                if (d.getMonth() !== viewMonth) c += ' out';
                if (weekly && fmt(mondayOf(d)) === selWeek) c += ' inweek';
                if (s === todayStr) c += ' today';
                if (s === selStr) c += ' sel';
                body += '<button type="button" class="' + c + '" data-v="' + s + '">' + d.getDate() + '</button>';
            }
            body += '</div>';
        } else if (mode === 'month') {
            title = '<div class="cal-sel">' + yearSelect() + '</div>';
            body += '<div class="cal-grid">';
            SHORT.forEach((m, i) => {
                let c = 'cal-cell';
                if (viewYear === today.getFullYear() && i === today.getMonth()) c += ' today';
                if (viewYear === selected.getFullYear() && i === selected.getMonth()) c += ' sel';
                body += '<button type="button" class="' + c + '" data-v="' + viewYear + '-' + pad(i + 1) + '-01">' + m + '</button>';
            });
            body += '</div>';
        } else {
            const base = viewYear - (viewYear % 12);
            title = '<div class="cal-title">' + base + ' – ' + (base + 11) + '</div>';
            body += '<div class="cal-grid">';
            for (let y = base; y < base + 12; y++) {
                let c = 'cal-cell';
                if (y === today.getFullYear()) c += ' today';
                if (y === selected.getFullYear()) c += ' sel';
                body += '<button type="button" class="' + c + '" data-v="' + y + '-01-01">' + y + '</button>';
            }
            body += '</div>';
        }

        const hint = weekly ? 'Pick any day to see its week' : 'Pick month and year from the lists';

        pop.innerHTML =
            '<div class="cal-head">' +
                '<button type="button" class="cal-nav" data-nav="-1" aria-label="Previous">' + ARROW_L + '</button>' +
                title +
                '<button type="button" class="cal-nav" data-nav="1" aria-label="Next">' + ARROW_R + '</button>' +
            '</div>' +
            body +
            '<div class="cal-foot"><small>' + hint + '</small>' +
                '<button type="button" class="cal-today" data-v="' + todayStr + '">Today</button></div>';
    }

    function navigate(step) {
        if (mode === 'day') {
            viewMonth += step;
            if (viewMonth < 0)  { viewMonth = 11; viewYear--; }
            if (viewMonth > 11) { viewMonth = 0;  viewYear++; }
        } else if (mode === 'month') {
            viewYear += step;
        } else {
            viewYear += step * 12;
        }
        render();
    }

    function place() {
        const r = trigger.getBoundingClientRect();
        pop.style.top   = (r.bottom + 10) + 'px';
        pop.style.right = Math.max(12, window.innerWidth - r.right) + 'px';
    }

    function open()  { render(); pop.hidden = false; place(); trigger.setAttribute('aria-expanded', 'true'); }
    function close() { pop.hidden = true; trigger.setAttribute('aria-expanded', 'false'); }

    label.textContent = labelText();

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        pop.hidden ? open() : close();
    });

    pop.addEventListener('click', function (e) {
        e.stopPropagation();   // keep the popup open while it re-renders
        const nav = e.target.closest('[data-nav]');
        if (nav) { navigate(parseInt(nav.dataset.nav, 10)); return; }
        const pick = e.target.closest('[data-v]');
        if (pick) go(pick.dataset.v);
    });

    // month / year dropdowns
    pop.addEventListener('change', function (e) {
        const s = e.target.closest('[data-sel]');
        if (!s) return;
        if (s.dataset.sel === 'month') viewMonth = parseInt(s.value, 10);
        else viewYear = parseInt(s.value, 10);
        render();
    });

    document.addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    window.addEventListener('resize', function () { if (!pop.hidden) place(); });
    window.addEventListener('scroll', function () { if (!pop.hidden) close(); }, true);
})();
</script>

@endsection