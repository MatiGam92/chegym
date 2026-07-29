@props(['estado' => 'activa'])

@php
$estilos = [
    'activa' => 'bg-gold-bg text-gold-text',
    'vencida' => 'bg-danger/10 text-danger',
    'pendiente_pago' => 'bg-ink/5 text-graphite',
];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium ' . ($estilos[$estado] ?? $estilos['pendiente_pago'])]) }}>
    {{ $slot }}
</span>