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
            'name' => 'Barreto',
            'street' => 'ул. "Васил Левски"',
            'number' => '14',
            'postal_code' => '9700',
            'contact' => '+3591234567891',
            'floor' => '3',
            'door' => '14A',
            'description' => 'Офис на третия етаж в сграда с асансьор.',
            'place_type_id' => 1,
            'city_id' => 1
        ]);

        Place::create([
            'name' => 'Colloseum',
            'street' => 'ул. "Петър Берон"',
            'number' => '3',
            'postal_code' => '9700',
            'contact' => '+3598723450913',
            'description' => 'Склад на първия етаж в сграда без асансьор.',
            'place_type_id' => 2,
            'city_id' => 1
        ]);

        Place::create([
            'name' => 'Mega Dance',
            'street' => 'ул. "Христо Ботев"',
            'number' => '7',
            'postal_code' => '9000',
            'contact' => '+3591234467221',
            'floor' => '2',
            'door' => '7B',
            'description' => 'Жилищна сграда на втория етаж с асансьор.',
            'place_type_id' => 3,
            'city_id' => 2
        ]);

        Place::create([
            'name' => 'Arizona',
            'street' => 'ул. "Съединение"',
            'number' => '5',
            'postal_code' => '1000',
            'contact' => '+3591334477891',
            'description' => 'Магазин на първия етаж в търговска сграда.',
            'place_type_id' => 4,
            'city_id' => 3
        ]);
    }
}
