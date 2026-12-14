<?php
namespace App\Http\Controllers\API\v1;
use App\Http\Requests\StoreVisitationRequest;
use App\Http\Resources\VisitationCollection;
use App\Http\Services\VisitationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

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
