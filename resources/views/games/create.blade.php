<x-layout :title="__($editing ? 'Edit game' : ($repeating ? 'Organize it again' : 'Organize a game'))">
    <div class="mx-auto max-w-2xl px-4 py-8">
        <div class="overflow-hidden rounded-xl border border-line bg-surface shadow-sm">
            <header class="flex items-center justify-between gap-4 border-b border-line bg-surface-muted/50 p-4">
                <a href="{{ route('games.index') }}" class="text-xs font-semibold text-ink-secondary hover:text-accent">{{ __('Back') }}</a>
                <h1 class="font-bold text-ink">{{ __($editing ? 'Edit game' : ($repeating ? 'Organize it again' : 'Organize a game')) }}</h1>
            </header>
            <form method="POST" action="{{ $editing ? route('games.update', $game) : route('games.store') }}" class="space-y-5 p-6">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                @if ($repeating)
                    <input type="hidden" name="repeat" value="{{ $game->id }}">
                    <p class="rounded-xl bg-accent-soft p-3 text-sm text-accent">{{ $game->displayTitle() }} · {{ $game->exact_location ?: $game->city }}</p>
                @else
                    @php($sports = array_unique([...\App\Models\Game::SPORTS, ...($game ? [$game->game_type] : [])]))
                    <x-inputs.select id="game_type" name="game_type" :label="__('Sport')"
                        :value="$game?->game_type ?? 'Football'" :options="array_combine($sports, array_map(fn ($sport) => __($sport), $sports))" />
                    <x-inputs.text id="city" name="city" :label="__('Venue or area')" :value="$game?->city" required maxlength="255" />
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-inputs.text id="starts_at" name="starts_at" type="datetime-local" :label="__('Date and time')"
                        :value="$repeating ? '' : $game?->localStart()?->format('Y-m-d\TH:i')" :required="! $editing" />
                    @if (! $repeating || $game->player_slots === null)
                        <x-inputs.text id="player_slots" name="player_slots" type="number" :label="__('How many players are needed?')"
                            :value="$game?->player_slots" min="1" max="100" :required="! $editing" />
                    @endif
                </div>

                @unless ($repeating)
                    <details class="rounded-xl border border-line p-4" @if ($errors->any()) open @endif>
                        <summary class="cursor-pointer text-sm font-semibold text-accent">{{ __('More details') }}</summary>
                        <div class="mt-4 space-y-4">
                            <x-inputs.text id="title" name="title" :label="__('Custom title')" :value="$game?->auto_title ? '' : $game?->title" />
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-inputs.text id="bet" name="bet" type="number" min="0" :label="__('Cost / stake (€)')" :value="$game?->bet" />
                                <x-inputs.select id="skill_level" name="skill_level" :label="__('Level')" :value="$game?->skill_level"
                                    :options="array_combine(\App\Models\Game::LEVELS, array_map(fn ($level) => __($level), \App\Models\Game::LEVELS))" />
                                <x-inputs.select id="competitive" name="competitive" :label="__('Format')" :value="(int) $game?->competitive"
                                    :options="[0 => __('Friendly'), 1 => __('Competitive')]" />
                                <x-inputs.select id="instant_booking" name="instant_booking" :label="__('How players join')" :value="(int) $game?->instant_booking"
                                    :options="[0 => __('Organizer confirms'), 1 => __('Instant booking')]" />
                            </div>
                            <x-inputs.text-area id="description" name="description" :label="__('Note to players')" :value="$game?->description" rows="3" />
                            <x-inputs.text id="exact_location" name="exact_location" :label="__('Exact location')" :value="$game?->exact_location" />
                            <x-inputs.text id="tags" name="tags" :label="__('Tags (comma-separated)')" :value="$game?->tags" />
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-inputs.text id="contact_email" name="contact_email" type="email" :label="__('Contact email')" :value="$game?->contact_email" />
                                <x-inputs.text id="contact_phone" name="contact_phone" type="tel" :label="__('Contact phone')" :value="$game?->contact_phone" />
                            </div>
                            <x-inputs.text-area id="more_information" name="more_information" :label="__('Additional instructions')" :value="$game?->more_information" rows="3" />
                        </div>
                    </details>
                @endunless

                <button class="w-full rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover">
                    {{ __($editing ? 'Save changes' : 'Organize a game') }}
                </button>
            </form>
        </div>
    </div>
</x-layout>