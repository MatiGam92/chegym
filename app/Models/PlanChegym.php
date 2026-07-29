<?php
// app/Models/PlanChegym.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlanChegym extends Model
{  
    use HasFactory;
    
    protected $table = 'planes_chegym';
    
    protected $fillable = ['nombre', 'slug', 'precio', 'duracion_dias', 'beneficios', 'activo'];

    protected $casts = [
        'beneficios' => 'array',
        'activo' => 'boolean',
    ];

    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionGimnasio::class);
    }
}