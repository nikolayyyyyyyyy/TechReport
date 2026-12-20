<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\DateFormat;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'street',
    'number',
    'postal_code',
    'contact',
    'door',
    'floor',
    'description',
    'place_type_id',
    'city_id'
])]
#[DateFormat('Y-m-d H:i:s')]
class Place extends Model
{
    use SoftDeletes;
    public function visitations(): HasMany
    {
        return $this->hasMany(Visitation::class);
    }

    public function placeType(): BelongsTo
    {
        return $this->belongsTo(PlaceType::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

}
