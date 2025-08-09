<?php

namespace App\Enums;

enum TransactionTypeEnum: string
{
    case In = 'In';
    case Out = 'Out';

    /**
     * Get all enum values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
