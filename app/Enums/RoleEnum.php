<?php

namespace App\Enums;

enum RoleEnum: string
{
    case Admin = 'Admin';
    case Operator = 'Operator';

    /**
     * Get all enum values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
