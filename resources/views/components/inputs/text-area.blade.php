@props(['id', 'name', 'label' => null, 'value' => '', 'placeholder' => '', 'rows' => '7', 'cols' => '30'])

<div>
    <div>
        @if ($label)
            <label class="block text-xs font-semibold text-ink-secondary mb-1" for="{{ $id }}">
                {{ $label }}
            </label>
        @endif

        <textarea cols="{{ $cols }}" rows="{{ $rows }}" id="{{ $id }}" name="{{ $name }}"
            class="w-full px-3.5 py-2 text-sm bg-surface-muted text-ink border rounded-lg focus:bg-surface focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all placeholder:text-ink-muted @error($name) border-danger-line focus:border-danger-line focus:ring-danger-line/20 @else border-line-strong @enderror"
            placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>

        @error($name)
            <p class="text-danger text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
