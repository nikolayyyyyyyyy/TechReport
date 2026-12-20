<?php

namespace App\Services;

use App\Models\City;
use Illuminate\Database\Eloquent\Collection;

class CityService
{
    public function index(): Collection
    {
        return City::orderBy('name')
            ->get();
    }
}