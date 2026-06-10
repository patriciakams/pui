<?php

namespace App\Enums;

enum Role: string
{
    case ADMIN = 'ADMIN';
    case MODERATOR = 'MODERATEUR';
    case STUDENT = 'ETUDIANT';
    case TEACHER = 'ENSEIGNANT';
    case ADMINISTRATIVE = 'ADMINISTRATIF';

    public static function values(): array
    {
        return array_map(fn(self $role) => $role->value, self::cases());
    }
}
