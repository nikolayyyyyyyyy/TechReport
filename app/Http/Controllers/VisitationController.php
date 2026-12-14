<?php

namespace App\Http\Controllers;

use App\Services\VisitationService;
use Illuminate\Http\Request;

class VisitationController extends Controller
{
    public function __construct(VisitationService $visitationService)
    {
        // Constructor logic can be added here if needed
    }
}
