@props(['name', 'avatar' => null, 'team' => false])

<span {{ $attributes->class('inline-flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-accent-tint text-sm font-bold text-accent') }}
    aria-hidden="true">
    @if ($team)
        <i class="fa-solid fa-people-group"></i>
    @elseif ($avatar)
        <img src="{{ asset('storage/'.$avatar) }}" alt="" class="h-full w-full object-cover" loading="lazy">
    @else
        {{ mb_strtoupper(mb_substr($name, 0, 1)) }}
    @endif
</span>
