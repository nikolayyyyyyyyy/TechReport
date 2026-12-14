<?php

namespace App\Http\Services;

use App\Models\Visitation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class VisitationService
{
    public function getVisitations(): JsonResponse
    {
        return Visitation::with([
            'place',
            'user',
            'condition'
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->toResourceCollection()
            ->response();
    }

    public function store(array $data): JsonResponse
    {
        $data['user_id'] = Auth::id();

        return Visitation::create($data)
            ->load(['place', 'user', 'condition'])
            ->toResource()
            ->response()
            ->setStatusCode(201);
    }
}