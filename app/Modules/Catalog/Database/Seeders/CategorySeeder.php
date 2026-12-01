<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\Category;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $categories = [
            ['de' => 'Rundfahrt', 'en' => 'Sightseeing Cruise', 'it' => 'Crociera panoramica'],
            ['de' => 'Private Tour', 'en' => 'Private Tour', 'it' => 'Tour privato'],
            ['de' => 'Segeln', 'en' => 'Sailing', 'it' => 'Vela'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name->en' => $category['en']],
                ['name' => $this->tr($category)]
            );
        }
    }
}
