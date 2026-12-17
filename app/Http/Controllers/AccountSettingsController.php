<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Models\User;
use App\Notifications\AccountConfirmation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AccountSettingsController extends Controller
{
    private const LINK_MINUTES = 15;

    public function updateLocale(Request $request): RedirectResponse
    {
        $data = $request->validate(['locale' => ['required', Rule::in(SetLocale::SUPPORTED)]]);
        $request->user()->forceFill(['locale' => $data['locale']])->save();
        app()->setLocale($data['locale']);

        return to_route('settings.index')->withCookie(cookie('teamup_locale', $data['locale'], 525600))
            ->with('success', __('Language updated.'));
    }

    public function index(Request $request): View
    {
        return view('settings.index', [
            'user' => $request->user(),
            'recentEmailProof' => $this->hasEmailProof($request, $request->user()),
            'pendingEmail' => $request->session()->get('settings.change.expires_at', 0) >= now()->timestamp
                ? $request->session()->get('settings.change.address')
                : null,
        ]);
    }

    public function requestEmailChange(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validateWithBag('emailChange', [
            'email' => ['required', 'email', 'max:100', Rule::unique('users')->ignore($user)],
            'current_password' => ['nullable', 'string'],
        ]);
        $this->confirmCredentials($request, $user, 'emailChange');

        if (strcasecmp($validated['email'], $user->email) === 0) {
            return back()->withErrors(['email' => __('Enter a different email address.')], 'emailChange');
        }

        return $this->sendLink($request, 'change', $validated['email']);
    }

    public function requestEmailProof(Request $request): RedirectResponse
    {
        abort_unless($request->user()->google_id, 403);

        return $this->sendLink($request, 'verify', $request->user()->email);
    }

    public function reviewConfirmation(Request $request, string $purpose, string $token): View
    {
        $pending = $this->pendingConfirmation($request, $purpose, $token);

        return view('settings.confirm', [
            'address' => $pending['address'],
            'purpose' => $purpose,
            'action' => $request->fullUrl(),
        ]);
    }

    public function confirmEmail(Request $request, string $purpose, string $token): RedirectResponse
    {
        $pending = $this->pendingConfirmation($request, $purpose, $token);
        $user = $request->user();

        if ($purpose === 'verify') {
            $request->session()->forget('settings.verify');
            $request->session()->put('settings.email_proof', [
                'fingerprint' => $this->fingerprint($user),
                'expires_at' => now()->addMinutes(self::LINK_MINUTES)->timestamp,
            ]);

            return to_route('settings.index')->with('success', __('Email confirmed. You can make account changes for the next 15 minutes.'));
        }

        try {
            $valid = DB::transaction(function () use ($user, $pending) {
                $current = User::lockForUpdate()->findOrFail($user->id);

                if ($this->fingerprint($current) !== $pending['fingerprint']) {
                    return false;
                }

                $current->forceFill(['email' => $pending['address'], 'email_verified_at' => now()])->save();
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            $request->session()->forget('settings.change');

            return to_route('settings.index')->withErrors(['email' => __('That address is no longer available.')], 'emailChange');
        }

        $request->session()->forget(['settings.change', 'settings.verify', 'settings.email_proof']);

        if (! $valid) {
            return to_route('settings.index')->withErrors(['email' => __('Your account changed. Please request a new link.')], 'emailChange');
        }

        return to_route('settings.index')->with('success', __('Your email address has been updated and confirmed.'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('passwordChange', [
            'current_password' => ['nullable', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        if (strlen($validated['password']) > 72) {
            throw ValidationException::withMessages(['password' => __('Use a password of no more than 72 bytes.')])
                ->errorBag('passwordChange');
        }

        DB::transaction(function () use ($request, $validated) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $this->confirmCredentials($request, $user, 'passwordChange');
            $user->forceFill(['password' => Hash::make($validated['password']), 'remember_token' => Str::random(60)])->save();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        });

        $request->session()->forget('settings');
        $request->session()->regenerate();
        $this->removeSessions($request->user(), $request->session()->getId());

        return to_route('settings.index')->with('success', __('Your password has been updated.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('deleteAccount', [
            'confirmation' => ['required', Rule::in(['DELETE'])],
            'current_password' => ['nullable', 'string'],
        ]);

        $avatar = DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $this->confirmCredentials($request, $user, 'deleteAccount');
            $user->notifications()->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            $user->delete();

            return $user->avatar;
        });

        $this->removeSessions($request->user());
        Auth::guard('web')->logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        return to_route('login')->with('success', __('Your TeamUp account was deleted.'));
    }

    private function sendLink(Request $request, string $purpose, string $address): RedirectResponse
    {
        $token = Str::random(64);
        $url = URL::temporarySignedRoute('settings.email.confirm', now()->addMinutes(self::LINK_MINUTES), [
            'purpose' => $purpose, 'token' => $token,
        ]);

        try {
            Notification::route('mail', $address)->notify(new AccountConfirmation($url, $purpose === 'change'));
        } catch (Throwable $error) {
            report($error);

            return back()->withErrors(['email' => __('The confirmation email could not be sent. Please try again.')],
                $purpose === 'change' ? 'emailChange' : 'emailProof');
        }

        $request->session()->put('settings.'.$purpose, [
            'fingerprint' => $this->fingerprint($request->user()),
            'token' => hash('sha256', $token),
            'address' => $address,
            'expires_at' => now()->addMinutes(self::LINK_MINUTES)->timestamp,
        ]);

        $status = app()->isLocal() && config('mail.default') === 'log'
            ? __('The local mailer wrote the confirmation link to the application log.')
            : __('Confirmation link sent to :address.', ['address' => $address]);

        return to_route('settings.index')->with('success', $status);
    }

    private function pendingConfirmation(Request $request, string $purpose, string $token): array
    {
        $pending = $request->session()->get('settings.'.$purpose, []);

        abort_unless(
            ($pending['expires_at'] ?? 0) >= now()->timestamp
                && ($pending['fingerprint'] ?? null) === $this->fingerprint($request->user())
                && hash_equals($pending['token'] ?? '', hash('sha256', $token)),
            403,
            __('This link expired or belongs to a different browser. Request a new link in Settings.'),
        );

        return $pending;
    }

    private function confirmCredentials(Request $request, User $user, string $bag): void
    {
        $password = $request->input('current_password');

        if (($password && Hash::check($password, $user->password))
            || (! $password && $this->hasEmailProof($request, $user))) {
            return;
        }

        throw ValidationException::withMessages([
            'current_password' => $user->google_id
                ? __('Enter your current password or confirm your account by email.')
                : __('Enter your correct current password.'),
        ])->errorBag($bag);
    }

    private function hasEmailProof(Request $request, User $user): bool
    {
        return $user->google_id
            && $request->session()->get('settings.email_proof.expires_at', 0) >= now()->timestamp
            && $request->session()->get('settings.email_proof.fingerprint') === $this->fingerprint($user);
    }

    private function fingerprint(User $user): string
    {
        return hash('sha256', $user->id.'|'.$user->email.'|'.$user->password);
    }

    private function removeSessions(User $user, ?string $keep = null): void
    {
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $user->id)
                ->when($keep, fn ($query) => $query->where('id', '!=', $keep))
                ->delete();
        }
    }
}
