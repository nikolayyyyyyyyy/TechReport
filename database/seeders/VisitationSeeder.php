<?php

namespace Database\Seeders;

use App\Models\Condition;
use App\Models\Place;
use App\Models\User;
use App\Models\Visitation;
use Illuminate\Database\Seeder;

class VisitationSeeder extends Seeder
{
    /** Approximate centres, used for fake GPS coordinates near the city. */
    private const CITY_COORDINATES = [
        'София' => [42.6977, 23.3219],
        'Пловдив' => [42.1354, 24.7453],
        'Варна' => [43.2141, 27.9147],
        'Бургас' => [42.5048, 27.4626],
        'Русе' => [43.8356, 25.9657],
        'Шумен' => [43.2706, 26.9229],
    ];

    private const DESCRIPTIONS = [
        'Всичко работи, проверени връзките.',
        'Сменен рутер.',
        'Прекъсване на интернета, рестартирано оборудване.',
        'Клиентът съобщава за бавна мрежа.',
        'Нужна е подмяна на кабел в шахтата.',
        'Повреден UPS, поръчан е нов.',
        'Профилактика на сървърното помещение.',
        'Няма достъп до помещението, клиентът не е на място.',
        null,
        null,
    ];

    public function run(): void
    {
        mt_srand(7);

        $user = User::where('employee_number', 'EMP-123456')->firstOrFail();
        $places = Place::with('city')->get();
        $conditionIds = Condition::pluck('id')->all();

        // 32 visitations over the last 60 days -> several pages of 5 in the app.
        // Dates are generated first and sorted from oldest to newest, so a bigger id
        // always means a later date (as in real use, where a visitation is saved "now").
        $dates = [];
        for ($i = 0; $i < 32; $i++) {
            $dates[] = now()
                ->subDays(mt_rand(0, 60))
                ->setTime(mt_rand(8, 18), mt_rand(0, 59));
        }
        usort($dates, fn ($a, $b) => $a <=> $b);

        foreach ($dates as $date) {
            $place = $places->random();
            $center = self::CITY_COORDINATES[$place->city->name] ?? null;

            // About 3 of 4 visitations have GPS (and only in cities we know).
            $hasGps = $center !== null && mt_rand(0, 3) > 0;

            $visitation = new Visitation([
                'description' => self::DESCRIPTIONS[array_rand(self::DESCRIPTIONS)],
                'latitude' => $hasGps ? $center[0] + mt_rand(-300, 300) / 10000 : null,
                'longitude' => $hasGps ? $center[1] + mt_rand(-300, 300) / 10000 : null,
                'place_id' => $place->id,
                'condition_id' => $conditionIds[array_rand($conditionIds)],
                'user_id' => $user->id,
            ]);

            // created_at is not fillable; set directly so the list has different dates.
            $visitation->created_at = $date;
            $visitation->updated_at = $date;
            $visitation->save();
        }
    }
}
