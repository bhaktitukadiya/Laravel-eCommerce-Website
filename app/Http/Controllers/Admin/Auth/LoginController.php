<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Display the dedicated Admin login view.
     */
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasAdminAccess()) {
                return redirect()->route('dashboard');
            }

            $previous = url()->previous();
            $target = ($previous && !str_contains($previous, '/admin') && $previous !== url()->current())
                ? redirect()->to($previous)
                : redirect()->route('home');

            return $target
                ->with('warning', 'You are not authorise to access')
                ->with('error', 'You are not authorise to access');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle an incoming admin authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (!$user->hasAdminAccess()) {
                $previous = url()->previous();
                $target = ($previous && !str_contains($previous, '/admin') && $previous !== url()->current())
                    ? redirect()->to($previous)
                    : redirect()->route('home');

                return $target
                    ->with('warning', 'You are not authorise to access')
                    ->with('error', 'You are not authorise to access');
            }
        }

        $request->authenticate();

        $user = Auth::user();

        // Ensure user is an Admin/Staff member
        if (!$user->hasAdminAccess()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $previous = url()->previous();
            $target = ($previous && !str_contains($previous, '/admin') && $previous !== url()->current())
                ? redirect()->to($previous)
                : redirect()->route('home');

            return $target
                ->with('warning', 'You are not authorise to access')
                ->with('error', 'You are not authorise to access');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated admin session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have been logged out successfully.');
    }
}
