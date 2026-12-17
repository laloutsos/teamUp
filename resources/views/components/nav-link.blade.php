@props(['url', 'active' => false, 'icon', 'action' => false, 'avatar' => null])

<a href="{{ $url }}" @if ($active) aria-current="page" @endif
    @class([
        'flex min-h-11 min-w-0 flex-col items-center justify-center gap-0.5 rounded-full py-1 text-[10px] font-semibold transition-colors sm:min-w-[5rem] sm:px-3 sm:text-xs',
        'bg-primary text-on-primary hover:bg-primary-hover' => $action,
        'ring-2 ring-accent ring-offset-2 ring-offset-surface' => $action && $active,
        'bg-accent-tint text-accent' => !$action && $active,
        'text-ink-muted hover:bg-accent-soft hover:text-accent' => !$action && !$active,
    ])>
    @if ($avatar)
        <img src="{{ asset('storage/'.$avatar) }}" alt="" class="h-4 w-4 rounded-full object-cover ring-1 ring-current">
    @else
        <i class="fa-solid fa-{{ $icon }} text-base" aria-hidden="true"></i>
    @endif
    <span>{{ $slot }}</span>
</a>
