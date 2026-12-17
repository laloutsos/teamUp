<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Exception\GuzzleException;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    // @desc Show Login Form
    // @route GET /login
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|string|email|max:100',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            // Regenerate the session to prevent fixation attacks
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', __('You are now logged in!'));
        }

        // If Auth fails redirect back with an error
        return back()->withErrors([
            'email' => __(__('The provided credentials do not match our records'))
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // --- Google Authentication Methods ---

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (GuzzleException|InvalidStateException) {
            return to_route('login')->withErrors(['email' => __('Google sign-in could not be completed. Please try again.')]);
        }

        $user = User::where('google_id', $googleUser->id)->first();

        if (!$user) {
            if (!$googleUser->email || !filter_var($googleUser->getRaw()['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                return to_route('login')->withErrors(['email' => __('Google must verify your email before you can sign in.')]);
            }

            $user = User::firstOrNew(['email' => $googleUser->email]);
            if ($user->google_id && $user->google_id !== $googleUser->id) {
                return to_route('login')->withErrors(['email' => __('This address is already associated with another account.')]);
            }

            if (!$user->exists) {
                $user->name = $googleUser->name ?: Str::before($googleUser->email, '@');
                $user->password = Str::password(48);
            }

            $user->forceFill(['google_id' => $googleUser->id, 'email_verified_at' => now()])->save();
        }

        Auth::login($user);

        return redirect('/');
    }
}
