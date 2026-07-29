@props(['porcentaje' => 0, 'titulo' => null, 'subtitulo' => null])

@php
$radio = 24;
$circunferencia = 2 * pi() * $radio;
$offset = $circunferencia - ($porcentaje / 100) * $circunferencia;
@endphp

<div class="flex items-center gap-4">
    <svg width="56" height="56" viewBox="0 0 56 56">
        <circle cx="28" cy="28" r="{{ $radio }}" fill="none" stroke="#EAEAE6" stroke-width="5" />
        <circle
            cx="28" cy="28" r="{{ $radio }}" fill="none"
            stroke="#FF4712" stroke-width="5" stroke-linecap="round"
            stroke-dasharray="{{ $circunferencia }}"
            stroke-dashoffset="{{ $offset }}"
            transform="rotate(-90 28 28)"
        />
        <text x="28" y="33" text-anchor="middle" font-family="'Geist Mono', monospace" font-size="14" font-weight="500" fill="#18181B">
            {{ round($porcentaje) }}%
        </text>
    </svg>

    @if($titulo || $subtitulo)
        <div>
            @if($titulo)
                <p class="text-sm font-medium text-ink">{{ $titulo }}</p>
            @endif
            @if($subtitulo)
                <p class="text-sm text-graphite">{{ $subtitulo }}</p>
            @endif
        </div>
    @endif
</div>