<x-layout>
    <x-slot name="title">{{ $team->name }}</x-slot>

    <div class="max-w-4xl mx-auto px-4 py-8 space-y-5">

        <!-- Flash Notifications -->
        @if (session('error'))
            <div
                class="p-3 bg-danger-soft border border-danger-line rounded-xl text-danger text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div
                class="p-3 bg-accent-soft border border-accent-line rounded-xl text-accent text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Back Navigation -->
        <a href="{{ route('dashboard.index') }}"
            class="inline-flex items-center gap-2 text-xs font-semibold text-ink-muted hover:text-accent-hover transition-colors">
            <i class="fa-solid fa-chevron-left"></i>
            {{ __('Back to Dashboard') }}
        </a>

        <!-- Team Overview -->
        <div
            class="bg-surface border border-line rounded-xl shadow-sm overflow-hidden transition-colors">

            <div class="p-5 sm:p-6 space-y-5">

                <!-- Team Heading -->
                <div class="flex items-start justify-between gap-4">

                    <div class="flex items-start gap-3 min-w-0">

                        <div
                            class="w-12 h-12 shrink-0 rounded-xl bg-accent-soft flex items-center justify-center">
                            <i class="fa-solid fa-people-group text-xl text-accent"></i>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">

                                <span class="text-xs font-semibold text-accent">
                                    {{ __(ucfirst($team->sport)) }}
                                </span>

                                @if (auth()->id() === $team->created_by)
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wide text-accent bg-accent-soft px-2 py-1 rounded-full">
                                        {{ __('Owner') }}
                                    </span>
                                @endif

                            </div>

                            <h1 class="text-xl sm:text-2xl font-bold text-ink break-words">
                                {{ $team->name }}
                            </h1>
                        </div>

                    </div>

                    @if (auth()->id() === $team->created_by)
                        <a href="{{ route('teams.edit', $team) }}"
                            class="shrink-0 inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold text-accent bg-accent-soft hover:bg-accent-tint rounded-lg transition-colors">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span class="hidden sm:inline">{{ __('Edit Team') }}</span>
                        </a>
                    @endif

                </div>

                <!-- Team Description -->
                <div>
                    <p class="text-sm text-ink-secondary leading-relaxed">
                        {{ $team->description ?: __('No description provided.') }}
                    </p>
                </div>

                <!-- Team Quick Information -->
                <div
                    class="flex flex-wrap items-center gap-x-5 gap-y-3 pt-4 border-t border-line">

                    @if ($membership?->status === 'active')
                        <a href="{{ route('chat', ['team' => $team->id]) }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-accent-soft px-3 py-2 text-xs font-semibold text-accent transition-colors hover:bg-accent-tint">
                            <i class="fa-regular fa-comments" aria-hidden="true"></i>
                            {{ __('Team chat') }}
                        </a>
                    @endif

                    <div class="flex items-center gap-2 text-xs text-ink-secondary">
                        <i class="fa-solid fa-location-dot text-accent"></i>
                        <span>{{ $team->city ?: __('Location not specified') }}</span>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-ink-secondary">
                        <i class="fa-solid fa-users text-accent"></i>
                        <span>
                            {{ $team->members->count() }}
                            {{ $team->max_members ? '/ ' . $team->max_members : '' }}
                            {{ __('Members') }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-ink-muted">
                        <i class="fa-regular fa-calendar text-accent"></i>
                        <span>{{ __('Created') }} {{ $team->created_at->format('d M Y') }}</span>
                    </div>

                </div>

            </div>
        </div>

        <!-- Join Team Section (Non-Members Only) -->
        @auth
            @if (auth()->id() !== $team->created_by && (!$membership || $membership->status === 'pending'))
                <div
                    class="bg-surface border border-line rounded-xl shadow-sm p-5 transition-colors">

                    @if ($membership && $membership->status === 'pending')
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-warning-soft flex items-center justify-center">
                                <i class="fa-solid fa-clock text-warning text-lg"></i>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-ink">
                                    {{ __('Request Pending') }}
                                </p>
                                <p class="text-xs text-ink-muted">
                                    {{ __('Your request is waiting for the owner\'s approval.') }}
                                </p>
                            </div>
                        </div>
                    @elseif ($team->max_members !== null && $team->members->count() >= $team->max_members)
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-users-slash text-ink-muted text-xl"></i>
                            <div>
                                <p class="text-sm font-semibold text-ink">
                                    {{ __('Team is Full') }}
                                </p>
                                <p class="text-xs text-ink-muted">
                                    {{ __('This team has reached its maximum capacity.') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                            <div>
                                <h3 class="text-sm font-bold text-ink">
                                    {{ __('Interested in joining?') }}
                                </h3>
                                <p class="text-xs text-ink-muted mt-1">
                                    {{ __('Send a request to become a member of this team.') }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('teams.join', $team) }}">
                                @csrf

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-lg transition-colors">
                                    <i class="fa-solid fa-user-plus"></i>
                                    {{ __('Join Team') }}
                                </button>
                            </form>

                        </div>
                    @endif
                </div>
            @endif
        @endauth

        <!-- Team Members -->
        <div
            class="bg-surface border border-line rounded-xl shadow-sm overflow-hidden transition-colors">

            <div class="flex items-center justify-between p-5 border-b border-line">

                <h2 class="text-base font-bold text-ink flex items-center gap-2">
                    <i class="fa-solid fa-users text-accent"></i>
                    {{ __('Team Members') }}
                </h2>

                <span class="text-xs font-semibold text-ink-muted">
                    {{ $team->members->count() }} {{ Str::plural('member', $team->members->count()) }}
                </span>

            </div>

            <div class="p-4 space-y-2">

                @forelse ($team->members as $member)
                    <div
                        class="flex items-center justify-between gap-3 p-3 rounded-lg hover:bg-surface-muted transition-colors">

                        <div class="flex items-center gap-3 min-w-0">

                            <div
                                class="w-10 h-10 shrink-0 rounded-full bg-accent-soft flex items-center justify-center">
                                <i class="fa-solid fa-user text-accent"></i>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">
                                    {{ $member->name }}
                                </p>

                                <p class="text-xs text-ink-muted">
                                    {{ $member->pivot->role === 'owner' ? __('Team Owner') : __('Member') }}
                                </p>
                            </div>

                        </div>

                        @if ($member->pivot->role === 'owner')
                            <span class="shrink-0 text-xs font-semibold text-warning">
                                <i class="fa-solid fa-crown mr-1"></i>
                                {{ __('Owner') }}
                            </span>
                        @elseif (auth()->id() === $team->created_by)
                            <form method="POST" action="{{ route('teams.members.remove', [$team, $member]) }}"
                                data-confirm="{{ __('Are you sure you want to remove this member?') }}" onsubmit="return confirm(this.dataset.confirm)">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="shrink-0 inline-flex items-center gap-2 px-3 py-2 bg-danger-soft hover:bg-danger-tint text-danger text-xs font-semibold rounded-lg transition-colors">

                                    <i class="fa-solid fa-user-minus"></i>
                                    <span class="hidden sm:inline">{{ __('Remove') }}</span>

                                </button>
                            </form>
                        @endif

                    </div>

                @empty

                    <p class="text-sm text-ink-muted text-center py-5">
                        {{ __('No members found.') }}
                    </p>
                @endforelse

            </div>
        </div>

        <!-- Pending Requests (Owner Only) -->
        @if (auth()->id() === $team->created_by)

            <div
                class="bg-surface border border-line rounded-xl shadow-sm overflow-hidden transition-colors">

                <div class="flex items-center justify-between p-5 border-b border-line">

                    <h2 class="text-base font-bold text-ink flex items-center gap-2">
                        <i class="fa-solid fa-user-clock text-warning"></i>
                        {{ __('Pending Requests') }}
                    </h2>

                    <span class="text-xs font-semibold text-ink-muted">
                        {{ $team->pendingRequests->count() }}
                    </span>

                </div>

                <div class="p-4 space-y-2">

                    @forelse ($team->pendingRequests as $request)
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-3 rounded-lg bg-surface-muted border border-line">

                            <!-- User Information -->
                            <div class="flex items-center gap-3 min-w-0">

                                <div
                                    class="w-9 h-9 shrink-0 rounded-full bg-warning-soft flex items-center justify-center">
                                    <i class="fa-solid fa-user text-warning"></i>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-ink truncate">
                                        {{ $request->user->name }}
                                    </p>

                                    <p class="text-xs text-ink-muted">
                                        {{ __('Requested') }} {{ $request->created_at->format('d M Y') }}
                                    </p>
                                </div>

                            </div>

                            <!-- Approve / Reject Actions -->
                            <div class="flex items-center gap-2 sm:shrink-0">

                                <!-- Approve -->
                                <form method="POST"
                                    action="{{ route('teams.requests.approve', [$team, $request->user_id]) }}">
                                    @csrf

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-lg transition-colors">
                                        <i class="fa-solid fa-check"></i>
                                        {{ __('Approve') }}
                                    </button>
                                </form>

                                <!-- Reject -->
                                <form method="POST"
                                    action="{{ route('teams.requests.reject', [$team, $request->user_id]) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-danger-soft hover:bg-danger-tint text-danger text-xs font-semibold rounded-lg transition-colors">
                                        <i class="fa-solid fa-xmark"></i>
                                        {{ __('Reject') }}
                                    </button>
                                </form>

                            </div>

                        </div>

                    @empty

                        <p class="text-sm text-ink-muted text-center py-5">
                            {{ __('There are no pending membership requests.') }}
                        </p>
                    @endforelse

                </div>
            </div>

        @endif

    </div>
</x-layout>
