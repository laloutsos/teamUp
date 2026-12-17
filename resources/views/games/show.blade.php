<x-layout>

    <div class="max-w-6xl mx-auto px-4 py-6 grid grid-cols-1 md:grid-cols-4 gap-6">

        <!-- Main Content -->
        <section class="order-1 md:col-span-3 space-y-6">

            <!-- Flash Session Notifications -->
            @if (session('error'))
                <div
                    class="p-4 bg-danger-soft border border-danger-line rounded-xl text-danger text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div
                    class="p-4 bg-accent-soft border border-accent-line rounded-xl text-accent text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Game Details Post Card -->
            <div
                class="bg-surface border border-line rounded-xl shadow-sm overflow-hidden text-sm transition-colors">

                <!-- Navigation & Actions Bar -->
                <div
                    class="flex justify-between items-center p-3 border-b border-line bg-surface-muted/50">

                    <a class="inline-flex items-center gap-2 font-medium text-ink-secondary hover:text-accent-hover transition-colors"
                        href="{{ route('games.index') }}">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                        <span>{{ __('Back To Available Games') }}</span>
                    </a>

                    <!-- Action Buttons -->
                    @can('update', $game)
                        <div class="flex items-center gap-2">

                            <a href="{{ route('games.edit', $game->id) }}"
                                class="px-3 py-1.5 bg-surface-muted hover:bg-surface-hover text-ink text-xs font-semibold rounded-lg transition-colors">
                                {{ __('Edit') }}
                            </a>

                            <!-- Delete Form -->
                            <form method="POST" action="{{ route('games.destroy', $game->id) }}" class="inline"
                                data-confirm="{{ __('Are you sure that you want to delete this game?') }}" onsubmit="return confirm(this.dataset.confirm)">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-3 py-1.5 bg-danger-soft hover:bg-danger-tint text-danger text-xs font-semibold rounded-lg border border-danger-line transition-colors cursor-pointer">
                                    {{ __('Delete') }}
                                </button>

                            </form>
                        </div>
                    @endcan
                </div>

                <!-- Post Body -->
                <div class="p-5 space-y-4">

                    <div class="flex items-start justify-between gap-4">

                        <h2 class="text-xl font-bold text-ink leading-tight">
                            {{ $game->displayTitle() }}
                        </h2>

                        <!-- Competitive Badge -->
                        @if ($game->competitive)
                            <span
                                class="text-xs font-semibold bg-accent-tint text-accent border border-accent-line rounded-full px-3 py-1 flex-shrink-0">
                                {{ __('Competitive') }}
                            </span>
                        @else
                            <span
                                class="text-xs font-semibold bg-accent-soft text-accent border border-accent-line rounded-full px-3 py-1 flex-shrink-0">
                                {{ __('Not Competitive') }}
                            </span>
                        @endif

                    </div>

                    <p class="text-ink leading-relaxed text-base">
                        {{ $game->description }}
                    </p>

                    <!-- Info Box -->
                    <div
                        class="bg-surface-muted border border-line rounded-xl p-4 space-y-2 text-xs text-ink-secondary">

                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-ink w-24">{{ __('Game Type:') }}</span>
                            <span class="text-ink font-medium">
                                {{ __($game->game_type) }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-ink w-24">{{ __('Bet Amount:') }}</span>
                            <span class="font-bold text-ink text-sm">
                                {{ number_format($game->bet) }}€
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-ink w-24">{{ __('Location:') }}</span>
                            <span class="text-ink">
                                {{ $game->city }}, {{ $game->exact_location }}
                            </span>
                        </div>

                        @if ($game->tags)
                            <div
                                class="flex items-start gap-2 pt-1 border-t border-line">
                                <span class="font-semibold text-ink w-24">{{ __('Tags:') }}</span>
                                <span class="text-accent font-medium">
                                    {{ ucwords(str_replace(',', ', ', $game->tags)) }}
                                </span>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            <!-- More Info & Arrange Section -->
            <div
                class="bg-surface border border-line rounded-xl shadow-sm p-5 space-y-4 transition-colors">

                <h3 class="text-base font-bold text-ink flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-accent"></i>
                    <span>{{ __('More Information') }}</span>
                </h3>

                <p class="text-ink-secondary text-sm leading-relaxed">
                    {{ $game->more_information ?? __('No additional information provided.') }}
                </p>

                <div class="space-y-3 border-t border-line pt-4">
                    <x-game-facts :game="$game" />
                    <x-game-participation :game="$game" />

                    @can('update', $game)
                        <a href="{{ route('games.create', ['repeat' => $game->id]) }}" class="block text-sm font-semibold text-accent hover:underline">{{ __('Organize it again') }}</a>
                        <x-applicants :game="$game" />
                    @else
                        @if ($game->bookingError() === null && $game->viewerRequests->isEmpty())
                            <details class="rounded-xl border border-line p-3" @if ($errors->any()) open @endif>
                                <summary class="cursor-pointer text-xs font-semibold text-accent">{{ __('Add an optional message') }}</summary>
                                <form method="POST" action="{{ route('applicant.store', $game) }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                                    @csrf
                                    <x-inputs.text-area id="message" name="message" :label="__('Message to the organizer')" rows="3" />
                                    <details class="text-xs">
                                        <summary class="cursor-pointer font-semibold text-ink-secondary">{{ __('Optional contact details') }}</summary>
                                        <div class="mt-3 space-y-3">
                                            <x-inputs.text id="full_name" name="full_name" :label="__('Full name')" :value="auth()->user()->name" />
                                            <x-inputs.text id="contact_phone" name="contact_phone" :label="__('Contact phone')" type="tel" />
                                            <x-inputs.text id="contact_email" name="contact_email" :label="__('Contact email')" type="email" :value="auth()->user()->email" />
                                            <x-inputs.text id="location" name="location" :label="__('Location / City')" />
                                            <x-inputs.file id="resume_path" name="resume_path" :label="__('Optional PDF attachment')" />
                                        </div>
                                    </details>
                                    <button class="rounded-xl bg-primary px-4 py-2 text-sm font-bold text-on-primary hover:bg-primary-hover">{{ __('I want to play') }}</button>
                                </form>
                            </details>
                        @endif
                        @if ($game->contact_email)
                            <a class="inline-flex items-center gap-2 text-xs font-semibold text-accent hover:underline" href="mailto:{{ $game->contact_email }}">
                                <i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ __('Send email') }}
                            </a>
                        @endif
                    @endcan
                </div>
            </div>

            <!-- Map Container -->
            <div
                class="bg-surface border border-line rounded-xl shadow-sm p-4 transition-colors">

                <div id="map"
                    class="w-full h-64 rounded-lg bg-surface-muted border border-line">
                </div>

            </div>

        </section>

        <!-- Sidebar -->
        <aside class="order-2 md:col-span-1 space-y-4">

            <!-- Bookmark Card -->
            <div
                class="bg-surface border border-line rounded-xl shadow-sm p-5 text-center space-y-4 transition-colors">

                <div class="space-y-2">
                    <div
                        class="w-14 h-14 rounded-full bg-accent-soft flex items-center justify-center mx-auto">
                        <i class="fa-solid fa-bookmark text-accent text-xl"></i>
                    </div>

                    <h4 class="text-base font-bold text-ink">
                        {{ __('Save This Game') }}
                    </h4>

                    <p class="text-xs text-ink-muted">
                        {{ __('Bookmark this listing to find it easily later.') }}
                    </p>
                </div>

                <!-- Bookmark Button -->
                @if (auth()->user()?->bookmarkedGames->contains($game->id))
                    <form method="POST" action="{{ route('bookmarks.destroy', $game->id) }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-danger bg-danger-soft hover:bg-danger-tint border border-danger-line transition-colors cursor-pointer">

                            <i class="fa-solid fa-bookmark"></i>
                            <span>{{ __('Remove Bookmark') }}</span>
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('bookmarks.store', $game->id) }}">
                        @csrf

                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-accent bg-accent-soft hover:bg-accent-tint border border-accent-line transition-colors cursor-pointer">

                            <i class="fa-regular fa-bookmark"></i>
                            <span>{{ __('Bookmark Game') }}</span>
                        </button>
                    </form>
                @endif

            </div>
        </aside>

    </div>

