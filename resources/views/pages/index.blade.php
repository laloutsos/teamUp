<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

        @auth

            <!-- Games Grid Section -->
            <div class="space-y-4">

                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-ink tracking-tight flex items-center gap-2">
                        <i class="fa-solid fa-fire text-accent"></i>
                        <span>{{ $title ?? __('Upcoming Games') }}</span>
                    </h3>

                    <a href="{{ route('games.index') }}"
                        class="text-xs font-semibold text-accent hover:text-accent-hover flex items-center gap-1 transition-colors">
                        <span>{{ __('View All') }}</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>

                <!-- Games Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">

                    @forelse($games as $game)
                        <x-game-card :game="$game" />

                    @empty

                        <div
                            class="col-span-full bg-surface border border-line rounded-2xl p-8 text-center space-y-3 shadow-sm transition-colors">

                            <div
                                class="w-12 h-12 bg-surface-muted text-ink-muted rounded-full flex items-center justify-center mx-auto text-xl">
                                <i class="fa-solid fa-ghost"></i>
                            </div>

                            <p class="text-ink-muted font-medium text-sm">
                                {{ __('No games available near your location right now.') }}
                            </p>

                            <a href="{{ route('games.create') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-xl shadow-sm transition-colors">
                                <i class="fa-solid fa-plus"></i>
                                <span>{{ __('Create First Game') }}</span>
                            </a>

                        </div>
                    @endforelse

                </div>
            </div>

            <!-- Show All Games -->
            @if (isset($games) && $games->isNotEmpty())
                <div class="text-center pt-2">
                    <a href="{{ route('games.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-surface border border-line hover:border-line-strong text-ink-secondary hover:text-ink text-sm font-semibold rounded-2xl shadow-sm hover:shadow active:scale-95 transition-all">

                        <span>{{ __('Show all Games') }}</span>
                        <i class="fa-solid fa-circle-arrow-right text-accent text-base"></i>

                    </a>
                </div>
            @endif


            <!-- Available Teams Near You -->
            <div class="space-y-4">

                <!-- Section Header -->
                <div class="flex items-center justify-between">

                    <h3 class="text-xl font-bold text-ink tracking-tight flex items-center gap-2">
                        <i class="fa-solid fa-people-group text-accent"></i>
                        <span>{{ __('Available Teams Near You') }}</span>
                    </h3>

                    <a href="{{ route('teams.index', ['city' => auth()->user()->location]) }}"
                        class="text-xs font-semibold text-accent hover:text-accent-hover flex items-center gap-1 transition-colors">

                        <span>{{ __('View All') }}</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>

                    </a>

                </div>

                <!-- Teams Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">

                    @forelse($teams as $team)
                        <a href="{{ route('teams.show', $team) }}"
                            class="group block bg-surface border border-line hover:border-accent-line rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">

                            <div class="flex flex-col h-full gap-4">

                                <!-- Sport & Availability -->
                                <div class="flex items-center justify-between gap-2">

                                    <span
                                        class="px-2.5 py-1 bg-accent-soft text-accent border border-accent-line rounded-lg text-xs font-bold uppercase tracking-wider">

                                        {{ $team->sport }}

                                    </span>

                                    <span
                                        class="text-xs font-semibold text-accent flex items-center gap-1">

                                        <i class="fa-solid fa-circle-check"></i>
                                        {{ __('Available') }}

                                    </span>

                                </div>

                                <!-- Team Information -->
                                <div class="space-y-2 flex-grow">

                                    <h4
                                        class="text-lg font-bold text-ink group-hover:text-accent-hover transition-colors">

                                        {{ $team->name }}

                                    </h4>

                                    <p class="text-sm text-ink-muted line-clamp-2">

                                        {{ $team->description ?: __('No description available.') }}

                                    </p>

                                </div>

                                <!-- Team Details -->
                                <div class="space-y-2 pt-3 border-t border-line">

                                    <div class="flex items-center justify-between text-xs text-ink-muted">

                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-location-dot text-accent"></i>
                                            {{ $team->city }}
                                        </span>

                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-users text-accent"></i>

                                            {{ $team->members_count }}

                                            @if ($team->max_members)
                                                / {{ $team->max_members }}
                                            @else
                                                {{ __('members') }}
                                            @endif

                                        </span>

                                    </div>

                                    <div class="flex items-center justify-between pt-2">

                                        <span class="text-xs text-ink-muted">
                                            {{ __('Created') }} {{ $team->created_at->format('d M Y') }}
                                        </span>

                                        <span
                                            class="text-xs font-semibold text-accent flex items-center gap-1 group-hover:gap-2 transition-all">

                                            {{ __('View Team') }}
                                            <i class="fa-solid fa-arrow-right"></i>

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </a>

                    @empty

                        <!-- Empty State -->
                        <div
                            class="col-span-full bg-surface border border-line rounded-2xl p-8 text-center space-y-3 shadow-sm transition-colors">

                            <div
                                class="w-12 h-12 bg-accent-soft text-accent rounded-full flex items-center justify-center mx-auto text-xl">

                                <i class="fa-solid fa-people-group"></i>

                            </div>

                            <p class="text-ink-muted font-medium text-sm">
                                {{ __('No available teams near your location right now.') }}
                            </p>

                            <a href="{{ route('teams.create') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-xl shadow-sm transition-colors">

                                <i class="fa-solid fa-plus"></i>
                                <span>{{ __('Create a Team') }}</span>

                            </a>

                        </div>
                    @endforelse

                </div>

            </div>

            <!-- Show All Teams -->
            @if (isset($teams) && $teams->isNotEmpty())
                <div class="text-center pt-2">

                    <a href="{{ route('teams.index', ['city' => auth()->user()->location]) }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-surface border border-line hover:border-line-strong text-ink-secondary hover:text-ink text-sm font-semibold rounded-2xl shadow-sm hover:shadow active:scale-95 transition-all">

                        <span>{{ __('Show all Teams') }}</span>
                        <i class="fa-solid fa-circle-arrow-right text-accent text-base"></i>

                    </a>

                </div>
            @endif


            <!-- Bottom Banner -->
            <x-bottom-banner />
        @else
            <!-- Dedicated Guest Landing Card -->
            <div class="min-h-[70vh] flex items-center justify-center">

                <div
                    class="w-full max-w-xl bg-surface border border-line shadow-2xl rounded-3xl p-8 sm:p-10 text-center space-y-6 relative overflow-hidden transition-colors">

                    <!-- Title & Description -->
                    <div class="space-y-3">

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-ink tracking-tight">
                            {{ __('Find Your Teammates') }}
                        </h1>

                        <p class="text-ink-muted text-sm sm:text-base leading-relaxed max-w-md mx-auto">

                            {{ __('Join local matches, host sports games, and connect with players around you. Please log in or create an account to get started.') }}

                        </p>

                    </div>

                    <!-- Direct Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">

                        <a href="{{ route('login') }}"
                            class="w-full sm:w-1/2 py-3.5 px-6 bg-surface-muted hover:bg-surface-hover text-ink font-semibold rounded-2xl transition-all text-sm flex items-center justify-center gap-2 active:scale-95">

                            <i class="fa-solid fa-right-to-bracket text-ink-muted"></i>
                            <span>{{ __('Log In') }}</span>

                        </a>

                        <a href="{{ route('register') }}"
                            class="w-full sm:w-1/2 py-3.5 px-6 bg-primary hover:bg-primary-hover text-on-primary font-semibold rounded-2xl shadow-lg shadow-primary/25 transition-all text-sm flex items-center justify-center gap-2 active:scale-95">

                            <i class="fa-solid fa-user-plus"></i>
                            <span>{{ __('Create Account') }}</span>

                        </a>

                    </div>

                    <!-- Sports Tags Badges -->
                    <div
                        class="flex flex-wrap justify-center items-center gap-2 pt-4 border-t border-line text-xs text-ink-muted">

                        <span class="px-3 py-1 bg-surface-muted text-ink-secondary rounded-lg">
                            {{ __('⚽ Football') }}
                        </span>

                        <span class="px-3 py-1 bg-surface-muted text-ink-secondary rounded-lg">
                            {{ __('🏀 Basketball') }}
                        </span>

                        <span class="px-3 py-1 bg-surface-muted text-ink-secondary rounded-lg">
                            {{ __('🎾 Tennis') }}
                        </span>

                        <span class="px-3 py-1 bg-surface-muted text-ink-secondary rounded-lg">
                            {{ __('🏐 Volleyball') }}
                        </span>

                    </div>

                </div>

            </div>

        @endauth

    </div>
</x-layout>
