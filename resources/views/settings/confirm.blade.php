<x-layout :title="__('Confirm email · TeamUp')">
    <section class="mx-auto my-8 max-w-lg space-y-4 rounded-3xl border border-line bg-surface p-6 shadow-sm sm:p-8">
        <h1 class="text-xl font-extrabold text-ink">{{ $purpose === 'change' ? __('Confirm your new email') : __('Confirm your account') }}</h1>
        <p class="break-all text-sm text-ink-muted">
            {{ $purpose === 'change' ? __('Use this address for your TeamUp account') : __('Confirm that you control') }}
            <strong class="text-ink">{{ $address }}</strong>.
        </p>
        <form method="POST" action="{{ $action }}" class="flex flex-wrap items-center gap-4">
            @csrf
            <button type="submit" class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-hover">{{ __('Confirm email') }}</button>
            <a href="{{ route('settings.index') }}" class="text-sm font-semibold text-accent hover:underline">{{ __('Cancel') }}</a>
        </form>
    </section>
</x-layout>
