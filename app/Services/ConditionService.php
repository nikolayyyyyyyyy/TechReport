<?php

namespace App\Services;

use App\Models\Condition;
use Illuminate\Database\Eloquent\Collection;

class ConditionService
{
    public function index(): Collection
    {
        return Condition::all();
    }
}
