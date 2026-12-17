<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">

        @php
            $unreadCount = auth()->user()->unreadNotifications()->count();
        @endphp

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div>
                <h1
                    class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight flex items-center gap-3">
                    <i class="fa-regular fa-bell text-accent"></i>
                    {{ __('Notifications') }}
                </h1>

                <p class="text-sm text-ink-muted mt-1">
                    {{ __('Stay updated with your teams and game activities.') }}
                </p>
            </div>

            <!-- Notification Actions -->
            @if ($notifications->total() > 0)
                <div class="flex items-center gap-2 flex-wrap">

                    <!-- Mark All as Read -->
                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.markAllRead') }}">
                            @csrf

                            <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-accent-soft hover:bg-accent-tint text-accent text-xs font-semibold rounded-xl transition-colors">

                                <i class="fa-solid fa-check-double"></i>
                                {{ __('Mark All as Read') }}
                            </button>
                        </form>
                    @endif

                    <!-- Delete All -->
                    <form method="POST" action="{{ route('notifications.destroyAll') }}"
                        data-confirm="{{ __('Are you sure you want to delete all notifications?') }}" onsubmit="return confirm(this.dataset.confirm)">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-danger-soft hover:bg-danger-tint text-danger text-xs font-semibold rounded-xl transition-colors">

                            <i class="fa-solid fa-trash"></i>
                            {{ __('Delete All') }}
                        </button>
                    </form>

                </div>
            @endif

        </div>

        <!-- Notification Statistics -->
        <div class="grid grid-cols-2 gap-4">

            <!-- Total Notifications -->
            <div
                class="bg-surface border border-line rounded-2xl p-4 shadow-sm">
                <div class="flex items-center gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-accent-soft text-accent flex items-center justify-center">
                        <i class="fa-solid fa-bell"></i>
                    </div>

                    <div>
                        <p class="text-xl font-extrabold text-ink">
                            {{ $notifications->total() }}
                        </p>

                        <p class="text-xs text-ink-muted">
                            {{ __('Total Notifications') }}
                        </p>
                    </div>

                </div>
            </div>

            <!-- Unread Notifications -->
            <div
                class="bg-surface border border-line rounded-2xl p-4 shadow-sm">
                <div class="flex items-center gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-danger-soft text-danger flex items-center justify-center">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div>
                        <p class="text-xl font-extrabold text-ink">
                            {{ $unreadCount }}
                        </p>

                        <p class="text-xs text-ink-muted">
                            {{ __('Unread') }}
                        </p>
                    </div>

                </div>
            </div>

        </div>

        <!-- Notifications List -->
        <section
            class="bg-surface border border-line rounded-3xl shadow-sm overflow-hidden">

            <!-- Section Header -->
            <div
                class="px-5 sm:px-6 py-4 border-b border-line flex items-center justify-between">

                <h2 class="font-bold text-ink">
                    {{ __('Recent Activity') }}
                </h2>

                <span class="text-xs text-ink-muted">
                    {{ __('Latest first') }}
                </span>

            </div>

            <!-- Notification Items -->
            <div class="divide-y divide-line">

                @forelse ($notifications as $notification)
                    @php
                        $data = \App\Notifications\TeamNotification::localized($notification->data);

                        $isRead = !is_null($notification->read_at);

                        $isGame = ($data['category'] ?? '') === 'game';

                        $iconColor = $isGame
                            ? 'text-accent bg-accent-soft '
                            : 'text-accent bg-accent-soft ';
                    @endphp

                    <!-- Notification Row -->
                    <div
                        class="flex items-stretch gap-2 p-3 sm:p-4 transition-colors
                        {{ $isRead ? 'bg-surface' : 'bg-accent-soft/50' }}
                        hover:bg-surface-muted">

                        <!-- Clickable Notification -->
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}"
                            class="flex-1 min-w-0">

                            @csrf

                            <button type="submit"
                                class="w-full h-full text-left flex items-start gap-4 group focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent rounded-xl">

                                <!-- Notification Icon -->
                                <div
                                    class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center {{ $iconColor }}">
                                    <i class="fa-solid {{ $data['icon'] ?? 'fa-bell' }} text-lg"></i>
                                </div>

                                <!-- Notification Content -->
                                <div class="flex-1 min-w-0">

                                    <div class="flex items-center gap-2 flex-wrap">

                                        <h3
                                            class="text-sm font-bold text-ink group-hover:text-accent-hover transition-colors">
                                            {{ $data['title'] ?? __('Notification') }}
                                        </h3>

                                        @unless ($isRead)
                                            <span class="w-2 h-2 bg-primary rounded-full shrink-0"></span>
                                        @endunless

                                    </div>

                                    <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                                        {{ $data['message'] ?? '' }}
                                    </p>

                                    <div class="flex items-center gap-3 mt-3 flex-wrap">

                                        <span
                                            class="text-xs text-ink-muted flex items-center gap-1.5">
                                            <i class="fa-regular fa-clock"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>

                                        <span
                                            class="text-[10px] font-bold uppercase tracking-wider
                                            {{ $isGame ? 'text-accent' : 'text-accent' }}">
                                            {{ $isGame ? __('Game') : __('Team') }}
                                        </span>

                                    </div>

                                </div>

                                <!-- Open Indicator -->
                                <div
                                    class="shrink-0 w-9 h-9 rounded-xl flex items-center justify-center text-ink-muted group-hover:text-accent-hover group-hover:bg-accent-soft transition-colors">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </div>

                            </button>
                        </form>

                        <!-- Delete Individual Notification -->
                        <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}"
                            data-confirm="{{ __('Are you sure you want to delete this notification?') }}" onsubmit="return confirm(this.dataset.confirm)"
                            class="shrink-0 flex items-center">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="w-9 h-9 rounded-xl flex items-center justify-center text-ink-muted hover:text-danger-hover hover:bg-danger-soft transition-colors"
                                title="{{ __('Delete notification') }}" aria-label="{{ __('Delete notification') }}">

                                <i class="fa-solid fa-trash-can"></i>
                            </button>

                        </form>

                    </div>

                @empty

                    <!-- Empty State -->
                    <div class="p-12 text-center space-y-4">

                        <div
                            class="w-16 h-16 mx-auto rounded-2xl bg-surface-muted text-ink-muted flex items-center justify-center text-2xl">
                            <i class="fa-regular fa-bell-slash"></i>
                        </div>

                        <div class="space-y-1">

                            <h3 class="font-bold text-ink">
                                {{ __('You\'re All Caught Up!') }}
                            </h3>

                            <p class="text-sm text-ink-muted max-w-sm mx-auto">
                                {{ __('You don\'t have any notifications yet. We\'ll let you know when something happens.') }}
                            </p>

                        </div>

                        <a href="{{ route('games.index') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-xl transition-colors">

                            <i class="fa-solid fa-compass"></i>
                            {{ __('Explore Games') }}
                        </a>

                    </div>
                @endforelse

            </div>

            <!-- Pagination -->
            @if ($notifications->hasPages())
                <div class="px-5 py-4 border-t border-line">
                    {{ $notifications->links() }}
                </div>
            @endif

        </section>

    </div>
</x-layout>
