@props(['id', 'name', 'label' => null])

<div class="mb-4">
    @if ($label)
        <label for="{{ $id }}" class="block text-xs font-semibold text-ink-secondary mb-1">
            {{ $label }}
        </label>
    @endif

    <input type="file" id="{{ $id }}" name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'block w-full text-xs text-ink-muted
                                                                file:mr-4 file:py-2 file:px-4 
                                                                file:rounded-xl file:border-0 
                                                                file:text-xs file:font-semibold 
                                                                file:bg-accent-soft file:text-accent
                                                                hover:file:bg-accent-tint
                                                                cursor-pointer border border-line-strong bg-surface-muted rounded-2xl transition-all',
        ]) }} />

    @error($name)
        <p class="text-danger text-xs mt-1">{{ $message }}</p>
    @enderror
</div>
