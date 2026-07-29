@props(['label' => null, 'name'])

<div>
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink mb-1.5">{{ $label }}</label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border px-3 py-2.5 text-sm text-ink bg-white focus:outline-none focus:ring-2 focus:ring-ember/30 focus:border-ember '
                . ($errors->has($name) ? 'border-danger' : 'border-line')
        ]) }}
    >
        {{ $slot }}
    </select>

    @error($name)
        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
    @enderror
</div>