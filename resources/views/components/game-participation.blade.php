@props(['game'])

@auth
    @if (auth()->id() !== $game->user_id)
        @php($entry = $game->viewerRequests->first())
        @if ($entry)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="rounded-full bg-accent-soft px-2.5 py-1 font-semibold text-accent">
                    {{ __($entry->accepted_at ? 'You are in!' : 'Waiting for confirmation') }}
                </span>
                <form method="POST" action="{{ route('applicant.destroy', $entry) }}">
                    @csrf
                    @method('DELETE')
                    <button class="font-semibold text-ink-muted hover:text-danger">{{ __('Cancel participation') }}</button>
                </form>
            </div>
            @if ($entry->accepted_at)
                <a href="{{ route('chat', ['with' => $game->user_id]) }}" class="block text-xs font-semibold text-accent hover:underline">{{ __('Chat with the organizer') }}</a>
            @endif
        @elseif ($error = $game->bookingError())
            <p class="text-xs font-semibold text-ink-muted">{{ $error }}</p>
        @else
            <form method="POST" action="{{ route('applicant.store', $game) }}">
                @csrf
                <button class="w-full rounded-xl bg-primary px-4 py-2 text-sm font-bold text-on-primary transition-colors hover:bg-primary-hover">
                    {{ __('I want to play') }}
                </button>
            </form>
        @endif
    @endif
@else
    <a class="block rounded-xl bg-primary px-4 py-2 text-center text-sm font-bold text-on-primary hover:bg-primary-hover"
        href="{{ route('games.show', $game) }}">{{ __('I want to play') }}</a>
@endauth
