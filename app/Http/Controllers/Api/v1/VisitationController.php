<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitationRequest;
use App\Models\Visitation;
use App\Services\VisitationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitationController extends Controller
{
    public function __construct(
        private readonly VisitationService $visitationService
    ) {
        $this->authorizeResource(Visitation::class);
    }

    public function index(Request $request): JsonResponse
    {
        return $this->visitationService
            ->index($request->user())
            ->toResourceCollection()
            ->response();
    }

    public function store(StoreVisitationRequest $request): JsonResponse
    {
        return $this->visitationService
            ->store($request->user(), $request->validated())
            ->toResource()
            ->response()
            ->setStatusCode(201);
    }
}
