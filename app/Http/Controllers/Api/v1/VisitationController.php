<?php
namespace App\Http\Controllers\API\v1;
use App\Http\Requests\StoreVisitationRequest;
use App\Http\Services\VisitationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class VisitationController extends Controller
{
    public function store(StoreVisitationRequest $request, VisitationService $visitationService): JsonResponse
    {
        return $visitationService->store($request->validated());
    }
}
