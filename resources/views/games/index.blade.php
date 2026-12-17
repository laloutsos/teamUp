<x-layout>

    <!-- Back Button -->
    @if (request()->has('keywords') || request()->has('location'))
        <div class="mb-4">
            <a href="{{ route('games.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-surface text-ink-secondary hover:text-accent-hover rounded-2xl text-xs font-bold shadow-sm border border-line transition-all duration-200 hover:shadow-md hover:-translate-x-1 group">
                <i
                    class="fa-solid fa-arrow-left text-accent transition-transform group-hover:-translate-x-0.5"></i>
                <span>{{ __('Back to All Games') }}</span>
            </a>
        </div>
    @endif

    <!-- Search & Header Section (Exact Hero Style) -->
    <section class="w-full max-w-2xl mx-auto px-4 py-6 sm:py-8 text-center space-y-5 mb-4">
        <!-- Main Title with Gradient Text -->
        <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-ink leading-tight">
            {{ __('Find Your') }} <span class="bg-gradient-to-r from-brand-start to-brand-end bg-clip-text text-transparent">{{ __('Dream Team') }}</span>
        </h1>

        <!-- Search Bar Component -->
        <div class="w-full">
            <x-search />
        </div>
        @auth
            <a href="{{ route('games.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-bold text-on-primary hover:bg-primary-hover">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>{{ __('Organize a game') }}
            </a>
        @endauth
    </section>

    <!-- Games Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-6">
        @forelse($games as $game)
            <x-game-card :game="$game" />
        @empty
            <div
                class="col-span-full bg-surface border border-line rounded-3xl p-10 text-center space-y-2 shadow-sm transition-colors">
                <i class="fa-solid fa-folder-open text-accent text-3xl mb-2"></i>
                <p class="text-ink-secondary font-bold">{{ __('No games available') }}</p>
                <p class="text-ink-muted text-xs">{{ __('Check back later for new matches.') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination Links --}}
    <div class="mt-8">
        {{ $games->links('vendor.pagination.tailwind') }}
    </div>

</x-layout>
