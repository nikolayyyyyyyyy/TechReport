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
            ->with([
                'place.placeType',
                'condition',
            ])
            ->latest()
            ->paginate(10);
    }

    public function store(User $user, array $data): Visitation
    {
        return $user->visitations()
            ->create($data)
            ->load([
                'place.placeType',
                'condition',
            ]);
    }
}
