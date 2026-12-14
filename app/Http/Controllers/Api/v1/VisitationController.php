<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitationRequest;
use App\Http\Services\VisitationService;
use Illuminate\Http\JsonResponse;

class VisitationController extends Controller
{
    public function index(VisitationService $visitationService): JsonResponse
    {
        return $visitationService->getVisitations();
    }

    public function store(StoreVisitationRequest $request, VisitationService $visitationService): JsonResponse
    {
        return $visitationService->store($request->validated());
    }
}
