<?php

namespace App\Http\Services;

use App\Http\Requests\StoreVisitationRequest;
use App\Models\Visitation;
use Illuminate\Http\JsonResponse;

class VisitationService
{
    public function store(array $data): JsonResponse
    {
        return response()->json(
            Visitation::create($data)->toResource(),
            201
        );
    }
}