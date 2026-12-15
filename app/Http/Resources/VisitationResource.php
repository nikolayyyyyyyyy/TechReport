<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'place' => new PlaceResource(
                $this->whenLoaded('place')
            ),
            'condition' => new ConditionResource(
                $this->whenLoaded('condition')
            ),
            'created_at' => $this->created_at->format('Y-m-d H:i:s')
        ];
    }
}
