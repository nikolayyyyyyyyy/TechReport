<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Services\CityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(CityService $cityService): JsonResponse
    {
        return $cityService->index()
            ->toResourceCollection()
            ->response();
    }
}
