<?php

namespace App\Enums;

enum RoleSlug: string
{
    case Admin = 'admin';
    case Recepcionista = 'recepcionista';
    case Cliente = 'cliente';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Recepcionista => 'Recepcionista',
            self::Cliente => 'Cliente',
        };
    }
}
