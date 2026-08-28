<?php

namespace App\Models;

use App\Enums\EstadoGimnasio;
use App\Enums\EstadoSuscripcion; 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gimnasio extends Model
{
    use HasFactory;

    // Conversiones automáticas de tipos de datos para las columnas al leer o escribir en la base de datos
    protected $casts = [
        'redes_sociales' => 'array',              // Parsea automáticamente el JSON de la BD a un array asociativo de PHP (y viceversa)
        'estado' => EstadoGimnasio::class,        // Mapea el valor de la columna a un Backed Enum nativo (EstadoGimnasio)
    ];

    /**
     * Define la relación de uno a muchos (1 a N) con las suscripciones del gimnasio.
     * 
     * Retorna el historial completo de suscripciones/planes que ha contratado el gimnasio a lo largo del tiempo.
     *
     * @return HasMany
     */
    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionGimnasio::class);
    }

    /**
     * Define una relación de uno a uno (1 a 1) filtrada para obtener únicamente la suscripción vigente.
     * 
     * Consulta la relación con SuscripcionSocio filtrando que:
     * 1. El estado sea 'Activa'.
     * 2. La fecha de inicio sea menor o igual al día de hoy.
     * 3. La fecha de vencimiento sea mayor o igual al día de hoy.
     *
     * @return HasOne
     */
    public function suscripcionActiva(): HasOne
    {
        return $this->hasOne(SuscripcionSocio::class)
            ->where('estado', EstadoSuscripcion::Activa->value)
            ->whereDate('fecha_inicio', '<=', today())
            ->whereDate('fecha_vencimiento', '>=', today());
    }

    /**
     * Define la relación de uno a uno (1 a 1) con la configuración de pago del gimnasio.
     * 
     * Permite obtener los datos de la pasarela de pago (credenciales, proveedor) vinculados a este gimnasio.
     *
     * @return HasOne
     */
    public function configuracionPago(): HasOne
    {
        return $this->hasOne(ConfiguracionPagoGimnasio::class);
    }

    /**
     * Define la relación de uno a muchos (1 a N) con los planes de membresías.
     * 
     * Retorna todas las membresías/planes que este gimnasio ofrece a sus socios (ej. Pase Libre, Crossfit, Musculación).
     *
     * @return HasMany
     */
    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class);
    }

    /**
     * Evalúa si el gimnasio cumple con las condiciones comerciales e internas para operar en el sistema.
     * 
     * Devuelve true solo si el estado del gimnasio está en 'Aprobado' 
     * Y ADEMÁS posee al menos una suscripción activa vigente en la fecha actual.
     *
     * @return bool
     */
    public function puedeOperar(): bool
    {
        return $this->estado === EstadoGimnasio::Aprobado
            && $this->suscripcionActiva()->exists();
    }
}