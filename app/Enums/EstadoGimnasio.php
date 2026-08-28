<?php

namespace App\Enums;

/**
 * Representa los estados comerciales y operativos de un Gimnasio dentro de la plataforma.
 * 
 * Utilizado para controlar el ciclo de vida del alta de una sede (B2B) y la restricción
 * de acceso al panel administrativo según el estado de su cuenta/pago.
 */
enum EstadoGimnasio: string
{
    /** El gimnasio fue registrado pero requiere confirmación de pago o revisión inicial */
    case Pendiente = 'pendiente_pago';

    /** El gimnasio está activo y cuenta con acceso completo a las funcionalidades de Chegym */
    case Aprobado = 'aprobado';

    /** El registro del gimnasio fue denegado por la administración central */
    case Rechazado = 'rechazado';

    /** El gimnasio ha sido suspendido temporalmente (ej. por falta de pago de la suscripción SaaS) */
    case Suspendido = 'suspendido';

    /**
     * Retorna la etiqueta legible/UI correspondiente al estado actual.
     *
     * @return string Texto traducido para mostrar en vistas, tablas o badges del panel.
     */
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