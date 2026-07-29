@props(['variant' => 'primary'])

@php
$base = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium transition';
$variants = [
    'primary' => 'bg-ember text-white hover:bg-ember-dark',
    'secondary' => 'bg-transparent text-ink border border-line hover:bg-mist',
];
@endphp

<button {{ $attributes->merge(['class' => $base . ' ' . $variants[$variant]]) }}>
    {{ $slot }}
</button>