<?php

namespace App\Enums;

enum RegistroEstadoEnum: string
{
    case NUEVO_REGISTRO = 'nuevo registro';
    case MODIFICACION = 'modificacion';
    case RENOVACION = 'renovacion';

    public function label(): string
    {
        return match($this) {
            self::NUEVO_REGISTRO => 'Nuevo Registro',
            self::MODIFICACION => 'Modificación',
            self::RENOVACION => 'Renovación',
        };
    }
}
