<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OfficialInformationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [

            'id' => $this->id,

            'title' => $this->title,

            'content' => $this->content,

            'image' => $this->image
                ? asset('storage/'.$this->image)
                : null,

            'source' => $this->source,

            'validation_date' => $this->validation_date?->toISOString(),

            'validator' => new UserResource($this->whenLoaded('validator')),

            'created_at' => $this->created_at?->toISOString(),

        ];
    }
}