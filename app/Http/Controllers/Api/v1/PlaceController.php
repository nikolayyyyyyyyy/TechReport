<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Services\PlaceService;
use Illuminate\Http\JsonResponse;

class PlaceController extends Controller
{
    public function index(PlaceService $placeService): JsonResponse
    {
        return $placeService->index()
            ->toResourceCollection()
            ->response();
    }
}
