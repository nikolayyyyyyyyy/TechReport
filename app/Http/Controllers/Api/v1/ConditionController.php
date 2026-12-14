<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Services\ConditionService;
use Illuminate\Http\JsonResponse;

class ConditionController extends Controller
{
    public function index(ConditionService $conditionService): JsonResponse
    {
        return $conditionService->getConditions();
    }
}
