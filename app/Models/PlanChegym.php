<?php
// app/Models/PlanChegym.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlanChegym extends Model
{   
    use HasFactory;
    
    // Especifica explícitamente el nombre de la tabla en la base de datos vinculada a este modelo
    protected $table = 'planes_chegym';
    
    // Atributos de la tabla habilitados para asignación masiva (Mass Assignment)
    protected $fillable = ['nombre', 'slug', 'precio', 'duracion_dias', 'beneficios', 'activo'];

    // Conversiones automáticas de tipos de datos para las columnas al interactuar con la base de datos
    protected $casts = [
        'beneficios' => 'array',   // Convierte automáticamente la cadena JSON almacenada en la BD a un array nativo de PHP (y viceversa)
        'activo' => 'boolean',     // Parsea el valor de la columna (1 o 0) a un tipo booleano nativo (true/false)
    ];

    /**
     * Define la relación de uno a muchos (1 a N) con las suscripciones de los gimnasios.
     * 
     * Retorna todas las suscripciones de gimnasios (`SuscripcionGimnasio`) que han sido
     * contratadas o asociadas a este plan SaaS de Chegym.
     *
     * @return HasMany
     */
    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionGimnasio::class);
    }
}