<?php

namespace App\Http\Services;

use App\Models\Place;
use Illuminate\Http\JsonResponse;

class PlaceService
{
    public function getPlaces(): JsonResponse
    {
        return Place::with('placeType')
            ->get()
            ->toResourceCollection()
            ->response();
    }
}
