<?php

namespace App\Enums;

enum NotificationType: string
{
    case PUBLICATION_APPROVED = 'publication_validée';
    case PUBLICATION_REJECTED = 'publication_rejetée';
    case COMMENT_RECEIVED = 'commentaire_reçu';
    case IA_DECISION = 'décision_ia';

    public static function values(): array
    {
        return array_map(fn(self $type) => $type->value, self::cases());
    }
}
