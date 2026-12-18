@extends('layouts.app')

@section('title', 'Report Submitted')

@section('content')

<div class="auth-scene">
    <div class="auth-card success-card">
        <div class="success-icon">✓</div>

        <h2>REPORT SUBMITTED</h2>
        <p>Your report has been successfully submitted.</p>

        <div class="reference-box">
            <small>REFERENCE NUMBER</small>
            <b>{{ $report->report_code ?: 'BB-' . str_pad($report->id, 6, '0', STR_PAD_LEFT) }}</b>
        </div>

        <a class="btn btn-full" href="{{ route('reports.show', $report) }}">Track Your Report</a>
        <a class="back-link" href="{{ route('dashboard') }}">Back to Dashboard</a>
    </div>
</div>

<script>
    // clear the saved report form draft after a successful submit
    sessionStorage.removeItem('bb_report_draft');
</script>

@endsection