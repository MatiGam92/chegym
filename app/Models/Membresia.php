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
    
    protected $fillable = ['gimnasio_id', 'nombre', 'precio', 'duracion_dias', 'beneficios', 'activo'];

    protected $casts = [
        'beneficios' => 'array',
        'activo' => 'boolean',
    ];

    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }

    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionSocio::class);
    }
}