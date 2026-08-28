<?php

namespace App\Enums;

/**
 * Define los identificadores técnicos (slugs) de los roles en la plataforma.
 * 
 * Utilizado para el control de acceso basado en roles (RBAC), autorizaciones mediante
 * Políticas/Gates de Laravel y la lógica de redirección y permisos según el perfil del usuario.
 */
enum RoleSlug: string
{
    /** Administrador general de Chegym con acceso global a todo el ecosistema SaaS */
    case SuperAdmin = 'super_admin';

    /** Administrador o dueño de un gimnasio específico (gestión B2B/inquilino) */
    case AdminGimnasio = 'admin_gimnasio';

    /** Socio o cliente final del gimnasio (perfil B2C) */
    case Socio = 'socio';

    /**
     * Retorna el nombre o etiqueta legible correspondiente al rol para la interfaz de usuario.
     *
     * @return string Texto representativo del rol formateado para la UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'SuperAdministrador',
            self::AdminGimnasio => 'Administrador de Gimnasio',
            self::Socio => 'Socio',
        };
    }
}