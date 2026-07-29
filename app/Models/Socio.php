<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Socio extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 'foto', 'documento', 'fecha_nacimiento',
        'telefono', 'direccion', 'estado', 'fecha_alta',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_alta' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function suscripciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SuscripcionSocio::class);
    }

    public function suscripcionActiva(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SuscripcionSocio::class)->latestOfMany();
    }
}