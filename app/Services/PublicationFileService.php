<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PublicationFileService
{
    public function storeImage(UploadedFile $file): string
    {
        return $file->store('publications/images', 'public');
    }

    public function storeDocument(UploadedFile $file): string
    {
        return $file->store('publications/documents', 'public');
    }

    public function publicUrl(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        return Storage::disk('public')->url($value);
    }

    public function deleteStored(?string $value): void
    {
        if (!$value || filter_var($value, FILTER_VALIDATE_URL)) {
            return;
        }

        Storage::disk('public')->delete($value);
    }
}
