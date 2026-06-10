<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'publication_id' => $this->publication_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'content' => $this->content,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
