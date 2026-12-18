@extends('layouts.admin-portal')

@section('title', 'Incident Reports')

@section('admin')

@php
    $labels = [
        'pending'      => ['Pending', 's-pending'],
        'under_review' => ['Under Review', 's-pending'],
        'verified'     => ['Verified', 's-verified'],
        'resolved'     => ['Resolved', 's-resolved'],
        'rejected'     => ['Rejected', 's-rejected'],
    ];
@endphp

<div class="ad-card">
    <table class="ad-table">
        <thead>
            <tr><th>ID</th><th>Type</th><th>Location</th><th>Reporter</th><th>Status</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($reports as $r)
                @php $s = $labels[$r->status] ?? ['Pending', 's-pending']; @endphp
                <tr>
                    <td class="mute">{{ $r->report_code }}</td>
                    <td><b>{{ $r->incident_type }}</b></td>
                    <td>{{ \Illuminate\Support\Str::before($r->location ?? '', ',') }}</td>
                    <td>{{ $r->anonymous ? 'Anonymous' : ($r->user->name ?? 'Unknown') }}</td>
                    <td><span class="ad-badge {{ $s[1] }}">{{ $s[0] }}</span></td>
                    <td>{{ $r->created_at->format('M d, Y') }}</td>
                    <td><a class="ad-link" href="{{ route('admin.reports.show', $r) }}">Review</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="ad-empty">No reports yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection