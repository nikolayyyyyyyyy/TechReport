<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('condition_type')]
#[WithoutTimestamps]
class Condition extends Model
{
    use SoftDeletes;
    public function visitations(): HasMany
    {
        return $this->hasMany(Visitation::class);
    }
}
