<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // Atributos de la tabla habilitados para asignación masiva (Mass Assignment)
    protected $fillable = ['nombre', 'slug'];

    /**
     * Define la relación de uno a muchos (1 a N) con el modelo User.
     * 
     * Retorna todos los usuarios que tienen asignado este rol específico dentro del sistema
     * (asumiendo que la tabla 'users' posee la clave foránea 'role_id').
     *
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}