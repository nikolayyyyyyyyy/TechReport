<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Place::create([
            'place_type_id' => 1,
            'name' => 'Първо име',
            'city' => 'Шумен',
            'street' => 'ул. "Васил Левски"',
            'postal_code' => '9700',
            'number' => '14',
            'contact' => '+3591234567891',
            'floor' => '3',
            'door' => '14A',
            'description' => 'Офис на третия етаж в сграда с асансьор.',
        ]);

        Place::create([
            'place_type_id' => 2,
            'name' => 'Второ име',
            'city' => 'Шумен',
            'street' => 'ул. "Петър Берон"',
            'postal_code' => '9700',
            'number' => '3',
            'contact' => '+3598723450913',
            'description' => 'Склад на първия етаж в сграда без асансьор.',
        ]);

        Place::create([
            'place_type_id' => 3,
            'city' => 'Шумен',
            'name' => 'Трето име',
            'street' => 'ул. "Христо Ботев"',
            'postal_code' => '9700',
            'number' => '7',
            'contact' => '+3591234467221',
            'floor' => '2',
            'door' => '7B',
            'description' => 'Жилищна сграда на втория етаж с асансьор.',
        ]);

        Place::create([
            'place_type_id' => 4,
            'city' => 'Шумен',
            'name' => 'Четвърто име',
            'street' => 'ул. "Съединение"',
            'postal_code' => '9700',
            'number' => '5',
            'contact' => '+3591334477891',
            'description' => 'Магазин на първия етаж в търговска сграда.',
        ]);
    }
}
