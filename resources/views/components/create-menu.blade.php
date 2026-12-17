<div class="relative min-w-0" x-data="{ open: false, close() { this.open = false; this.$refs.trigger.focus() } }"
    @click.outside="open = false" @keydown.escape.stop="if (open) close()">
    <button x-ref="trigger" type="button" aria-label="{{ __('Create') }}" aria-controls="dock-create-menu"
        :aria-expanded="open.toString()"
        @click="if (open) close(); else { open = true; $nextTick(() => $refs.game.focus()) }"
        class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-primary text-xl font-bold text-on-primary transition-colors hover:bg-primary-hover">
        <i class="fa-solid fa-plus" aria-hidden="true"></i>
    </button>
    <div id="dock-create-menu" x-cloak x-show="open" x-transition.origin.bottom
        class="absolute bottom-full left-1/2 mb-4 w-56 -translate-x-1/2 space-y-1 rounded-2xl border border-line bg-surface p-2 shadow-xl"
        role="group" aria-label="{{ __('Create') }}">
        <a x-ref="game" href="{{ route('games.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-ink hover:bg-accent-soft hover:text-accent">
            <i class="fa-solid fa-volleyball text-accent" aria-hidden="true"></i>{{ __('New Game') }}
        </a>
        <a href="{{ route('teams.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-ink hover:bg-accent-soft hover:text-accent">
            <i class="fa-solid fa-people-group text-accent" aria-hidden="true"></i>{{ __('New Team') }}
        </a>
    </div>
</div>
