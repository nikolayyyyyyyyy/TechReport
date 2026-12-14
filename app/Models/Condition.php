<?php

namespace App\Models;

use App\Enums\ConditionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable('condition_type')]
#[WithoutTimestamps]
class Condition extends Model
{
    public function casts(): array
    {
        return [
            'condition_type' => ConditionType::class
        ];
    }

    public function visitations(): HasMany
    {
        return $this->hasMany(Visitation::class);
    }
}
