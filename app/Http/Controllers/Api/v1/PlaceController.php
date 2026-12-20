<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchPlaceRequest;
use App\Services\PlaceService;
use Illuminate\Http\JsonResponse;

class PlaceController extends Controller
{
    public function index(PlaceService $placeService, SearchPlaceRequest $searchPlaceRequest): JsonResponse
    {
        return $placeService->index(
            $searchPlaceRequest->validated('city_id'),
            $searchPlaceRequest->validated('search')
        )
            ->toResourceCollection()
            ->response();
    }
}