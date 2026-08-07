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

    protected $casts = [
        'redes_sociales' => 'array',
        'estado' => EstadoGimnasio::class,
    ];

    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionGimnasio::class);
    }

    public function suscripcionActiva(): HasOne
    {
        return $this->hasOne(SuscripcionSocio::class)
            ->where('estado', EstadoSuscripcion::Activa->value)
            ->whereDate('fecha_inicio', '<=', today())
            ->whereDate('fecha_vencimiento', '>=', today());
    }

    public function configuracionPago(): HasOne
    {
        return $this->hasOne(ConfiguracionPagoGimnasio::class);
    }

    public function membresias(): HasMany
    {
        return $this->hasMany(Membresia::class);
    }

    public function puedeOperar(): bool
    {
        return $this->estado === EstadoGimnasio::Aprobado
            && $this->suscripcionActiva()->exists();
    }
}