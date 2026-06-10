<?php

namespace App\Http\Requests;

use App\Enums\IaStatus;
use App\Enums\PublicationCategory;
use Illuminate\Foundation\Http\FormRequest;

class PublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
            'category' => ['required', 'string', 'in:'.implode(',', PublicationCategory::values())],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
            'document_pdf' => ['nullable', 'string', 'max:500'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'ai_status' => ['nullable', 'string', 'in:'.implode(',', IaStatus::values())],
            'status' => ['nullable', 'string', 'max:40'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'image_file.image' => 'Le fichier image doit être une image valide.',
            'image_file.max' => 'L\'image ne doit pas dépasser 5 Mo.',
            'document_file.mimes' => 'Le document doit être au format PDF, DOC ou DOCX.',
            'document_file.max' => 'Le document ne doit pas dépasser 10 Mo.',
        ];
    }
}
