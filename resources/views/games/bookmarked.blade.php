<x-layout>
    <!-- Header Section -->
    <div class="mb-6 flex flex-col items-center justify-center text-center space-y-1">
        <h2 class="text-2xl font-bold tracking-tight text-ink">
            {{ __('Bookmarked Games') }}
        </h2>
        <p class="text-xs text-ink-muted font-medium">
            {{ __('Your saved matches and favorite games in one place.') }}
        </p>
    </div>

    <!-- Games Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @forelse($bookmarks as $game)
            <x-game-card :game="$game" />
        @empty
            <div
                class="col-span-full bg-surface border border-line rounded-3xl p-10 text-center space-y-2 shadow-sm transition-colors">
                <i class="fa-solid fa-bookmark text-accent text-3xl mb-2"></i>
                <p class="text-ink-secondary font-bold">{{ __('No saved games yet') }}</p>
                <p class="text-ink-muted text-xs">{{ __('Bookmark games to easily find them later.') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Centered Pagination Links --}}
    @if ($bookmarks->hasPages())
        <div class="mt-8">
            {{ $bookmarks->links('vendor.pagination.tailwind') }}
        </div>
    @endif
</x-layout>
