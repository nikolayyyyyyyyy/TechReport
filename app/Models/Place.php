<?php

namespace App\Models;

use App\Enums\PlaceType;
use Illuminate\Database\Eloquent\Attributes\DateFormat;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'place_type',
    'city',
    'street',
    'postal_code',
    'number',
    'contact',
    'door',
    'floor',
    'description'
])]
#[DateFormat('Y-m-d H:i:s')]
class Place extends Model
{
    public function casts(): array
    {
        return [
            'place_type' => PlaceType::class
        ];
    }

    public function visitations(): HasMany
    {
        return $this->hasMany(Visitation::class);
    }
}
