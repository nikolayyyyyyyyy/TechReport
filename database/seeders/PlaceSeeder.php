<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Place;
use App\Models\PlaceType;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /** Postal codes per city (big cities have many). Cities not listed get no places. */
    private const POSTAL_CODES = [
        'София' => ['1000', '1124', '1164', '1407', '1505', '1606', '1700', '1784'],
        'Пловдив' => ['4000', '4002', '4003', '4004'],
        'Варна' => ['9000', '9002', '9009', '9010'],
        'Бургас' => ['8000', '8001', '8008'],
        'Русе' => ['7000', '7002', '7005'],
        'Стара Загора' => ['6000', '6003'],
        'Плевен' => ['5800', '5803'],
        'Шумен' => ['9700', '9701'],
        'Добрич' => ['9300'],
        'Сливен' => ['8800'],
        'Велико Търново' => ['5000', '5003'],
        'Хасково' => ['6300'],
        'Ямбол' => ['8600'],
        'Пазарджик' => ['4400'],
        'Благоевград' => ['2700'],
        'Враца' => ['3000'],
        'Габрово' => ['5300'],
        'Видин' => ['3700'],
        'Монтана' => ['3400'],
        'Кюстендил' => ['2500'],
        'Перник' => ['2300'],
        'Търговище' => ['7700'],
        'Разград' => ['7200'],
        'Силистра' => ['7500'],
        'Ловеч' => ['5500'],
        'Кърджали' => ['6600'],
        'Смолян' => ['4700'],
    ];

    /** How many places per city. The rest get DEFAULT_PER_CITY. */
    private const PLACES_PER_CITY = [
        'София' => 25,
        'Пловдив' => 15,
        'Варна' => 15,
        'Бургас' => 10,
        'Русе' => 8,
        'Шумен' => 8,
    ];

    private const DEFAULT_PER_CITY = 5;

    private const STREETS = [
        'ул. "Васил Левски"',
        'бул. "Христо Ботев"',
        'ул. "Георги Раковски"',
        'бул. "Цар Освободител"',
        'бул. "България"',
        'ул. "Иван Вазов"',
        'ул. "Шипка"',
        'ул. "Възраждане"',
        'ул. "Христо Смирненски"',
        'бул. "Освобождение"',
        'ул. "Стефан Стамболов"',
        'ул. "Петър Берон"',
        'ул. "Любен Каравелов"',
        'ул. "Съединение"',
        'ул. "Независимост"',
        'ул. "Гурко"',
        'ул. "Алеко Константинов"',
        'бул. "Мадрид"',
    ];

    private const NAMES = [
        'Алфа', 'Орион', 'Вега', 'Сириус', 'Тракия', 'Балкан', 'Дунав', 'Родопа',
        'Пирин', 'Витоша', 'Мусала', 'Европа', 'Зора', 'Изгрев', 'Кристал', 'Стела',
        'Меркурий', 'Хоризонт', 'Олимп', 'Арена', 'Импулс', 'Прима', 'Нова', 'Делта',
        'Лотос', 'Феникс', 'Галактика', 'Сокол', 'Янтра', 'Марица',
    ];

    /** Display prefix and sample descriptions per place type. */
    private const TYPES = [
        'Офис' => [
            'prefix' => 'Офис',
            'has_floor' => true,
            'descriptions' => [
                'Офис в бизнес сграда с асансьор.',
                'Офис с охрана на входа, нужен е пропуск.',
                'Офис на последния етаж, сървърното е в мазето.',
                null,
            ],
        ],
        'Склад' => [
            'prefix' => 'Склад',
            'has_floor' => false,
            'descriptions' => [
                'Склад с рампа за товарене, вход отзад.',
                'Склад без отопление, климатикът е на покрива.',
                'Складова база, търси се портиер на бариерата.',
                null,
            ],
        ],
        'Къща' => [
            'prefix' => 'Къща',
            'has_floor' => true,
            'descriptions' => [
                'Еднофамилна къща с двор, звънецът е на портата.',
                'Къща на две нива, таблото е в гаража.',
                null,
            ],
        ],
        'Магазин' => [
            'prefix' => 'Магазин',
            'has_floor' => false,
            'descriptions' => [
                'Магазин на партера, работно време 9-19 ч.',
                'Магазин в търговски център, вход откъм паркинга.',
                'Магазин с витрина към улицата.',
                null,
            ],
        ],
    ];

    public function run(): void
    {
        // Same data on every migrate:fresh --seed.
        mt_srand(42);

        $placeTypes = PlaceType::pluck('id', 'place_type');
        $nameIndex = 0;

        foreach (self::POSTAL_CODES as $cityName => $postalCodes) {
            // first() because "Ново село" exists twice; regional centres are unique.
            $city = City::where('name', $cityName)->first();
            $count = self::PLACES_PER_CITY[$cityName] ?? self::DEFAULT_PER_CITY;

            for ($i = 0; $i < $count; $i++) {
                $typeName = array_keys(self::TYPES)[$i % count(self::TYPES)];
                $type = self::TYPES[$typeName];

                // The street changes every full round of names, so name + street + number stays unique.
                $name = self::NAMES[$nameIndex % count(self::NAMES)];
                $street = self::STREETS[($nameIndex + $i) % count(self::STREETS)];
                $nameIndex++;

                Place::create([
                    'name' => "{$type['prefix']} {$name}",
                    'street' => $street,
                    'number' => (string) mt_rand(1, 120),
                    'postal_code' => $postalCodes[array_rand($postalCodes)],
                    'contact' => '+3598' . mt_rand(7, 9) . str_pad((string) mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                    'floor' => $type['has_floor'] && mt_rand(0, 3) > 0 ? (string) mt_rand(1, 8) : null,
                    'door' => $type['has_floor'] && mt_rand(0, 2) > 0 ? (string) mt_rand(1, 40) . ['', 'А', 'Б'][mt_rand(0, 2)] : null,
                    'description' => $type['descriptions'][array_rand($type['descriptions'])],
                    'place_type_id' => $placeTypes[$typeName],
                    'city_id' => $city->id,
                ]);
            }
        }
    }
}
