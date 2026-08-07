<?php

namespace App\Enums;

enum RoleSlug: string
{
    case SuperAdmin = 'super_admin';
    case AdminGimnasio = 'admin_gimnasio';
    case Socio = 'socio';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'SuperAdministrador',
            self::AdminGimnasio => 'Administrador de Gimnasio',
            self::Socio => 'Socio',
        };
    }
}
