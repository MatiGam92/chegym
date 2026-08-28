<?php
// app/Models/Membresia.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Membresia extends Model
{
    use HasFactory;
    
    // Atributos de la tabla que se pueden asignar masivamente (Mass Assignment)
    protected $fillable = ['gimnasio_id', 'nombre', 'precio', 'duracion_dias', 'beneficios', 'activo'];

    // Conversiones automáticas de tipos de datos para las columnas al leer o escribir en la base de datos
    protected $casts = [
        'beneficios' => 'array',   // Convierte automáticamente el JSON almacenado en la BD a un array asociativo de PHP (y viceversa)
        'activo' => 'boolean',     // Transforma el valor numérico (1 o 0) de la BD a un tipo booleano nativo (true/false)
    ];

    /**
     * Define la relación de pertenencia (1 a N inversa) con el modelo Gimnasio.
     * 
     * Retorna el gimnasio al cual pertenece este plan o tipo de membresía.
     *
     * @return BelongsTo
     */
    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }

    /**
     * Define la relación de uno a muchos (1 a N) con las suscripciones de los socios.
     * 
     * Obtiene el listado de todas las suscripciones de socios que han sido contratadas
     * bajo esta membresía específica.
     *
     * @return HasMany
     */
    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionSocio::class);
    }
}