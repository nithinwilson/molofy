<?php

namespace App\Modules\Setting\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PassengerCategorySeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $passengerCategories = [
            ['names' => ['de' => 'Erwachsene', 'en' => 'Adult', 'it' => 'Adulto'], 'from_age' => 13, 'to_age' => null],
            ['names' => ['de' => 'Kinder', 'en' => 'Child', 'it' => 'Bambino'], 'from_age' => 0, 'to_age' => 12],
        ];

        foreach ($passengerCategories as $passengerCategory) {
            if (DB::table('passenger_categories')->where('name->en', $passengerCategory['names']['en'])->exists()) {
                continue;
            }

            DB::table('passenger_categories')->insert([
                'name' => json_encode($this->tr($passengerCategory['names'])),
                'from_age' => $passengerCategory['from_age'],
                'to_age' => $passengerCategory['to_age'],
            ]);
        }
    }
}
