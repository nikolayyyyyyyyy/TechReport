<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Database\Eloquent\Collection;

class PlaceService
{
    /** All places in the given city (a city has few places, no pagination needed). */
    public function index(int $cityId): Collection
    {
        return Place::with(['placeType', 'city'])
            ->where('city_id', $cityId)
            ->orderBy('name')
            ->get();
    }
}
