<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Not logged in -> correct login page
        if (!Auth::check()) {
            return $request->is('admin', 'admin/*')
                ? redirect()->route('admin.login')
                : redirect()->route('login');
        }

        $user = Auth::user();

        // Wrong role -> send the user to their own dashboard
        if (!in_array($user->role, $roles, true)) {
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($request->is('admin', 'admin/*')) {
                abort(403, 'Admins only.');
            }

            return redirect()->route('dashboard');
        }

        $response = $next($request);

        // Stop the Back button from showing cached pages after logout
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');

        return $response;
    }
}