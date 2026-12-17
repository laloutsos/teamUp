<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            <x-profile-form :user="$user" :action="route('profile.update')" show-email-link />

            <!-- Game Listings & My Teams -->
            <div class="lg:col-span-2 space-y-8">

                <!-- ==================== MY GAME LISTINGS ==================== -->
                <section
                    class="bg-surface border border-line rounded-3xl shadow-sm overflow-hidden transition-colors">

                    <!-- Games Header -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 border-b border-line bg-surface-muted/50">

                        <div>
                            <h3
                                class="text-xl sm:text-2xl font-extrabold text-ink tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-list-check text-accent"></i>
                                <span>{{ __('My Game Listings') }}</span>
                            </h3>

                            <p class="text-ink-muted text-xs sm:text-sm mt-1">
                                {{ __('Manage and track all the matches you have created.') }}
                            </p>
                        </div>

                        <a href="{{ route('games.create') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-2xl shadow-md shadow-primary/20 active:scale-95 transition-all whitespace-nowrap">
                            <i class="fa-solid fa-plus"></i>
                            <span>{{ __('Organize a game') }}</span>
                        </a>
                    </div>

                    <!-- Games List -->
                    <div class="divide-y divide-line">

                        @forelse($games as $game)
                            <div
                                class="p-5 sm:p-6 hover:bg-surface-muted/70 transition-colors space-y-4">

                                <!-- Game Details & Actions -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                                    <div class="space-y-2 min-w-0">

                                        <div class="flex items-center gap-2 flex-wrap">

                                            <span
                                                class="px-2.5 py-1 bg-accent-soft text-accent border border-accent-line rounded-lg text-xs font-bold uppercase tracking-wider">
                                                {{ __($game->game_type ?? 'Match') }}
                                            </span>

                                            <h4 class="text-base font-bold text-ink">
                                                {{ $game->displayTitle() }}
                                            </h4>

                                        </div>

                                        <!-- Game Information -->
                                        <div
                                            class="flex items-center gap-x-4 gap-y-2 text-xs text-ink-muted flex-wrap">

                                            @if ($game->city || $game->exact_location)
                                                <span class="flex items-center gap-1.5">
                                                    <i
                                                        class="fa-solid fa-location-dot text-accent"></i>
                                                    {{ $game->city ?? $game->exact_location }}
                                                </span>
                                            @endif

                                            @if ($game->created_at)
                                                <span class="flex items-center gap-1.5">
                                                    <i
                                                        class="fa-solid fa-calendar text-ink-muted"></i>
                                                    {{ $game->created_at->format('d M Y') }}
                                                </span>
                                            @endif

                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-2 justify-end pt-3 sm:pt-0 border-t sm:border-t-0 border-line shrink-0">

                                        <a href="{{ route('games.show', $game) }}"
                                            class="px-3 py-2 text-xs font-semibold text-ink-secondary hover:text-ink bg-surface-muted/70 hover:bg-surface-hover rounded-xl transition-colors flex items-center gap-1.5">
                                            <i class="fa-solid fa-eye"></i>
                                            <span>{{ __('View') }}</span>
                                        </a>

                                        @if (Route::has('games.edit'))
                                            <a href="{{ route('games.edit', $game) }}"
                                                class="px-3 py-2 text-xs font-semibold text-accent hover:text-accent-hover bg-accent-soft hover:bg-accent-tint rounded-xl transition-colors flex items-center gap-1.5">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                <span>{{ __('Edit') }}</span>
                                            </a>
                                        @endif

                                        <a href="{{ route('games.create', ['repeat' => $game->id]) }}"
                                            class="flex items-center gap-1.5 rounded-xl bg-accent-soft px-3 py-2 text-xs font-semibold text-accent hover:bg-accent-tint">
                                            <i class="fa-solid fa-repeat" aria-hidden="true"></i>{{ __('Organize it again') }}
                                        </a>

                                        @if (Route::has('games.destroy'))
                                            <form method="POST"
                                                action="{{ route('games.destroy', $game) }}?from=dashboard"
                                                data-confirm="{{ __('Are you sure you want to delete this game?') }}" onsubmit="return confirm(this.dataset.confirm)">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-3 py-2 text-xs font-semibold text-danger hover:text-danger-hover bg-danger-soft hover:bg-danger-tint rounded-xl transition-colors flex items-center gap-1.5 cursor-pointer">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                    <span>{{ __('Delete') }}</span>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </div>

                                <!-- Applicants -->
                                <x-applicants :game="$game" />

                            </div>

                        @empty

                            <!-- Empty Games State -->
                            <div class="p-10 sm:p-12 text-center space-y-4">

                                <div
                                    class="w-16 h-16 bg-accent-soft text-accent rounded-2xl flex items-center justify-center mx-auto text-2xl">
                                    <i class="fa-solid fa-folder-open"></i>
                                </div>

                                <div class="space-y-1">
                                    <h4 class="text-base font-bold text-ink">
                                        {{ __('No Game Listings Found') }}
                                    </h4>

                                    <p class="text-ink-muted text-xs sm:text-sm max-w-sm mx-auto">
                                        {{ __('You haven\'t created any matches yet. Start organizing your first game now!') }}
                                    </p>
                                </div>

                                <a href="{{ route('games.create') }}"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-2xl shadow-md shadow-primary/20 active:scale-95 transition-all">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>{{ __('Create Your First Game') }}</span>
                                </a>

                            </div>
                        @endforelse

                    </div>
                </section>


                <!-- ==================== MY TEAMS ==================== -->
                <section
                    class="bg-surface border border-line rounded-3xl shadow-sm overflow-hidden transition-colors">

                    <!-- Teams Header -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 border-b border-line bg-surface-muted/50">

                        <div>
                            <h3
                                class="text-xl sm:text-2xl font-extrabold text-ink tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-people-group text-accent"></i>
                                <span>{{ __('My Teams') }}</span>
                            </h3>

                            <p class="text-ink-muted text-xs sm:text-sm mt-1">
                                {{ __('View and manage the teams you have created or joined.') }}
                            </p>
                        </div>

                        <a href="{{ route('teams.create') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-2xl shadow-md shadow-primary/20 active:scale-95 transition-all whitespace-nowrap">
                            <i class="fa-solid fa-plus"></i>
                            <span>{{ __('Create New Team') }}</span>
                        </a>
                    </div>

                    <!-- Teams List -->
                    <div class="divide-y divide-line">

                        @forelse($teams as $team)
                            <a href="{{ route('teams.show', $team) }}"
                                class="block p-5 sm:p-6 hover:bg-accent-soft transition-colors">

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                                    <!-- Team Details -->
                                    <div class="space-y-2 min-w-0">

                                        <div class="flex items-center gap-2 flex-wrap">

                                            <span
                                                class="px-2.5 py-1 bg-accent-soft text-accent border border-accent-line rounded-lg text-xs font-bold uppercase tracking-wider">
                                                {{ $team->sport }}
                                            </span>

                                            @if ($team->created_by === auth()->id())
                                                <span
                                                    class="px-2.5 py-1 bg-accent-soft text-accent border border-accent-line rounded-lg text-xs font-bold">
                                                    <i class="fa-solid fa-crown mr-1"></i>
                                                    {{ __('Owner') }}
                                                </span>
                                            @else
                                                <span
                                                    class="px-2.5 py-1 bg-surface-muted text-ink-secondary rounded-lg text-xs font-bold">
                                                    <i class="fa-solid fa-user mr-1"></i>
                                                    {{ __('Member') }}
                                                </span>
                                            @endif

                                        </div>

                                        <h4 class="text-base font-bold text-ink">
                                            {{ $team->name }}
                                        </h4>

                                        @if ($team->description)
                                            <p class="text-sm text-ink-muted line-clamp-2">
                                                {{ $team->description }}
                                            </p>
                                        @endif

                                        <!-- Team Information -->
                                        <div
                                            class="flex items-center gap-x-4 gap-y-2 text-xs text-ink-muted flex-wrap">

                                            @if ($team->city)
                                                <span class="flex items-center gap-1.5">
                                                    <i
                                                        class="fa-solid fa-location-dot text-accent"></i>
                                                    {{ $team->city }}
                                                </span>
                                            @endif

                                            <span class="flex items-center gap-1.5">
                                                <i
                                                    class="fa-solid fa-users text-accent"></i>
                                                {{ $team->members_count }}
                                                {{ $team->members_count === 1 ? 'member' : 'members' }}
                                            </span>

                                            @if ($team->created_at)
                                                <span class="flex items-center gap-1.5">
                                                    <i
                                                        class="fa-solid fa-calendar text-ink-muted"></i>
                                                    {{ $team->created_at->format('d M Y') }}
                                                </span>
                                            @endif

                                        </div>
                                    </div>

                                    <!-- View Team Action -->
                                    <div
                                        class="flex items-center justify-end pt-3 sm:pt-0 border-t sm:border-t-0 border-line shrink-0">

                                        <span
                                            class="px-3 py-2 text-xs font-semibold text-accent bg-accent-soft hover:bg-accent-tint rounded-xl transition-colors flex items-center gap-2">

                                            <i class="fa-solid fa-eye"></i>
                                            <span>{{ __('View Team') }}</span>
                                            <i class="fa-solid fa-arrow-right"></i>

                                        </span>

                                    </div>
                                </div>
                            </a>

                        @empty

                            <!-- Empty Teams State -->
                            <div class="p-10 sm:p-12 text-center space-y-4">

                                <div
                                    class="w-16 h-16 bg-accent-soft text-accent rounded-2xl flex items-center justify-center mx-auto text-2xl">
                                    <i class="fa-solid fa-people-group"></i>
                                </div>

                                <div class="space-y-1">
                                    <h4 class="text-base font-bold text-ink">
                                        {{ __('No Teams Found') }}
                                    </h4>

                                    <p class="text-ink-muted text-xs sm:text-sm max-w-sm mx-auto">
                                        {{ __('You haven\'t created or joined any teams yet. Create your own team or join an existing one!') }}
                                    </p>
                                </div>

                                <a href="{{ route('teams.create') }}"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold rounded-2xl shadow-md shadow-primary/20 active:scale-95 transition-all">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>{{ __('Create Your First Team') }}</span>
                                </a>

                            </div>
                        @endforelse

                    </div>
                </section>

            </div>


    </div>
    </section>
    </div>

</x-layout>
