<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable('place_type')]
#[WithoutTimestamps]
class PlaceType extends Model
{
    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }
}
