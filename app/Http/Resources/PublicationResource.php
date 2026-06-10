<?php

namespace App\Http\Resources;

use App\Services\PublicationFileService;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicationResource extends JsonResource
{
    public function toArray($request): array
    {
        $files = app(PublicationFileService::class);

        return [
            'id' => $this->id,
            'author' => new UserResource($this->whenLoaded('author')),
            'title' => $this->title,
            'content' => $this->content,
            'category' => $this->category,
            'image' => $files->publicUrl($this->image),
            'document_pdf' => $files->publicUrl($this->document_pdf),
            'ai_status' => $this->ai_status,
            'status' => $this->status,
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'comments_count' => $this->when(isset($this->comments), $this->comments->count()),
            'likes' => $this->whenLoaded('reactions', fn() => $this->reactions->where('type', 'LIKE')->count()),
            'dislikes' => $this->whenLoaded('reactions', fn() => $this->reactions->where('type', 'DISLIKE')->count()),
        ];
    }
}
