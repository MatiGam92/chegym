<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Socio extends Model
{
    use HasFactory;
    
    // Atributos de la tabla habilitados para asignación masiva (Mass Assignment)
    protected $fillable = [
        'user_id', 'foto', 'documento', 'fecha_nacimiento',
        'telefono', 'direccion', 'estado', 'fecha_alta',
    ];

    // Conversiones automáticas de tipos de datos para las columnas al interactuar con la base de datos
    protected $casts = [
        'fecha_nacimiento' => 'date', // Parsea la fecha a un objeto Carbon/Date para operar con edades, cumpleaños o formatos
        'fecha_alta' => 'date',       // Parsea la fecha de alta a un objeto Carbon/Date para manipulación de fechas en PHP
    ];

    /**
     * Define la relación de pertenencia (1 a N inversa) con el usuario base.
     * 
     * Vincula el perfil del socio con su cuenta de acceso principal (`User`),
     * la cual contiene las credenciales globales (email, contraseña, etc.).
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Define la relación de uno a muchos (1 a N) con las suscripciones del socio.
     * 
     * Retorna el historial completo de suscripciones/membresías que este socio
     * ha contratado a lo largo del tiempo.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function suscripciones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SuscripcionSocio::class);
    }

    /**
     * Obtiene el registro de suscripción más reciente del socio.
     * 
     * Utiliza el método helper `latestOfMany()` para retornar una relación HasOne
     * correspondiente a la última suscripción generada (basado en la clave primaria o 'created_at').
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function suscripcionActiva(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SuscripcionSocio::class)->latestOfMany();
    }
}