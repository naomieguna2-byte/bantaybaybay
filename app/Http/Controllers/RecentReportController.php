<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecentReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => 'nullable|date']);

        $period = in_array($request->period, ['daily', 'weekly', 'monthly', 'yearly'])
            ? $request->period : 'all';

        $date = $request->filled('date') ? Carbon::parse($request->date) : now();

        $query = Report::with('user')->latest();
        $label = 'Latest 20 reports';
        $prev = $next = null;

        if ($period === 'all') {
            $query->limit(20);
        } else {
            switch ($period) {
                case 'weekly':
                    $start = $date->copy()->startOfWeek();
                    $end   = $date->copy()->endOfWeek();
                    $label = $start->format('M d') . ' – ' . $end->format('M d, Y');
                    $prev  = $date->copy()->subWeek();
                    $next  = $date->copy()->addWeek();
                    break;
                case 'monthly':
                    $start = $date->copy()->startOfMonth();
                    $end   = $date->copy()->endOfMonth();
                    $label = $date->format('F Y');
                    $prev  = $date->copy()->subMonthNoOverflow();
                    $next  = $date->copy()->addMonthNoOverflow();
                    break;
                case 'yearly':
                    $start = $date->copy()->startOfYear();
                    $end   = $date->copy()->endOfYear();
                    $label = $date->format('Y');
                    $prev  = $date->copy()->subYear();
                    $next  = $date->copy()->addYear();
                    break;
                default: // daily
                    $start = $date->copy()->startOfDay();
                    $end   = $date->copy()->endOfDay();
                    $label = $date->format('F d, Y');
                    $prev  = $date->copy()->subDay();
                    $next  = $date->copy()->addDay();
            }

            $query->whereBetween('created_at', [$start, $end]);
            $prev = $prev->toDateString();
            $next = $next->toDateString();
        }

        $reports = $query->get();

        return view('admin.recent-reports', compact('reports', 'period', 'label', 'prev', 'next'));
    }
}