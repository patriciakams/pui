<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AIReportResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'publication' => new PublicationResource($this->whenLoaded('publication')),
            'score' => $this->score,
            'decision' => $this->decision,
            'justification' => $this->justification,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
