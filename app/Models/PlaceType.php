<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('place_type')]
#[WithoutTimestamps]
class PlaceType extends Model
{
    use SoftDeletes;
    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }
}
