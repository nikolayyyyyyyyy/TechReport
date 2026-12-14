<?php
namespace App\Http\Controllers\API\v1;
use App\Services\VisitationService;
use App\Http\Controllers\Controller;

class VisitationController extends Controller
{
    public function __construct(VisitationService $visitationService)
    {
        // Constructor logic can be added here if needed
    }
}
