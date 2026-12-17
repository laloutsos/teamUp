@props(['id', 'name', 'label' => null, 'type' => 'text', 'value' => '', 'placeholder' => '', 'icon' => null, 'errorBag' => 'default'])

@php($message = $errors->getBag($errorBag)->first($name))

<div>
    @if ($label)
        <label class="block text-xs font-semibold text-ink-secondary mb-1" for="{{ $id }}">
            {{ $label }}
        </label>
    @endif

    <div class="relative flex items-center">
        @if ($icon)
            <i
                class="{{ $icon }} absolute left-3.5 text-ink-muted text-sm pointer-events-none z-10"></i>
        @endif

        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}"
            @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
            placeholder="{{ $placeholder }}"
            @if ($message) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->merge([
                'class' =>
                    'w-full py-2.5 text-sm bg-surface-muted text-ink border rounded-xl focus:bg-surface focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all placeholder:text-ink-muted ' .
                    ($icon ? 'pl-10 pr-4' : 'px-3.5') .
                    ' ' .
                    ($message ? 'border-danger-line' : 'border-line-strong'),
            ]) }} />
    </div>

    @if ($message)
        <p id="{{ $id }}-error" class="text-danger text-xs mt-1 font-medium">{{ $message }}</p>
    @endif
</div>
