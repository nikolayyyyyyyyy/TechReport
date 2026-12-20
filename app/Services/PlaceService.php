<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PlaceService
{
    public function index(?int $cityId, ?string $search): LengthAwarePaginator
    {
        return Place::with(['placeType', 'city'])
            ->when($cityId, fn($query) => $query->where('city_id', $cityId))
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('street', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();
    }
}
