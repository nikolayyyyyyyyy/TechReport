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
        PlaceType::create(['place_type' => 'Офис']);
        PlaceType::create(['place_type' => 'Склад']);
        PlaceType::create(['place_type' => 'Къща']);
        PlaceType::create(['place_type' => 'Магазин']);
    }
}
