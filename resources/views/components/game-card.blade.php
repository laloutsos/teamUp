@props(['game'])

<div
    class="w-full bg-surface border border-line shadow-sm hover:shadow transition-all flex flex-col justify-between rounded-2xl sm:rounded-xl p-0 sm:p-3.5 overflow-hidden">

    <!-- Header (Instagram Style on Mobile) -->
    <div
        class="flex items-center justify-between p-3 sm:p-0 sm:pb-2 border-b sm:border-b-0 border-line">
        <div class="flex items-center gap-2.5 min-w-0">
            @if ($game->team_logo)
                <!-- Gradient Ring like Instagram Stories on Mobile -->
                <div
                    class="p-[1.5px] bg-gradient-to-tr from-brand-start to-brand-end rounded-full shrink-0 sm:bg-none sm:p-0">
                    <img src="/storage/{{ $game->team_logo }}" alt="{{ $game->team_name }}"
                        class="w-8 h-8 rounded-full object-cover bg-surface p-0.5 sm:p-0" />
                </div>
            @else
                <div
                    class="w-8 h-8 rounded-full sm:rounded-lg bg-accent-soft text-accent flex items-center justify-center shrink-0 font-bold text-xs ring-2 ring-accent/30 sm:ring-0">
                    ⚽
                </div>
            @endif
            <div class="min-w-0">
                <h3 class="font-bold text-ink text-xs sm:text-sm truncate">
                    {{ $game->displayTitle() }}
                </h3>
                <p class="text-[10px] text-ink-muted font-medium uppercase tracking-wider">{{ __($game->game_type) }}</p>
            </div>
        </div>

        <!-- Compact Badge -->
        <span
            class="text-[10px] font-bold px-2 py-0.5 rounded-full sm:rounded-md shrink-0 {{ $game->competitive ? 'bg-accent-tint text-accent' : 'bg-surface-muted text-ink-secondary' }}">
            {{ __($game->competitive ? 'Competitive' : 'Friendly') }}
        </span>
    </div>

    <!-- Description (Main Content Body) -->
    <div class="p-3 sm:p-0 sm:py-2 space-y-2">
        <p class="text-xs text-ink-secondary line-clamp-2 leading-relaxed">
            <span class="font-bold text-ink sm:hidden">{{ $game->team_name ?? 'Match' }}</span>
            {{ $game->description }}
        </p>

        <x-game-facts :game="$game" />
        <p class="text-xs text-ink-muted">{{ __($game->skill_level ?: 'All levels') }}@if ($game->bet) &middot; {{ number_format($game->bet) }} &euro;@endif</p>
    </div>

    <!-- Action Link (Full Width Button on Mobile) -->
    <div class="space-y-2 p-3 pt-0 sm:p-0">
        <x-game-participation :game="$game" />
        <a href="{{ route('games.show', $game->id) }}"
            class="w-full py-2 sm:py-1.5 text-center text-xs font-bold text-accent bg-accent-soft hover:bg-accent-tint rounded-xl sm:rounded-lg transition-colors block">
            {{ __('Game details') }}
        </a>
    </div>
</div>
