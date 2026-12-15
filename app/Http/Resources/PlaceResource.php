<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaceResource extends JsonResource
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
            'name' => $this->name,
            'city' => $this->city,
            'street' => $this->street,
            'postal_code' => $this->postal_code,
            'number' => $this->number,
            'contact' => $this->contact,
            'door' => $this->door,
            'floor' => $this->floor,
            'description' => $this->description,
            'place_type' => new PlaceTypeResource($this->whenLoaded('placeType')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s')
        ];
    }
}
