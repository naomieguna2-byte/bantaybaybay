<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BantayController extends Controller
{
    // ==========================================
    // PUBLIC
    // ==========================================

    public function landing()
    {
        return view('landing');
    }

    // ==========================================
    // RESIDENT AUTHENTICATION
    // ==========================================

    public function loginForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials['role'] = 'user';
        $credentials['is_active'] = 1;

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->route('dashboard')
                ->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors([
                'email' => 'Invalid resident email or password, or your account is disabled.',
            ])
            ->onlyInput('email');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = new User();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->role = 'user';
        $user->is_active = 1;

        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registration successful!');
    }

    // ==========================================
    // ADMIN AUTHENTICATION
    // ==========================================

    public function adminLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials['role'] = 'admin';
        $credentials['is_active'] = 1;

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome, Administrator!');
        }

        return back()
            ->withErrors([
                'email' => 'Invalid admin credentials. Check your email, password, and account role.',
            ])
            ->onlyInput('email');
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    // RESIDENT LOGOUT
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have successfully logged out.');
    }

    // ADMIN LOGOUT
    public function adminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Administrator successfully logged out.');
    }

    // ==========================================
    // PROFILE
    // ==========================================

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = $request->user();

        $user->name = $data['name'];
        $user->save();

        return back()->with('success', 'Name updated successfully.');
    }

    // ==========================================
    // RESIDENT DASHBOARD
    // ==========================================

    public function dashboard()
    {
        $id = Auth::id();

        $total = Report::where('user_id', $id)->count();

        $review = Report::where('user_id', $id)
            ->whereIn('status', ['pending', 'under_review'])
            ->count();

        $resolved = Report::where('user_id', $id)
            ->where('status', 'resolved')
            ->count();

        $reports = Report::where('user_id', $id)
            ->latest()
            ->limit(5)
            ->get();

        $alert = Alert::latest()->first();

        return view('user.dashboard', compact(
            'total',
            'review',
            'resolved',
            'reports',
            'alert'
        ));
    }

    // ==========================================
    // RESIDENT REPORTS
    // ==========================================

    public function createReport()
    {
        return view('user.report-create');
    }

    public function location()
    {
        return view('user.location');
    }

    public function storeReport(Request $request)
    {
        $data = $request->validate([
            'incident_type' => 'required|string',
            'specific_incident' => 'nullable|string',
            'description' => 'required|string',
            'location' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:20480',
        ]);

        $report = new Report();

        $report->user_id = Auth::id();

        $report->report_code = 'BB-' .
            str_pad(
                (Report::max('id') ?? 0) + 1,
                6,
                '0',
                STR_PAD_LEFT
            );

        $report->incident_type = $data['incident_type'];
        $report->specific_incident = $data['specific_incident'] ?? null;
        $report->description = $data['description'];
        $report->location = $data['location'] ?? null;
        $report->latitude = $data['latitude'] ?? null;
        $report->longitude = $data['longitude'] ?? null;
        $report->anonymous = $request->boolean('anonymous');
        $report->status = 'pending';

        if ($request->hasFile('evidence')) {
            $report->evidence = $request->file('evidence')
                ->store('evidence', 'public');
        }

        $report->save();

        return redirect()
            ->route('reports.submitted', $report);
    }

    public function submitted(Report $report)
    {
        abort_if($report->user_id !== Auth::id(), 403);

        return view('user.submitted', compact('report'));
    }

    public function myReports(Request $request)
    {
        $query = Report::where('user_id', Auth::id())->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $reports = $query->get();

        return view('user.reports', compact('reports'));
    }

    public function showReport(Report $report)
    {
        abort_if($report->user_id !== Auth::id(), 403);

        return view('user.tracking', compact('report'));
    }

    // ==========================================
    // ADMIN DASHBOARD
    // ==========================================

    public function adminDashboard()
    {
        $total = Report::count();

        $pending = Report::whereIn('status', [
            'pending',
            'under_review'
        ])->count();

        $verified = Report::where('status', 'verified')->count();

        $resolved = Report::where('status', 'resolved')->count();

        $reports = Report::with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'total',
            'pending',
            'verified',
            'resolved',
            'reports'
        ));
    }

    public function adminReports()
    {
        $reports = Report::with('user')->latest()->get();

        return view('admin.reports', compact('reports'));
    }

    public function mapDashboard()
    {
        $reports = Report::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $byType = Report::select(
            'incident_type',
            DB::raw('count(*) as total')
        )
            ->groupBy('incident_type')
            ->pluck('total', 'incident_type');

        return view('admin.map', compact('reports', 'byType'));
    }

    // ==========================================
    // ADMIN ALERTS
    // ==========================================

    public function alerts()
    {
        $alerts = Alert::latest()->get();

        return view('admin.alerts', compact('alerts'));
    }

    public function createAlert()
    {
        return view('admin.alert-create');
    }

    public function storeAlert(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|string',
            'area' => 'required|string',
            'title' => 'required|string|max:255',
            'severity' => 'required|in:low,moderate,high',
            'message' => 'required|string',
            'recipients' => 'nullable|array',
            'recipients.*' => 'string',
        ]);

        $alert = new Alert();

        $alert->type = $data['type'];
        $alert->area = $data['area'];
        $alert->title = $data['title'];
        $alert->severity = $data['severity'];
        $alert->message = $data['message'];
        $alert->recipients = implode(',', $data['recipients'] ?? []);

        $alert->save();

        return redirect()
            ->route('admin.alerts')
            ->with('success', 'Alert sent.');
    }

    // ==========================================
    // ADMIN REPORT MANAGEMENT
    // ==========================================

    public function adminReport(Report $report)
    {
        $report->load('user');

        return view('admin.report-show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,under_review,verified,resolved,rejected',
            'remarks' => 'nullable|string',
        ]);

        $report->status = $data['status'];
        $report->remarks = $data['remarks'] ?? $report->remarks;

        $report->save();

        return back()->with('success', 'Report updated.');
    }

    // ==========================================
    // USER MANAGEMENT
    // ==========================================

    public function users()
    {
        $users = User::latest()->get();

        $counts = Report::select(
            'user_id',
            DB::raw('count(*) as total')
        )
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('admin.users', compact('users', 'counts'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:user,admin',
            'password' => 'required|min:6',
        ]);

        $user = new User();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->password = Hash::make($data['password']);
        $user->is_active = 1;

        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('success', 'User added.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin',
            'password' => 'nullable|min:6',
        ]);

        if ($user->id === Auth::id() && $data['role'] !== 'admin') {
            return redirect()
                ->route('admin.users')
                ->with('error', 'You cannot remove your own admin role.');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('success', 'User updated.');
    }

    public function toggleUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'You cannot disable your own account.');
        }

        $user->is_active = !(bool) ($user->is_active ?? true);

        $user->save();

        return redirect()
            ->route('admin.users')
            ->with(
                'success',
                $user->is_active ? 'User enabled.' : 'User disabled.'
            );
    }

    // ==========================================
    // ADMIN SETTINGS
    // ==========================================

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        $user->save();

        return back()->with('success', 'Account updated.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = $request->user();

        $user->password = Hash::make($data['password']);

        $user->save();

        return back()->with('success', 'Password changed.');
    }

    // ==========================================
    // ANALYTICS
    // ==========================================

    public function analytics()
    {
        $total = Report::count();

        $byStatus = Report::select(
            'status',
            DB::raw('count(*) as total')
        )
            ->groupBy('status')
            ->pluck('total', 'status');

        $byType = Report::select(
            'incident_type',
            DB::raw('count(*) as total')
        )
            ->groupBy('incident_type')
            ->pluck('total', 'incident_type');

        $byBarangay = Report::select(
            'location',
            DB::raw('count(*) as total')
        )
            ->groupBy('location')
            ->pluck('total', 'location');

        $weekly = [
            1 => 0,
            2 => 0,
            3 => 0,
            4 => 0
        ];

        $thisMonth = Report::whereMonth(
            'created_at',
            now()->month
        )
            ->whereYear('created_at', now()->year)
            ->get();

        foreach ($thisMonth as $report) {
            $week = min(4, (int) ceil($report->created_at->day / 7));
            $weekly[$week]++;
        }

        return view('admin.analytics', compact(
            'total',
            'byStatus',
            'byType',
            'byBarangay',
            'weekly'
        ));
    }
}
