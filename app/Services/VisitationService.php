<?php

namespace App\Services;

use App\Models\User;
use App\Models\Visitation;
use Illuminate\Pagination\LengthAwarePaginator;

class VisitationService
{
    public function index(User $user): LengthAwarePaginator
    {
        return $user->visitations()
            ->select([
                'id',
                'description',
                'place_id',
                'condition_id',
                'created_at'
            ])
            ->with([
                'place.placeType',
                'place.city',
                'condition',
            ])
            ->orderBy('id', 'desc')
            ->paginate(5);
    }

    public function store(User $user, array $data): Visitation
    {
        return $user->visitations()
            ->create($data)
            ->load([
                'place.placeType',
                'place.city',
                'condition',
            ]);
    }
}
