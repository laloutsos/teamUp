<form method="GET" action="{{ route('games.search') }}" class="w-full space-y-3">
    <!-- Seamless Search Wrapper -->
    <div
        class="bg-surface/80 backdrop-blur-md p-1.5 rounded-2xl sm:rounded-full border border-line-strong shadow-lg shadow-primary/5 flex flex-col sm:flex-row items-stretch sm:items-center gap-1.5 transition-all focus-within:border-accent">

        <!-- Keywords Input -->
        <div
            class="flex items-center gap-2.5 px-3 py-2 w-full sm:w-1/2 border-b sm:border-b-0 sm:border-r border-line">
            <i class="fa-solid fa-magnifying-glass text-accent text-xs shrink-0"></i>
            <input type="text" name="keywords" value="{{ request('keywords') }}" placeholder="{{ __('Search games or sports...') }}"
                class="w-full text-xs sm:text-sm text-ink placeholder-ink-muted bg-transparent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent" />
        </div>

        <!-- Location Input -->
        <div class="flex items-center gap-2.5 px-3 py-2 w-full sm:w-1/2">
            <i class="fa-solid fa-location-dot text-accent text-xs shrink-0"></i>
            <input type="text" name="location" value="{{ request('location') }}" placeholder="{{ __('Location...') }}"
                class="w-full text-xs sm:text-sm text-ink placeholder-ink-muted bg-transparent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent" />
        </div>

        <!-- Submit Button -->
        <button type="submit"
            class="w-full sm:w-auto px-5 py-2.5 bg-gradient-to-r from-primary to-primary-hover hover:from-primary-hover hover:to-primary-hover text-on-primary font-bold text-xs rounded-xl sm:rounded-full transition-all flex items-center justify-center gap-2 shrink-0 shadow-md shadow-primary/20 active:scale-95">
            <i class="fa-solid fa-magnifying-glass text-[11px]"></i>
            <span>{{ __('Search') }}</span>
        </button>
    </div>

    <!-- Minimal Modern Tags -->
    <div class="flex flex-wrap items-center justify-center gap-1.5 text-xs text-ink-muted">
        <span class="text-[11px] font-semibold text-ink-muted mr-1">{{ __('Popular:') }}</span>
        <a href="{{ route('games.search', ['keywords' => 'Football']) }}"
            class="px-2.5 py-1 bg-surface-muted hover:bg-accent-soft text-ink-secondary hover:text-accent-hover rounded-lg text-[11px] font-medium transition-colors border border-line">
            {{ __('⚽ Football') }}
        </a>
        <a href="{{ route('games.search', ['keywords' => 'Basketball']) }}"
            class="px-2.5 py-1 bg-surface-muted hover:bg-accent-soft text-ink-secondary hover:text-accent-hover rounded-lg text-[11px] font-medium transition-colors border border-line">
            {{ __('🏀 Basketball') }}
        </a>
        <a href="{{ route('games.search', ['location' => 'Thessaloniki']) }}"
            class="px-2.5 py-1 bg-surface-muted hover:bg-accent-soft text-ink-secondary hover:text-accent-hover rounded-lg text-[11px] font-medium transition-colors border border-line">
            {{ __('📍 SKG') }}
        </a>
    </div>
</form>
