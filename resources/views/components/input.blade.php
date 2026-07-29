@props(['label' => null, 'name', 'type' => 'text'])

<div>
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink mb-1.5">{{ $label }}</label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border px-3 py-2.5 text-sm text-ink placeholder:text-graphite/60 focus:outline-none focus:ring-2 focus:ring-ember/30 focus:border-ember '
                . ($errors->has($name) ? 'border-danger' : 'border-line')
        ]) }}
    />

    @error($name)
        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
    @enderror
</div>