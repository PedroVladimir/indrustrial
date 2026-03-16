<?php

namespace App\Enums;

enum ProyectosEnum: string
{
    case PROYECTO = 'Proyecto';
    case OPERACION = 'En Operacion';
    case AMPLIACION = 'Ampliacion';
    case DIVERSIFICACION = 'Diversificacion';

    public function label(): string
    {
        return match($this) {
            self::PROYECTO => 'Proyecto',
            self::OPERACION => 'En Operacion',
            self::AMPLIACION => 'Ampliacion',
            self::DIVERSIFICACION => 'Diversificacion',
        };
    }
}
