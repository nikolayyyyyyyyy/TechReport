<?php

namespace Database\Seeders;

use App\Enums\ConditionType;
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
            'condition_type' => ConditionType::Good->value
        ]);
        Condition::create([
            'condition_type' => ConditionType::Problem->value
        ]);
        Condition::create([
            'condition_type' => ConditionType::NeedRepair->value
        ]);
    }
}
