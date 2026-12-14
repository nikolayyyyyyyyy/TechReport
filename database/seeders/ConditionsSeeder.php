<?php

namespace Database\Seeders;

use App\Models\Condition;
use Illuminate\Database\Seeder;

class ConditionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Condition::create([
            'condition_type' => 'Всичко е наред',
        ]);
        Condition::create([
            'condition_type' => 'Има проблем',
        ]);
        Condition::create([
            'condition_type' => 'Трябва поддръжка',
        ]);
    }
}
