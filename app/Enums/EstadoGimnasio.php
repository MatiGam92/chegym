<?php

namespace App\Enums;

enum EstadoGimnasio: string
{
    case Pendiente = 'pendiente_pago';
    case Aprobado = 'aprobado';
    case Rechazado = 'rechazado';
    case Suspendido = 'suspendido';

    public function label(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente de aprobación',
            self::Aprobado => 'Aprobado',
            self::Rechazado => 'Rechazado',
            self::Suspendido => 'Suspendido',
        };
    }
}