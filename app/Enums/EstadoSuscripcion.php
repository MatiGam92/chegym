<?php

namespace App\Enums;

enum EstadoSuscripcion: string
{
    case PendientePago = 'pendiente_pago';
    case Activa = 'activa';
    case Vencida = 'vencida';
    case Cancelada = 'cancelada';

    public function estaVigente(): bool
    {
        return $this === self::Activa;
    }
}