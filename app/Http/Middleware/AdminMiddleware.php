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

        // 2. Check if user possesses administrative privileges
        if (!$user->hasAdminAccess()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden: You are not authorise to access.'], 403);
            }

            // Redirect customer back (or client home if no previous page) with warning
            $previous = url()->previous();
            $target = ($previous && !str_contains($previous, '/admin') && $previous !== url()->current())
                ? redirect()->to($previous)
                : redirect()->route('home');

            return $target
                ->with('warning', 'You are not authorise to access')
                ->with('error', 'You are not authorise to access');
        }

        return $next($request);
    }
}
