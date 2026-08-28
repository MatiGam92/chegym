<?php

namespace App\Enums;

/**
 * Representa los estados del ciclo de vida de una suscripción dentro del sistema.
 * 
 * Reutilizable tanto para suscripciones B2B (`SuscripcionGimnasio` - planes de Chegym)
 * como para suscripciones B2C (`SuscripcionSocio` - pases y membresías de los gimnasios).
 */
enum EstadoSuscripcion: string
{
    /** La suscripción fue creada o generada pero aún no registra la confirmación de pago */
    case PendientePago = 'pendiente_pago';

    /** La suscripción se encuentra pagada, vigente y con acceso activo a los servicios */
    case Activa = 'activa';

    /** El período abonado expiró y la suscripción requiere renovación */
    case Vencida = 'vencida';

    /** La suscripción fue anulada o dada de baja manualmente */
    case Cancelada = 'cancelada';

    /**
     * Evalúa si el estado actual otorga acceso vigente a la plataforma o a las instalaciones.
     *
     * @return bool 'true' si la suscripción está activa; de lo contrario, 'false'.
     */
    public function estaVigente(): bool
    {
        return $this === self::Activa;
    }
}