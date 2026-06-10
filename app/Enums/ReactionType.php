<?php

namespace App\Enums;

enum ReactionType: string
{
    case LIKE = 'LIKE';
    case DISLIKE = 'DISLIKE';

    public static function values(): array
    {
        return array_map(fn(self $type) => $type->value, self::cases());
    }
}
