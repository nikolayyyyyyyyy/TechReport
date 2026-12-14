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
            'condition_type' => 'good'
        ]);
        Condition::create([
            'condition_type' => 'problem'
        ]);
        Condition::create([
            'condition_type' => 'need_repair'
        ]);
    }
}
