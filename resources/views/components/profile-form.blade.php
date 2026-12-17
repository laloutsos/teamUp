@props(['user', 'action', 'showEmailLink' => false])

@once
    <!-- Mapbox GL JS & Geocoder CSS/JS -->
    <script src="https://api.mapbox.com/mapbox-gl-js/v3.0.1/mapbox-gl.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v3.0.1/mapbox-gl.css" rel="stylesheet" />

    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.min.js"></script>
    <link rel="stylesheet"
        href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v5.0.0/mapbox-gl-geocoder.css"
        type="text/css">

    <style>
        /* Custom styling to align Mapbox Geocoder input with Tailwind inputs */
        .mapboxgl-ctrl-geocoder {
            width: 100% !important;
            max-width: none !important;
            box-shadow: none !important;
            border: 1px solid var(--teamup-line-strong) !important;
            border-radius: 0.75rem !important;
            font-family: inherit !important;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .mapboxgl-ctrl-geocoder--input {
            padding-left: 36px !important;
            font-size: 0.875rem !important;
            height: 42px !important;
        }

        .mapboxgl-ctrl-geocoder--icon-search {
            left: 10px !important;
            top: 11px !important;
        }
    </style>
@endonce

<!-- Profile Info Form -->
<div
    class="bg-surface border border-line p-6 sm:p-8 rounded-3xl shadow-sm space-y-6 transition-colors">
    <div>
        <h3
            class="text-xl font-extrabold text-ink tracking-tight flex items-center gap-2">
            <i class="fa-solid fa-user-pen text-accent"></i>
            <span>{{ __('Profile Info') }}</span>
        </h3>

        <p class="text-ink-muted text-xs mt-1">
            {{ __('Update your account details, location, and profile picture.') }}
        </p>
    </div>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data"
        class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Avatar Preview & Upload -->
        <div class="flex items-center gap-4 py-2 border-b border-line pb-4">
            @if ($user->avatar)
                <div class="relative">
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ __('Profile Avatar') }}"
                        class="w-16 h-16 rounded-2xl object-cover border-2 border-accent-line shadow-sm">
                </div>
            @endif

            <div class="flex-1">
                <x-inputs.file id="avatar" name="avatar" :label="__('Upload Avatar')" />
            </div>
        </div>

        <!-- Name Field -->
        <x-inputs.text id="name" name="name" :label="__('Name')" value="{{ $user->name }}" />

        @if ($showEmailLink)
            <div class="space-y-1">
                <p class="text-xs font-semibold text-ink-secondary">{{ __('Email address') }}</p>
                <p class="break-all text-sm text-ink">{{ $user->email }}</p>
                <a href="{{ route('settings.index') }}#email" class="text-xs font-semibold text-accent hover:underline">{{ __('Change email in Settings') }}</a>
                @error('email')
                    <p class="text-xs text-danger">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div class="space-y-1" data-profile-location>
            <label id="profile-city-label" for="city" class="block text-xs font-medium text-ink-secondary">{{ __('Location / City') }}</label>
            <div data-location-geocoder></div>
            <input id="city" name="city" maxlength="255" value="{{ old('city', $user->location) }}"
                class="w-full rounded-xl border border-line-strong bg-surface-muted px-3.5 py-2.5 text-sm text-ink focus:border-accent">
            @error('city')
                <p class="text-xs text-danger">{{ $message }}</p>
            @enderror
            <input type="hidden" name="latitude" value="{{ old('latitude', $user->latitude) }}">
            <input type="hidden" name="longitude" value="{{ old('longitude', $user->longitude) }}">
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                class="w-full py-3 px-5 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-2xl shadow-md shadow-primary/20 active:scale-95 transition-all flex items-center justify-center gap-2 cursor-pointer">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ __('Save Changes') }}</span>
            </button>
        </div>
    </form>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const token = @js(config('services.mapbox.token'));
            if (!token || !window.MapboxGeocoder || !window.mapboxgl) return;

            document.querySelectorAll('[data-profile-location]').forEach((field) => {
                const city = field.querySelector('[name="city"]');
                const latitude = field.querySelector('[name="latitude"]');
                const longitude = field.querySelector('[name="longitude"]');
                const clearCoordinates = () => {
                    latitude.value = '';
                    longitude.value = '';
                };

                const geocoder = new MapboxGeocoder({
                    accessToken: token,
                    types: 'place,locality,neighborhood',
                    placeholder: @js(__('Search location (e.g. Evosmos, Thessaloniki)')),
                    mapboxgl: window.mapboxgl,
                });

                const container = field.querySelector('[data-location-geocoder]');
                geocoder.addTo(container);
                const input = container.querySelector('input');
                input.setAttribute('aria-labelledby', 'profile-city-label');
                input.id = 'profile-geocoder-input';
                field.querySelector('label').htmlFor = input.id;
                city.type = 'hidden';

                input.value = city.value;

                input.addEventListener('input', () => {
                    city.value = input.value;
                    clearCoordinates();
                });
                geocoder.on('result', ({ result }) => {
                    city.value = result.text;
                    [longitude.value, latitude.value] = result.center;
                });
                geocoder.on('clear', () => {
                    city.value = '';
                    clearCoordinates();
                });
            });
        });
    </script>
    <script>
        document.addEventListener('input', ({ target }) => {
            if (!target.matches('[data-profile-location] input[name="city"]')) return;
            const field = target.closest('[data-profile-location]');
            field.querySelector('[name="latitude"]').value = '';
            field.querySelector('[name="longitude"]').value = '';
        });
    </script>
@endonce
