<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request to protect Admin Panel routes.
     * Denies access to guests, customers, and users without administrative roles.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ensure user is logged in
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('admin.login')->with('error', 'Please log in to access the Admin Panel.');
        }

        $user = Auth::user();

        // 2. Check if user possesses administrative roles or direct admin permissions
        $hasAdminRole = false;

        // A. Check Spatie roles
        try {
            if (method_exists($user, 'hasAnyRole')) {
                $hasAdminRole = $user->hasAnyRole(['Admin', 'Manager', 'Staff', 'admin', 'Super Admin']);
            }
        } catch (\Throwable $e) {
            $hasAdminRole = false;
        }

        // B. Check direct role string attribute or dashboard.view permission
        if (!$hasAdminRole) {
            $roleAttr = strtolower(trim($user->role ?? ''));
            if (in_array($roleAttr, ['admin', 'manager', 'staff', 'superadmin', 'super_admin'])) {
                $hasAdminRole = true;
            }
        }

        // C. Check Spatie permission if role was not explicitly matched
        if (!$hasAdminRole) {
            try {
                if (method_exists($user, 'can') && $user->can('dashboard.view')) {
                    $hasAdminRole = true;
                }
            } catch (\Throwable $e) {
                // Ignore
            }
        }

        // 3. Deny access if user does NOT have any admin role
        if (!$hasAdminRole) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden: You do not have permission to access the Admin Panel.'], 403);
            }

            // Redirect customer back to their customer dashboard with warning
            return redirect()->route('customer.dashboard')
                ->with('error', 'Access Denied: You do not have administrative privileges to access the Admin Panel.');
        }

        return $next($request);
    }
}
