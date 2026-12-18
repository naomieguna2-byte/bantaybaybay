<div class="table-wrap"><table><thead><tr><th>Report</th><th>Category</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($reports as $report)<tr><td><b>{{ $report->title }}</b><small>{{ $report->reference_no }}</small></td><td>{{ $report->category }}</td><td>{{ optional($report->reported_at)->format('M d, Y') }}</td><td><span class="status {{ strtolower(str_replace(' ','-',$report->status)) }}">{{ $report->status }}</span></td><td><a class="table-action" href="{{ Auth::user()->role==='admin'?route('admin.reports.show',$report):route('reports.show',$report) }}">View Details</a></td></tr>
@empty<tr><td colspan="5" class="empty">No reports found.</td></tr>@endforelse
</tbody></table></div>
