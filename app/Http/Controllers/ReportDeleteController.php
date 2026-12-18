<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class ReportDeleteController extends Controller
{
    // RESIDENT: delete own report (only if Pending or Rejected)
    public function destroy(Report $report)
    {
        // Only the owner can delete their report
        if ((int) $report->user_id !== (int) Auth::id()) {
            abort(403, 'You can only delete your own reports.');
        }

        $status = strtolower(trim($report->status ?? ''));

        if (! in_array($status, ['pending', 'rejected'])) {
            return back()->with('error', 'Only Pending or Rejected reports can be deleted.');
        }

        return $this->deleteReport($report, 'reports.index');
    }

    // ADMIN: delete any report
    public function adminDestroy(Report $report)
    {
        return $this->deleteReport($report, 'admin.reports.index');
    }

    private function deleteReport(Report $report, string $redirectRoute)
    {
        try {
            $code = 'BB-' . str_pad($report->id, 6, '0', STR_PAD_LEFT);
            $report->delete();

            return redirect()->route($redirectRoute)
                ->with('success', "Report {$code} has been deleted successfully.");
        } catch (QueryException $e) {
            return back()->with('error', 'This report could not be deleted because other records are linked to it.');
        }
    }
}