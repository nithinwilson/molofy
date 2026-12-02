<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\PassengerCategory;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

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
            PassengerCategory::updateOrCreate(
                ['name->en' => $passengerCategory['names']['en']],
                [
                    'name' => $this->tr($passengerCategory['names']),
                    'from_age' => $passengerCategory['from_age'],
                    'to_age' => $passengerCategory['to_age'],
                ]
            );
        }
    }
}
