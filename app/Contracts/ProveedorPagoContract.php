<?php

namespace App\Contracts;

/**
 * Punto de extensión para integrar pasarelas de pago.
 * No se implementa todavía — se define la interfaz para que
 * Etapa 3 en adelante construya sobre un contrato estable.
 */
interface ProveedorPagoContract
{
    public function crearCheckout(float $monto, string $referencia): string; // devuelve URL de pago
    public function confirmarPago(string $referencia): bool;
}