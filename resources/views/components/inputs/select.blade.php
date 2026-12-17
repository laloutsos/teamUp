@props(['id', 'name', 'label' => null, 'value' => '', 'options' => []])

<div>
    @if ($label)
        <label class="block text-xs font-semibold text-ink-secondary mb-1" for="{{ $id }}">
            {{ $label }}
        </label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}"
        class="w-full px-3.5 py-2 text-sm bg-surface-muted border border-line-strong rounded-lg focus:bg-surface focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all text-ink">
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" {{ old($name, $value) == $optionValue ? 'selected' : '' }}
                class="bg-surface text-ink">
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
    @enderror
</div>
