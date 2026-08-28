<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\RoleSlug;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Define los campos habilitados para asignación masiva mediante el atributo PHP 8 #[Fillable]
#[Fillable(['name', 'email', 'password'])]
// Define los atributos sensibles que se ocultan al serializar el modelo (ej. JSON/API) mediante #[Hidden]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Define el casteo de atributos a tipos de datos nativos mediante un método (sintaxis Laravel 11+).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Parsea la fecha de verificación de correo a una instancia Carbon/DateTime
            'password' => 'hashed',             // Aplica hash automáticamente al password antes de guardarlo en BD
        ];
    }

    /**
     * Define la relación de pertenencia (1 a N inversa) con el modelo Role.
     * 
     * Retorna el rol que tiene asignado este usuario en el sistema.
     *
     * @return BelongsTo
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Define la relación de pertenencia (1 a N inversa) con el modelo Gimnasio.
     * 
     * Retorna el gimnasio al que pertenece o administra este usuario (null si es SuperAdmin o Socio general).
     *
     * @return BelongsTo
     */
    public function gimnasio(): BelongsTo
    {
        return $this->belongsTo(Gimnasio::class);
    }

    /**
     * Evalúa si el usuario posee un rol específico comparándolo con el enum RoleSlug.
     *
     * @param RoleSlug $slug Enum con el identificador único del rol a verificar.
     * @return bool
     */
    public function hasRole(RoleSlug $slug): bool
    {
        return $this->role->slug === $slug->value;
    }

    /**
     * Verifica si el usuario posee el rol de Super Administrador de la plataforma Chegym.
     *
     * @return bool
     */
    public function esSuperAdmin(): bool
    {
        return $this->hasRole(RoleSlug::SuperAdmin);
    }

    /**
     * Verifica si el usuario posee el rol de Administrador de un Gimnasio.
     *
     * @return bool
     */
    public function esAdminGimnasio(): bool
    {
        return $this->hasRole(RoleSlug::Admin_Gimnasio);
    }

    /**
     * Verifica si el usuario posee el rol de Socio.
     *
     * @return bool
     */
    public function esSocio(): bool
    {
        return $this->hasRole(RoleSlug::Socio);
    }

    /**
     * Define la relación de uno a uno (1 a 1) con el perfil detallado de Socio.
     * 
     * Retorna los datos específicos de cliente/socio asociados a esta cuenta de usuario.
     *
     * @return HasOne
     */
    public function socio(): HasOne
    {
        return $this->hasOne(Socio::class);
    }
}