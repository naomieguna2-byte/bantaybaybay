<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\BantayController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ReportDeleteController;
use App\Http\Controllers\RecentReportController;

// ==========================================
// PUBLIC PAGES
// ==========================================

Route::get('/', [BantayController::class, 'landing'])
    ->name('home');

Route::view('/about', 'about')
    ->name('about');

// ADMIN LANDING PAGE
Route::view('/admin', 'admin.landing')
    ->name('admin.landing');


// ==========================================
// GUEST ROUTES (RESIDENT + ADMIN LOGIN)
// ==========================================

Route::middleware('guest')->group(function () {

    // ======================================
    // RESIDENT LOGIN / REGISTER
    // ======================================

    Route::get('/login', [BantayController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [BantayController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [BantayController::class, 'registerForm'])
        ->name('register');

    Route::post('/register', [BantayController::class, 'register'])
        ->name('register.submit');

    // ======================================
    // FORGOT / RESET PASSWORD
    // ======================================

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->name('password.update');

    // ======================================
    // ADMIN LOGIN
    // ======================================

    Route::get('/admin/login', [BantayController::class, 'adminLoginForm'])
        ->name('admin.login');

    Route::post('/admin/login', [BantayController::class, 'adminLogin'])
        ->name('admin.login.submit');

});


// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // LOGOUT (works for both resident & admin)
    // ======================================

    Route::post('/logout', function (Request $request) {

        $isAdmin = Auth::user()?->role === 'admin';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdmin) {
            return redirect()->route('admin.login')
                ->with('success', 'You have successfully logged out.');
        }

        return redirect()->route('login')
            ->with('success', 'You have successfully logged out.');

    })->name('logout');


    // ======================================
    // ADMIN LOGOUT
    // ======================================

    Route::post('/admin/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have successfully logged out.');

    })->name('admin.logout');


    // ======================================
    // RESIDENT ONLY
    // ======================================

    Route::middleware('role:user')->group(function () {

        Route::get('/dashboard', [BantayController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/profile', fn () => view('user.profile'))
            ->name('profile');

        Route::patch('/profile', [BantayController::class, 'updateProfile'])
            ->name('profile.update');

        Route::get('/alerts', fn () => view('user.alerts'))
            ->name('alerts.index');

        Route::get('/notifications', fn () => view('user.notifications'))
            ->name('notifications.index');

        // INCIDENT REPORTS (CRUD)
        Route::get('/reports/create', [BantayController::class, 'createReport'])      // CREATE (form)
            ->name('reports.create');

        Route::post('/reports', [BantayController::class, 'storeReport'])             // CREATE (save)
            ->name('reports.store');

        Route::get('/reports', [BantayController::class, 'myReports'])                // READ (list)
            ->name('reports.index');

        Route::get('/reports/{report}', [BantayController::class, 'showReport'])      // READ (details)
            ->name('reports.show');

        Route::delete('/reports/{report}', [ReportDeleteController::class, 'destroy']) // DELETE
            ->name('reports.destroy');

        Route::get('/select-location', [BantayController::class, 'location'])
            ->name('reports.location');

        Route::get('/report-submitted/{report}', [BantayController::class, 'submitted'])
            ->name('reports.submitted');

    });


    // ======================================
    // ADMIN ONLY
    // ======================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [BantayController::class, 'adminDashboard'])
                ->name('dashboard');

            // MAP
            Route::get('/map', [BantayController::class, 'mapDashboard'])
                ->name('map');

            // COASTAL ALERTS
            Route::get('/alerts', [BantayController::class, 'alerts'])
                ->name('alerts');

            Route::get('/alerts/create', [BantayController::class, 'createAlert'])
                ->name('alerts.create');

            Route::post('/alerts', [BantayController::class, 'storeAlert'])
                ->name('alerts.store');

            // RECENT REPORTS PAGE (sidebar: "Reports")
            Route::get('/recent-reports', [RecentReportController::class, 'index'])
                ->name('recent');

            // REPORT MANAGEMENT (READ / UPDATE / DELETE)
            Route::get('/reports', [BantayController::class, 'adminReports'])
                ->name('reports.index');

            Route::get('/reports/{report}', [BantayController::class, 'adminReport'])
                ->name('reports.show');

            Route::patch('/reports/{report}/status', [BantayController::class, 'updateStatus'])
                ->name('reports.status');

            Route::delete('/reports/{report}', [ReportDeleteController::class, 'adminDestroy'])
                ->name('reports.destroy');

            // USER MANAGEMENT (FULL CRUD)
            Route::get('/users', [BantayController::class, 'users'])
                ->name('users');

            Route::post('/users', [BantayController::class, 'storeUser'])
                ->name('users.store');

            Route::patch('/users/{user}', [BantayController::class, 'updateUser'])
                ->name('users.update');

            Route::patch('/users/{user}/toggle', [BantayController::class, 'toggleUser'])
                ->name('users.toggle');

            Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
                ->name('users.destroy');

            // ANALYTICS
            Route::get('/analytics', [BantayController::class, 'analytics'])
                ->name('analytics');

            // SETTINGS
            Route::get('/settings', [BantayController::class, 'settings'])
                ->name('settings');

            Route::patch('/settings', [BantayController::class, 'updateSettings'])
                ->name('settings.update');

            Route::patch('/settings/password', [BantayController::class, 'updatePassword'])
                ->name('settings.password');

        });

});