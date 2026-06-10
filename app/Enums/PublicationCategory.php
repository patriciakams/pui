<?php

namespace App\Enums;

enum PublicationCategory: string
{
    case ANNOUNCEMENT = 'Annonce';
    case NEWS = 'Actualité';
    case EVENT = 'Événement';
    case PEDAGOGY = 'Pédagogie';
    case REGULATION = 'Règlement';

    public static function values(): array
    {
        return array_map(fn(self $category) => $category->value, self::cases());
    }
}
