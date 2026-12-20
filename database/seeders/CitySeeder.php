<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::create([
            'name' => "Шумен",
            'region' => 'Шумен'
        ]);
        City::create([
            'name' => "Варна",
            'region' => 'Варна'
        ]);
        City::create([
            'name' => "София",
            'region' => 'София-град'
        ]);
    }
}
