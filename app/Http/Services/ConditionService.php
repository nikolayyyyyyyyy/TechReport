<?php

namespace App\Http\Services;

use App\Models\Condition;
use Illuminate\Http\JsonResponse;

class ConditionService
{
    public function getConditions(): JsonResponse
    {
        return Condition::all()->toResourceCollection()->response();
    }
}
