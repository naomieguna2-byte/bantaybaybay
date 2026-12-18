@extends('layouts.portal')
@section('title','My Reports | Bantay Baybay')
@section('page')

<style>
    .page-heading h1{font-size:28px}
    .page-heading p{font-size:15px}
    .page-heading .btn{font-size:15px;padding:14px 24px}

    .filter-row{gap:14px;margin-bottom:22px}
    .filter-row input{max-width:360px;font-size:15px;padding:13px 14px}
    .filter-row select{width:200px;font-size:15px;padding:13px 14px;border-radius:10px}

    .report-cards{gap:14px}
    .report-card{padding:18px;gap:18px;border-radius:12px}
    .thumb{width:96px;height:76px;font-size:32px;border-radius:10px}
    .report-info h3{font-size:19px;margin:0 0 8px;color:#0b2f4d}
    .report-info p{font-size:15px;margin:0 0 8px}
    .report-info small{font-size:13px}
    .report-side{gap:10px;min-width:140px}
    .report-side .status{font-size:13px;padding:7px 14px}
    .report-side .btn-small{font-size:14px;padding:11px 18px;width:100%}
    .report-delete{background:#fdecec;color:#e5484d;border:1px solid #f6caca;padding:10px 14px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;width:100%}
    .panel .empty{font-size:17px;padding:40px 0}

    @media(max-width:650px){
        .thumb{width:60px;height:60px;font-size:24px}
        .report-info h3{font-size:17px}
        .report-side{min-width:0}
    }
</style>

<div class="page-heading">
    <div>
        <h1>My Reports</h1>
        <p>View and track all your submitted reports.</p>
    </div>
    <a class="btn" href="{{ route('reports.create') }}">＋ New Report</a>
</div>

@if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
@if (session('error'))<div class="alert error">{{ session('error') }}</div>@endif

<div class="panel">
    <div class="filter-row">
        <input type="search" placeholder="Search reports..." data-filter>
        <select data-status-filter>
            <option value="">All Status</option>
            <option>Pending</option>
            <option>Under Review</option>
            <option>Verified</option>
            <option>Resolved</option>
            <option>Rejected</option>
        </select>
    </div>

    <div class="report-cards">
        @forelse($reports as $report)
            <article class="report-card" data-report-row>
                <div class="thumb">🌊</div>

                <div class="report-info">
                    <h3>{{ $report->incident_type ?: 'Unspecified' }}</h3>
                    <p>{{ $report->description }}</p>
                    <small>{{ $report->code }} · {{ $report->specific_incident ?: 'N/A' }} · {{ $report->created_at->format('M d, Y') }}</small>
                </div>

                <div class="report-side">
                    <span class="status {{ str_replace('_','-',$report->status) }}">{{ $report->status_label }}</span>

                    <a class="btn btn-small" href="{{ route('reports.show',$report) }}">Track Report</a>

                    @if (in_array($report->status, ['pending', 'rejected']))
                        <form method="POST" action="{{ route('reports.destroy', $report) }}" style="margin:0;width:100%"
                              onsubmit="return confirm('Delete report {{ $report->code }}? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="report-delete">🗑 Delete</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty">You haven't submitted any reports yet.</p>
        @endforelse
    </div>
</div>

@endsection