</x-layout>

<!-- Mapbox -->
<link href="https://api.mapbox.com/mapbox-gl-js/v2.7.0/mapbox-gl.css" rel="stylesheet" />

<script src="https://api.mapbox.com/mapbox-gl-js/v2.7.0/mapbox-gl.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Mapbox access token
        mapboxgl.accessToken = "{{ env('MAPBOX_API_KEY') }}";

        // Dynamic Map Theme
        const isDarkMode = document.documentElement.classList.contains('dark');

        const mapStyle = isDarkMode ?
            'mapbox://styles/mapbox/dark-v10' :
            'mapbox://styles/mapbox/streets-v11';

        // Initialize Map
        const map = new mapboxgl.Map({
            container: 'map',
            style: mapStyle,
            center: [-74.5, 40],
            zoom: 9
        });

        // Get address
        const city = @js($game->city);
        const location = @js($game->exact_location);
        const address = city + ', ' + location;

        // Geocode address
        fetch(`/geocode?address=${encodeURIComponent(address)}`)
            .then((response) => response.json())
            .then((data) => {

                if (data.features && data.features.length > 0) {

                    const [longitude, latitude] = data.features[0].center;

                    map.setCenter([longitude, latitude]);
                    map.setZoom(14);

                    const markerColor = getComputedStyle(document.documentElement)
                        .getPropertyValue('--teamup-primary').trim();
                    new mapboxgl.Marker({ color: markerColor })
                        .setLngLat([longitude, latitude])
                        .addTo(map);

                } else {
                    console.error('No results found for the address.');
                }

            })
            .catch((error) => {
                console.error('Error geocoding address:', error);
            });

    });
</script>
