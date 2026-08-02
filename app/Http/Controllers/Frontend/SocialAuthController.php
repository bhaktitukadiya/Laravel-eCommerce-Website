<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;

class SocialAuthController extends Controller
{
    protected array $allowedProviders = ['google', 'github'];

    /**
     * Redirect customer to the OAuth provider (Google/GitHub).
     */
    public function redirectToProvider(string $provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            return redirect()->route('login')->with('error', 'Unsupported social login provider.');
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from OAuth provider.
     */
    public function handleProviderCallback(string $provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            return redirect()->route('login')->with('error', 'Unsupported social login provider.');
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Social login failed. Please try again.');
        }

        // 1. Check if user exists by provider_id or provider_name
        $user = User::where('provider_name', $provider)
                    ->where('provider_id', $socialUser->getId())
                    ->first();

        // 2. If not found by provider_id, check by email
        if (!$user && $socialUser->getEmail()) {
            $user = User::where('email', $socialUser->getEmail())->first();
        }

        // 3. If user doesn't exist, create new Customer account
        if (!$user) {
            $customerRole = Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);

            $user = User::create([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'Social Customer',
                'email' => $socialUser->getEmail() ?: strtolower($provider . '_' . $socialUser->getId() . '@example.com'),
                'password' => Hash::make(Str::random(24)),
                'provider_name' => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
                'status' => true,
                'email_verified_at' => now(),
            ]);

            $user->assignRole($customerRole);
        } else {
            // Update existing user provider details if missing
            $user->update([
                'provider_name' => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar() ?: $user->avatar,
            ]);
        }

        // Login user and redirect to intended page
        Auth::login($user, true);

        return redirect()->intended(route('home'))->with('success', 'Logged in successfully via ' . ucfirst($provider) . '!');
    }
}
