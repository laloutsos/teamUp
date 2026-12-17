@if ($paginator->hasPages())
    <div class="flex flex-col items-center justify-center gap-3 pt-6 pb-20 md:pb-6">

        <!-- Navigation Buttons (Centered & Responsive) -->
        <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}"
            class="flex flex-wrap items-center justify-center gap-1.5 px-2">

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-ink-muted bg-surface-muted border border-line rounded-xl cursor-not-allowed opacity-60 select-none">
                    <i class="fa-solid fa-chevron-left text-[9px]"></i>
                    <span>{{ __('Prev') }}</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-ink-secondary hover:text-accent-hover bg-surface hover:bg-accent-soft/50 border border-line hover:border-accent-line rounded-xl shadow-sm active:scale-95 transition-all">
                    <i class="fa-solid fa-chevron-left text-[9px]"></i>
                    <span>{{ __('Prev') }}</span>
                </a>
            @endif

            {{-- Numeric Page Links --}}
            <div class="flex items-center gap-1">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="px-1.5 py-1 text-xs text-ink-muted font-bold select-none">{{ $element }}</span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span
                                    class="w-7 h-7 md:w-8 md:h-8 flex items-center justify-center text-xs font-bold text-on-primary bg-primary rounded-xl shadow-sm shadow-primary/20">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="w-7 h-7 md:w-8 md:h-8 flex items-center justify-center text-xs font-semibold text-ink-secondary hover:text-accent-hover hover:bg-accent-soft border border-transparent hover:border-accent-line rounded-xl transition-all">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-ink-secondary hover:text-accent-hover bg-surface hover:bg-accent-soft/50 border border-line hover:border-accent-line rounded-xl shadow-sm active:scale-95 transition-all">
                    <span>{{ __('Next') }}</span>
                    <i class="fa-solid fa-chevron-right text-[9px]"></i>
                </a>
            @else
                <span
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-ink-muted bg-surface-muted border border-line rounded-xl cursor-not-allowed opacity-60 select-none">
                    <span>{{ __('Next') }}</span>
                    <i class="fa-solid fa-chevron-right text-[9px]"></i>
                </span>
            @endif

        </nav>

        <!-- Centered Info Text -->
        <p class="text-[11px] text-ink-muted font-medium">
            {{ __('Showing') }} <span class="font-bold text-ink-secondary">{{ $paginator->firstItem() }}</span>
            {{ __('to') }} <span class="font-bold text-ink-secondary">{{ $paginator->lastItem() }}</span>
            {{ __('of') }} <span class="font-bold text-ink-secondary">{{ $paginator->total() }}</span> {{ __('results') }}
        </p>

    </div>
@endif
