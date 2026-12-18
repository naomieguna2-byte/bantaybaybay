@extends('layouts.admin-portal')

@section('title', 'Incident Verification')

@section('admin')

<style>
    .vf-info{width:100%;border-collapse:collapse;font-size:14px;margin-bottom:18px}
    .vf-info td{padding:11px 0;border-bottom:1px solid #eef3f6}
    .vf-info td:first-child{color:#6b8196;width:130px}
    .vf-info td:last-child{font-weight:700;color:#0b2f4d}
    .vf-evidence img,.vf-evidence video{width:220px;height:140px;object-fit:cover;border-radius:10px}
    .vf-form select,.vf-form textarea{width:100%;padding:12px;border:1px solid #dbe6ec;border-radius:10px;font:inherit;font-size:14px;box-sizing:border-box;margin-bottom:14px}
    .vf-form textarea{height:140px;resize:vertical}
    .vf-form label{display:block;font-weight:700;font-size:13px;margin-bottom:6px;color:#0b2f4d}
    .vf-btns{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
    .vf-btns button{border:0;border-radius:10px;padding:13px;color:#fff;font-weight:700;font-size:14px;cursor:pointer}
    .b-red{background:#e5484d}.b-blue{background:#2f80ed}.b-green{background:#2fa36b}
</style>

@if(session('success'))
    <div class="ad-flash">{{ session('success') }}</div>
@endif

<div class="ad-2col">

    <div class="ad-card">
        <h2 style="margin:0;font-size:24px;color:#0b2f4d">Incident Report #{{ $report->report_code }}</h2>
        <p style="margin:2px 0 14px;color:#6b8196;font-size:13px">Incident Information</p>

        <table class="vf-info">
            <tr><td>Type</td><td>{{ $report->incident_type }}</td></tr>
            <tr><td>Category</td><td>{{ $report->specific_incident }}</td></tr>
            <tr><td>Location</td><td>{{ \Illuminate\Support\Str::before($report->location ?? '', ',') }}</td></tr>
            <tr><td>Date</td><td>{{ $report->created_at->format('M d, Y') }}</td></tr>
            <tr><td>Description</td><td>{{ $report->description }}</td></tr>
            <tr><td>Reporter</td><td>{{ $report->anonymous ? 'Anonymous' : ($report->user->name ?? 'Unknown') }}</td></tr>
        </table>

        <div style="font-size:13px;font-weight:700;color:#6b8196;margin-bottom:8px">Evidence</div>
        <div class="vf-evidence">
            @if($report->evidence)
                @if(str_ends_with(strtolower($report->evidence), '.mp4'))
                    <video src="{{ asset('storage/' . $report->evidence) }}" controls></video>
                @else
                    <img src="{{ asset('storage/' . $report->evidence) }}" alt="Evidence">
                @endif
            @else
                <span style="color:#6b8196;font-size:14px">No evidence uploaded.</span>
            @endif
        </div>
    </div>

    <form class="ad-card vf-form" method="POST" action="{{ route('admin.reports.status', $report) }}">
        @csrf
        @method('PATCH')

        <h3>Status</h3>

        <select name="status" id="st">
            @foreach(['pending' => 'Pending', 'under_review' => 'Under Review', 'verified' => 'Verified', 'resolved' => 'Resolved', 'rejected' => 'Rejected'] as $v => $l)
                <option value="{{ $v }}" {{ $report->status === $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>

        <label>Actions</label>
        <textarea name="remarks" placeholder="Enter verification remarks...">{{ old('remarks', $report->remarks) }}</textarea>

        <div class="vf-btns">
            <button type="submit" class="b-red"   onclick="st.value='rejected'">Reject</button>
            <button type="submit" class="b-blue"  onclick="st.value='verified'">Verify</button>
            <button type="submit" class="b-green" onclick="st.value='resolved'">Resolve</button>
        </div>
    </form>

</div>

@endsection