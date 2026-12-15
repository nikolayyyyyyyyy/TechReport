<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Database\Eloquent\Collection;

class PlaceService
{
    public function index(): Collection
    {
        return Place::with('placeType')
            ->get();
    }
}
