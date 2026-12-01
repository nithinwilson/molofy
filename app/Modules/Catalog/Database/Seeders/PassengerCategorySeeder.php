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
            ['de' => 'Erwachsene', 'en' => 'Adult', 'it' => 'Adulto'],
            ['de' => 'Kinder', 'en' => 'Child', 'it' => 'Bambino'],
        ];

        foreach ($passengerCategories as $passengerCategory) {
            PassengerCategory::updateOrCreate(
                ['name->en' => $passengerCategory['en']],
                ['name' => $this->tr($passengerCategory)]
            );
        }
    }
}
