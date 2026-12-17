<x-layout>

    <!-- Back Button -->
    @if (request()->has('keywords') || request()->has('city') || request()->has('sport'))
        <div class="mb-4 px-4 max-w-7xl mx-auto">
            <a href="{{ route('teams.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-surface text-ink-secondary hover:text-accent-hover rounded-2xl text-xs font-bold shadow-sm border border-line transition-all duration-200 hover:shadow-md hover:-translate-x-1 group">
                <i
                    class="fa-solid fa-arrow-left text-accent transition-transform group-hover:-translate-x-0.5"></i>
                <span>{{ __('Back to All Teams') }}</span>
            </a>
        </div>
    @endif

    <!-- Search & Header Section -->
    <section class="w-full max-w-2xl mx-auto px-4 py-6 sm:py-8 text-center space-y-5 mb-4">

        <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-ink leading-tight">
            {{ __('Find Your') }}
            <span class="bg-gradient-to-r from-brand-start to-brand-end bg-clip-text text-transparent">
                {{ __('Dream Team') }}
            </span>
        </h1>

        <p class="text-sm text-ink-muted">
            {{ __('Discover sports teams, connect with players and become part of something bigger.') }}
        </p>

        <!-- Team Search -->
        <form action="{{ route('teams.index') }}" method="GET"
            class="bg-surface border border-line rounded-2xl shadow-sm p-3 space-y-3">

            <input type="text" name="keywords" value="{{ request('keywords') }}"
                placeholder="{{ __('Search teams by name...') }}"
                class="w-full px-4 py-3 text-sm text-ink placeholder-ink-muted bg-surface-muted border border-line-strong rounded-xl focus:ring-2 focus:ring-accent focus:border-accent outline-none transition-colors">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                <select name="sport"
                    class="w-full px-4 py-3 text-sm text-ink-secondary bg-surface-muted border border-line-strong rounded-xl focus:ring-2 focus:ring-accent outline-none">
                    <option value="">{{ __('All Sports') }}</option>
                    <option value="football" @selected(request('sport') === 'football')>{{ __('Football') }}</option>
                    <option value="basketball" @selected(request('sport') === 'basketball')>{{ __('Basketball') }}</option>
                    <option value="volleyball" @selected(request('sport') === 'volleyball')>{{ __('Volleyball') }}</option>
                </select>

                <input type="text" name="city" value="{{ request('city') }}" placeholder="{{ __('City...') }}"
                    class="w-full px-4 py-3 text-sm text-ink placeholder-ink-muted bg-surface-muted border border-line-strong rounded-xl focus:ring-2 focus:ring-accent focus:border-accent outline-none transition-colors">

            </div>

            <div class="flex flex-col sm:flex-row gap-2">

                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-primary hover:bg-primary-hover text-on-primary text-xs font-bold rounded-xl shadow-sm transition-all active:scale-95 cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>{{ __('Search Teams') }}</span>
                </button>

                <a href="{{ route('teams.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-surface-muted hover:bg-surface-hover text-ink-secondary text-xs font-bold rounded-xl transition-colors">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>{{ __('Reset') }}</span>
                </a>

            </div>
        </form>

        <!-- Create Team Button -->
        @auth
            <div class="pt-1">
                <a href="{{ route('teams.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-primary hover:bg-primary-hover text-on-primary text-xs font-bold rounded-2xl shadow-md shadow-primary/20 transition-all active:scale-95">
                    <i class="fa-solid fa-plus"></i>
                    <span>{{ __('Create Your Team') }}</span>
                </a>
            </div>
        @endauth

    </section>

    <!-- Teams Grid -->
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-6">

        @forelse($teams as $team)
            <div
                class="bg-surface border border-line rounded-3xl p-5 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between gap-4">

                <div class="space-y-3">

                    <div class="flex items-center justify-between">

                        <span
                            class="px-3 py-1 bg-accent-soft text-accent border border-accent-line rounded-full text-xs font-bold uppercase tracking-wider">
                            {{ $team->sport }}
                        </span>

                        <i class="fa-solid fa-people-group text-xl text-accent"></i>

                    </div>

                    <h3 class="text-lg font-extrabold text-ink">
                        {{ $team->name }}
                    </h3>

                    <p class="text-sm text-ink-secondary leading-relaxed line-clamp-3">
                        {{ $team->description ?: __('No description available.') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4 text-xs text-ink-muted">

                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-location-dot text-accent"></i>
                            {{ $team->city ?: __('Location not specified') }}
                        </span>

                        <span class="flex items-center gap-1">
                            <i class="fa-solid fa-users text-accent"></i>
                            {{ $team->members_count }} {{ __('members') }}
                        </span>

                    </div>

                </div>

                <div class="pt-3 border-t border-line flex items-center justify-between">

                    <span class="text-xs text-ink-muted">
                        {{ __('Created') }} {{ $team->created_at->format('d M Y') }}
                    </span>

                    <a href="{{ route('teams.show', $team) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-accent-soft text-accent hover:bg-accent-tint text-xs font-bold rounded-xl transition-colors">
                        <span>{{ __('View Team') }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        @empty

            <div
                class="col-span-full bg-surface border border-line rounded-3xl p-10 text-center space-y-2 shadow-sm transition-colors">

                <i class="fa-solid fa-people-group text-accent text-3xl mb-2"></i>

                <p class="text-ink-secondary font-bold">
                    {{ __('No teams available') }}
                </p>

                <p class="text-ink-muted text-xs">
                    {{ __('No teams match your search. Try different filters or create a new team.') }}
                </p>

                @auth
                    <a href="{{ route('teams.create') }}"
                        class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary text-xs font-bold rounded-xl transition-colors">
                        <i class="fa-solid fa-plus"></i>
                        <span>{{ __('Create First Team') }}</span>
                    </a>
                @endauth

            </div>
        @endforelse

    </div>

    <!-- Pagination -->
    <div class="max-w-7xl mx-auto px-4 mt-8">
        {{ $teams->links('vendor.pagination.tailwind') }}
    </div>

</x-layout>
