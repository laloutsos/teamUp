<x-layout :title="__('Settings · TeamUp')">
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <header>
            <h1 class="text-2xl font-extrabold tracking-tight text-ink">{{ __('Settings') }}</h1>
        </header>

        <div class="grid items-start gap-6 lg:grid-cols-3">
            <x-profile-form :user="$user" :action="route('settings.profile')" />

            <div class="min-w-0 space-y-6 lg:col-span-2">
                <section class="rounded-3xl border border-line bg-surface p-6 shadow-sm" aria-labelledby="language-heading">
                    <h2 id="language-heading" class="text-base font-bold text-ink">{{ __('Language') }}</h2>
                    <form method="POST" action="{{ route('settings.language') }}" class="mt-4 flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PUT')
                        <x-inputs.select id="locale" name="locale" :label="__('App language')" :value="app()->getLocale()"
                            :options="['en' => __('English (EN)'), 'el' => __('Greek (EL)')]" />
                        <button class="rounded-xl bg-primary px-4 py-2 text-sm font-semibold text-on-primary hover:bg-primary-hover">{{ __('Save language') }}</button>
                    </form>
                </section>
                @if ($user->google_id)
                    <section class="rounded-3xl border border-line bg-surface p-6 shadow-sm" aria-labelledby="account-proof">
                        <h2 id="account-proof" class="text-base font-bold text-ink">{{ __('Confirm your Google-linked account') }}</h2>
                        @if ($recentEmailProof)
                            <p class="mt-2 text-sm text-accent" role="status">{{ __('Your email is confirmed. You can make sensitive changes for 15 minutes after confirmation.') }}</p>
                        @else
                            <p class="mt-2 text-sm text-ink-muted">{{ __('If you sign in with Google and don’t have a TeamUp password, use a link sent to your current email to confirm sensitive changes.') }}</p>
                            <form method="POST" action="{{ route('settings.email.proof') }}" class="mt-3">
                                @csrf
                                <button class="rounded-xl bg-accent-soft px-4 py-2 text-sm font-semibold text-accent hover:bg-accent-tint">{{ __('Send account confirmation link') }}</button>
                            </form>
                            @error('email', 'emailProof')
                                <p class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        @endif
                    </section>
                @endif

                <section id="email" class="scroll-mt-24 rounded-3xl border border-line bg-surface p-6 shadow-sm" aria-labelledby="email-heading">
                    <h2 id="email-heading" class="text-base font-bold text-ink">{{ __('Email address') }}</h2>
                    <p class="mt-2 break-all text-sm text-ink-muted">{{ __('Current email') }} <strong class="text-ink">{{ $user->email }}</strong></p>
                    @if ($pendingEmail)
                        <p class="mt-2 break-all text-sm text-accent">{{ __('Awaiting confirmation at') }} {{ $pendingEmail }}.</p>
                    @endif
                    <p class="mt-2 text-sm text-ink-muted">{{ __('Your current address stays active until you confirm the new address.') }}</p>
                    <form method="POST" action="{{ route('settings.email.change') }}" class="mt-4 space-y-4">
                        @csrf
                        <x-inputs.text id="settings-email" name="email" type="email" :label="__('New email address')"
                            autocomplete="email" maxlength="100" required error-bag="emailChange" />
                        @unless ($recentEmailProof)
                            <x-inputs.text id="email-current-password" name="current_password" type="password"
                                :label="__('Current password')" autocomplete="current-password" required error-bag="emailChange" />
                        @endunless
                        <button class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-hover">{{ __('Send confirmation link') }}</button>
                    </form>
                </section>

                <section class="rounded-3xl border border-line bg-surface p-6 shadow-sm" aria-labelledby="password-heading">
                    <h2 id="password-heading" class="text-base font-bold text-ink">{{ __('Password') }}</h2>
                    <p class="mt-2 text-sm text-ink-muted">{{ __('Use at least eight characters. Changing your password signs out your other sessions on this installation.') }}</p>
                    <form method="POST" action="{{ route('settings.password') }}" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')
                        @unless ($recentEmailProof)
                            <x-inputs.text id="password-current" name="current_password" type="password"
                                :label="__('Current password')" autocomplete="current-password" required error-bag="passwordChange" />
                        @endunless
                        <x-inputs.text id="password-new" name="password" type="password" :label="__('New password')"
                            autocomplete="new-password" minlength="8" maxlength="72" required error-bag="passwordChange" />
                        <x-inputs.text id="password-confirmation" name="password_confirmation" type="password"
                            :label="__('Confirm new password')" autocomplete="new-password" required error-bag="passwordChange" />
                        <button class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-hover">{{ __('Update password') }}</button>
                    </form>
                </section>

                <section class="rounded-3xl border border-line bg-surface p-6 shadow-sm" aria-labelledby="appearance-heading"
                    x-data="{ theme: window.teamUpThemePreference() }" @teamup:theme.window="theme = $event.detail">
                    <h2 id="appearance-heading" class="text-base font-bold text-ink">{{ __('Appearance') }}</h2>
                    <p class="mt-2 text-sm text-ink-muted">{{ __('Choose a theme for this browser.') }}</p>
                    <div class="mt-4 inline-flex flex-wrap gap-1 rounded-xl bg-surface-muted p-1" role="group" aria-label="{{ __('Theme preference') }}">
                        @foreach (['system' => __('System'), 'light' => __('Light'), 'dark' => __('Dark')] as $value => $label)
                            <button type="button" @click="window.setTeamUpTheme('{{ $value }}')"
                                :aria-pressed="theme === '{{ $value }}'"
                                :class="theme === '{{ $value }}' ? 'bg-accent-tint text-accent' : 'text-ink-muted hover:text-ink'"
                                class="rounded-lg px-4 py-2 text-sm font-semibold transition-colors">{{ $label }}</button>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-3xl border border-danger-line bg-surface p-6 shadow-sm" aria-labelledby="delete-heading">
                    <h2 id="delete-heading" class="text-base font-bold text-danger">{{ __('Delete account') }}</h2>
                    <p class="mt-2 text-sm text-ink-muted">{{ __('This permanently deletes your account, messages, game listings and teams you own.') }}</p>
                    <details class="mt-4" @if ($errors->deleteAccount->any()) open @endif>
                        <summary class="w-fit cursor-pointer rounded-xl bg-danger-soft px-4 py-2.5 text-sm font-semibold text-danger hover:bg-danger-tint">
                            {{ __('Review account deletion') }}
                        </summary>
                        <form method="POST" action="{{ route('settings.destroy') }}" class="mt-4 space-y-4">
                            @csrf
                            @method('DELETE')
                            @unless ($recentEmailProof)
                                <x-inputs.text id="delete-password" name="current_password" type="password"
                                    :label="__('Current password')" autocomplete="current-password" required error-bag="deleteAccount" />
                            @endunless
                            <x-inputs.text id="delete-confirmation" name="confirmation" :label="__('Type DELETE to confirm')"
                                autocomplete="off" maxlength="6" required error-bag="deleteAccount" />
                            <button class="rounded-xl border border-danger-line bg-danger-soft px-4 py-2.5 text-sm font-bold text-danger hover:bg-danger-tint">{{ __('Permanently delete my account') }}</button>
                        </form>
                    </details>
                </section>
            </div>
        </div>
    </div>
</x-layout>
