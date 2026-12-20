<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Regional centres of Bulgaria. "Ново село" twice shows that
     * the same name can exist in different regions (unique is name + region).
     */
    public const CITIES = [
        ['name' => 'София', 'region' => 'София-град'],
        ['name' => 'Пловдив', 'region' => 'Пловдив'],
        ['name' => 'Варна', 'region' => 'Варна'],
        ['name' => 'Бургас', 'region' => 'Бургас'],
        ['name' => 'Русе', 'region' => 'Русе'],
        ['name' => 'Стара Загора', 'region' => 'Стара Загора'],
        ['name' => 'Плевен', 'region' => 'Плевен'],
        ['name' => 'Шумен', 'region' => 'Шумен'],
        ['name' => 'Добрич', 'region' => 'Добрич'],
        ['name' => 'Сливен', 'region' => 'Сливен'],
        ['name' => 'Велико Търново', 'region' => 'Велико Търново'],
        ['name' => 'Хасково', 'region' => 'Хасково'],
        ['name' => 'Ямбол', 'region' => 'Ямбол'],
        ['name' => 'Пазарджик', 'region' => 'Пазарджик'],
        ['name' => 'Благоевград', 'region' => 'Благоевград'],
        ['name' => 'Враца', 'region' => 'Враца'],
        ['name' => 'Габрово', 'region' => 'Габрово'],
        ['name' => 'Видин', 'region' => 'Видин'],
        ['name' => 'Монтана', 'region' => 'Монтана'],
        ['name' => 'Кюстендил', 'region' => 'Кюстендил'],
        ['name' => 'Перник', 'region' => 'Перник'],
        ['name' => 'Търговище', 'region' => 'Търговище'],
        ['name' => 'Разград', 'region' => 'Разград'],
        ['name' => 'Силистра', 'region' => 'Силистра'],
        ['name' => 'Ловеч', 'region' => 'Ловеч'],
        ['name' => 'Кърджали', 'region' => 'Кърджали'],
        ['name' => 'Смолян', 'region' => 'Смолян'],
        ['name' => 'Ново село', 'region' => 'Видин'],
        ['name' => 'Ново село', 'region' => 'Велико Търново'],
    ];

    public function run(): void
    {
        foreach (self::CITIES as $city) {
            City::create($city);
        }
    }
}
