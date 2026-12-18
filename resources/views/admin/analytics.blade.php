@extends('layouts.admin-portal')

@section('title', 'Analytics & Reports')

@section('admin')

@php
    $types = [
        ['Illegal Fishing', $byType['Illegal Fishing'] ?? 0, '#2f6fe0'],
        ['Pollution',       $byType['Coastal Pollution'] ?? 0, '#f5a524'],
        ['Red Tide',        $byType['Red Tide'] ?? 0, '#e5484d'],
        ['Erosion',         $byType['Coastal Erosion'] ?? 0, '#2fa36b'],
    ];
    $types[] = ['Other', max(0, $total - array_sum(array_column($types, 1))), '#8e5cd0'];

    $resolved = $byStatus['resolved'] ?? 0;
    $verified = $byStatus['verified'] ?? 0;
    $pending  = ($byStatus['pending'] ?? 0) + ($byStatus['under_review'] ?? 0);
    $pc = fn ($n) => $total ? round($n / $total * 100) : 0;

    $brgy = $byBarangay->sortDesc()->take(5);
    $max  = max(1, $brgy->max() ?? 1);
@endphp

<style>
    .an-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;color:#6b8196;font-size:14px}
    .an-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:18px}
    .an-head{display:flex;justify-content:space-between;align-items:baseline}
    .an-head b{font-size:30px;color:#0b2f4d}
    .an-head small{color:#6b8196;font-weight:600}
    .an-donut{display:flex;align-items:center;gap:26px}
    .an-wrap{position:relative;width:170px;height:170px;flex:none}
    .an-center{position:absolute;inset:0;display:grid;place-content:center;text-align:center}
    .an-center b{font-size:26px;color:#0b2f4d;line-height:1}
    .an-center small{font-size:11px;color:#6b8196}
    .an-leg{flex:1;font-size:14px}
    .an-leg div{display:flex;align-items:center;gap:8px;padding:5px 0}
    .an-leg i{width:10px;height:10px;border-radius:50%}
    .an-leg b{margin-left:auto}
    .an-bar{display:flex;align-items:center;gap:12px;margin-bottom:12px;font-size:14px}
    .an-bar span:first-child{width:90px;color:#0b2f4d;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
    .an-bar .tr{flex:1;height:12px;background:#e6eef2;border-radius:99px}
    .an-bar .tr i{display:block;height:100%;background:#0e8b99;border-radius:99px}
    .an-bar b{width:28px;text-align:right}
    @media(max-width:900px){.an-grid{grid-template-columns:1fr}.an-donut{flex-direction:column}}
    @media print{.sidebar,.topbar,.an-top .ad-btn{display:none!important}}
</style>

<div class="an-top">
    <span>{{ now()->format('F Y') }} · all barangays</span>
    <button type="button" class="ad-btn" onclick="window.print()">Export report</button>
</div>

<div class="an-grid">

    <div class="ad-card">
        <div class="an-head"><h3>Reports This Month</h3><div><b>{{ array_sum($weekly) }}</b> <small>Total</small></div></div>
        <div style="height:250px"><canvas id="lineC"></canvas></div>
    </div>

    <div class="ad-card">
        <h3>Incident Types</h3>
        <div class="an-donut">
            <div class="an-wrap">
                <canvas id="typeC"></canvas>
                <div class="an-center"><b>{{ $total }}</b><small>Total</small></div>
            </div>
            <div class="an-leg">
                @foreach($types as $t)
                    <div><i style="background:{{ $t[2] }}"></i>{{ $t[0] }}<b>{{ $t[1] }}</b></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="ad-card">
        <h3>Reports by Barangay</h3>
        @forelse($brgy as $name => $count)
            <div class="an-bar">
                <span>{{ \Illuminate\Support\Str::before($name ?: 'Unspecified', ',') }}</span>
                <span class="tr"><i style="width:{{ round($count / $max * 100) }}%"></i></span>
                <b>{{ $count }}</b>
            </div>
        @empty
            <div class="ad-empty">No data yet.</div>
        @endforelse
    </div>

    <div class="ad-card">
        <h3>Report Status</h3>
        <div class="an-donut">
            <div class="an-wrap">
                <canvas id="statusC"></canvas>
                <div class="an-center"><b>{{ $total }}</b><small>Total</small></div>
            </div>
            <div class="an-leg">
                <div><i style="background:#2fa36b"></i>Resolved<b>{{ $resolved }}</b></div>
                <div><i style="background:#2f6fe0"></i>Verified<b>{{ $verified }}</b></div>
                <div><i style="background:#f5a524"></i>Pending<b>{{ $pending }}</b></div>
                <div style="font-size:11px;color:#6b8196;display:block;margin-top:6px">{{ $pc($resolved) }}% resolved · {{ $pc($verified) }}% verified · {{ $pc($pending) }}% pending</div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const valueLabels = {
        id: 'valueLabels',
        afterDatasetsDraw(c) {
            const ctx = c.ctx;
            c.getDatasetMeta(0).data.forEach((p, i) => {
                ctx.fillStyle = '#0b2f4d';
                ctx.font = 'bold 12px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(c.data.datasets[0].data[i], p.x, p.y - 10);
            });
        }
    };

    new Chart(lineC, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{ data: @json(array_values($weekly)), borderColor: '#0e8b99', backgroundColor: 'rgba(14,139,153,.16)', fill: true, tension: 0, pointRadius: 4, pointBackgroundColor: '#0e8b99' }]
        },
        options: {
            maintainAspectRatio: false,
            layout: { padding: { top: 24 } },
            plugins: { legend: { display: false } },
            scales: { y: { display: false, beginAtZero: true }, x: { grid: { display: false } } }
        },
        plugins: [valueLabels]
    });

    const donut = (id, data, colors) => new Chart(document.getElementById(id), {
        type: 'doughnut',
        data: { datasets: [{ data: data, backgroundColor: colors, borderWidth: 0 }] },
        options: { cutout: '62%', plugins: { legend: { display: false }, tooltip: { enabled: false } } }
    });

    donut('typeC',   @json(array_column($types, 1)), @json(array_column($types, 2)));
    donut('statusC', [{{ $resolved }}, {{ $verified }}, {{ $pending }}], ['#2fa36b', '#2f6fe0', '#f5a524']);
</script>

@endsection