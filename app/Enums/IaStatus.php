<?php

namespace App\Enums;

enum IaStatus: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case CONFIRMEE = 'CONFIRMEE';
    case NON_CONFIRMEE = 'NON_CONFIRMEE';
    case FAUSSE_INFO = 'FAUSSE_INFO';
    case HORS_CAMPUS = 'HORS_CAMPUS';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }
}
