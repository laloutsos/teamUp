<header data-auth-user-id="{{ auth()->id() }}"
    class="teamup-header sticky top-0 z-50 border-b border-line bg-surface/95 backdrop-blur-md transition-colors">
    <div class="flex h-16 w-full items-center justify-between gap-1 px-2.5 sm:px-4 md:px-10">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
            <a href="{{ route('home') }}"
                class="bg-gradient-to-r from-brand-start to-brand-end bg-clip-text text-transparent transition-opacity hover:opacity-90">
                {{ __('TeamUp') }}
            </a>
        </h1>

        <div class="flex items-center gap-0.5 sm:gap-2">
            @auth
                @php($unreadNotificationsCount = auth()->user()->unreadNotifications()->count())
                <a href="{{ route('teams.index') }}" aria-label="{{ __('Teams') }}" title="{{ __('Teams') }}"
                    @if (request()->routeIs('teams.*')) aria-current="page" @endif
                    class="inline-flex h-9 items-center gap-2 rounded-xl px-2 text-sm font-semibold hover:bg-accent-soft hover:text-accent {{ request()->routeIs('teams.*') ? 'bg-accent-soft text-accent' : 'text-ink-muted' }}">
                    <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                    <span class="hidden md:inline">{{ __('Teams') }}</span>
                </a>
                <a href="{{ route('bookmarks.index') }}" aria-label="{{ __('Saved games') }}" title="{{ __('Saved games') }}"
                    @if (request()->routeIs('bookmarks.index')) aria-current="page" @endif
                    class="inline-flex h-9 items-center gap-2 rounded-xl px-2.5 text-sm font-semibold transition-colors hover:bg-accent-soft hover:text-accent {{ request()->routeIs('bookmarks.index') ? 'bg-accent-soft text-accent' : 'text-ink-muted' }}">
                    <i class="fa-regular fa-bookmark" aria-hidden="true"></i>
                    <span class="hidden md:inline">{{ __('Saved games') }}</span>
                </a>

                <a href="{{ route('notifications.index') }}" aria-label="{{ __('Notifications') }}" title="{{ __('Notifications') }}"
                    @if (request()->routeIs('notifications.*')) aria-current="page" @endif
                    class="relative grid h-9 w-9 place-items-center rounded-xl transition-colors hover:bg-accent-soft hover:text-accent {{ request()->routeIs('notifications.*') ? 'bg-accent-soft text-accent' : 'text-ink-muted' }}">
                    <i class="fa-regular fa-bell text-lg" aria-hidden="true"></i>
                    <span data-notification-count data-count="{{ $unreadNotificationsCount }}"
                        class="absolute -top-1 -right-1 min-w-[18px] rounded-full border-2 border-surface bg-primary px-1 text-center text-[10px] leading-[14px] font-bold text-on-primary {{ $unreadNotificationsCount === 0 ? 'hidden' : '' }}">
                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                    </span>
                </a>

                <a href="{{ route('settings.index') }}" aria-label="{{ __('Settings') }}" title="{{ __('Settings') }}"
                    @if (request()->routeIs('settings.*')) aria-current="page" @endif
                    class="inline-flex h-9 items-center gap-2 rounded-xl px-2.5 text-sm font-semibold transition-colors hover:bg-accent-soft hover:text-accent {{ request()->routeIs('settings.*') ? 'bg-accent-soft text-accent' : 'text-ink-muted' }}">
                    <i class="fa-solid fa-gear" aria-hidden="true"></i>
                    <span class="hidden md:inline">{{ __('Settings') }}</span>
                </a>
            @endauth

            <button type="button" onclick="toggleDarkMode()" aria-label="{{ __('Toggle theme') }}" title="{{ __('Toggle theme') }}"
                class="grid h-9 w-9 cursor-pointer place-items-center rounded-xl text-ink-muted transition-colors hover:bg-accent-soft hover:text-accent">
                <i class="fa-solid fa-sun theme-toggle-sun text-accent" aria-hidden="true"></i>
                <i class="fa-solid fa-moon theme-toggle-moon" aria-hidden="true"></i>
            </button>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="{{ __('Log out') }}" title="{{ __('Log out') }}"
                        class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-xl px-2.5 text-sm font-medium text-ink-muted transition-colors hover:bg-danger-soft hover:text-danger">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                        <span class="hidden md:inline">{{ __('Logout') }}</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>

@auth
    <nav aria-label="{{ __('Main navigation') }}"
        class="teamup-dock fixed z-50 grid grid-cols-5 items-stretch gap-1 rounded-full border border-line bg-surface/95 p-1.5 shadow-xl shadow-scrim/20 backdrop-blur-md sm:gap-2 sm:p-2">
        <x-nav-link :url="route('home')" :active="request()->routeIs('home')" icon="house">{{ __('Home') }}</x-nav-link>
        <x-nav-link :url="route('games.index')" :active="request()->routeIs('games.index', 'games.show', 'games.edit', 'games.search')" icon="compass">{{ __('Games') }}</x-nav-link>
        <x-create-menu />
        <x-nav-link :url="route('chat')" :active="request()->routeIs('chat')" icon="comments">{{ __('Chat') }}</x-nav-link>
        <x-nav-link :url="route('dashboard.index')" :active="request()->routeIs('dashboard.index')" icon="user" :avatar="auth()->user()->avatar">{{ __('Profile') }}</x-nav-link>
    </nav>
@endauth
