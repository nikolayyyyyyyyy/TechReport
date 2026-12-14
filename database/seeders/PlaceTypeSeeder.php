<?php

namespace Database\Seeders;

use App\Models\PlaceType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlaceType::create(['place_type' => 'office']);
        PlaceType::create(['place_type' => 'warehouse']);
        PlaceType::create(['place_type' => 'house']);
        PlaceType::create(['place_type' => 'store']);
    }
}
