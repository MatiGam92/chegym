@props(['titulo' => null])

<div {{ $attributes->merge(['class' => 'bg-white border border-line rounded-2xl p-5']) }}>
    @if($titulo)
        <h3 class="font-display font-semibold text-ink text-base mb-4">{{ $titulo }}</h3>
    @endif

    {{ $slot }}
</div>