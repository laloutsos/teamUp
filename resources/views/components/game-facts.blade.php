@props(['game'])

@php
    $startsAt = $game->localStart();
    $today = now(config('app.game_timezone'));
    $slots = $game->remainingSlots();
@endphp

<div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink-secondary">
    <span><i class="fa-regular fa-clock text-accent" aria-hidden="true"></i>
        @if ($startsAt)
            <time datetime="{{ $startsAt->toIso8601String() }}">
                {{ $startsAt->isSameDay($today) ? __('Today at :time', ['time' => $startsAt->format('H:i')]) : $startsAt->locale(app()->getLocale())->isoFormat('D MMM, HH:mm') }}
            </time>
        @else
            {{ __('Time to be arranged') }}
        @endif
    </span>
    <span class="break-words"><i class="fa-solid fa-location-dot text-accent" aria-hidden="true"></i> {{ $game->exact_location ?: $game->city }}</span>
    @if ($slots !== null)
        <strong class="text-accent">{{ trans_choice('No places left|:count player needed|:count players needed', $slots) }}</strong>
    @endif
</div>
