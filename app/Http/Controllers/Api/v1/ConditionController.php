<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Services\ConditionService;
use Illuminate\Http\JsonResponse;

class ConditionController extends Controller
{
    public function index(ConditionService $conditionService): JsonResponse
    {
        return $conditionService->index()
            ->toResourceCollection()
            ->response();
    }
}
