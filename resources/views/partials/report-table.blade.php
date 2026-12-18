<table>
    <thead>
        <tr>
            <th>Report ID</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($reports as $report)
            <tr>
                <td>{{ $report->report_code }}</td>
                <td>{{ $report->status }}</td>
                <td>{{ $report->created_at->format('M d, Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No reports yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>