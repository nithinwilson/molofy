<?php

namespace App\Modules\Experience\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperiencePassengerPriceSeeder extends Seeder
{
    /**
     * Seed a price per experience, passenger category and season derived from the boat base price.
     */
    public function run(): void
    {
        $seasonMultipliers = [
            'Standard Season' => 1.0,
            'Winter Low Season' => 0.8,
            'Summer High Season' => 1.3,
        ];

        $categoryMultipliers = [
            'Adult' => 1.0,
            'Child' => 0.5,
        ];

        $experiences = DB::table('experiences')
            ->join('boats', 'boats.id', '=', 'experiences.boat_id')
            ->get(['experiences.id', 'boats.base_price']);

        foreach ($experiences as $experience) {
            foreach ($seasonMultipliers as $seasonName => $seasonMultiplier) {
                foreach ($categoryMultipliers as $categoryName => $categoryMultiplier) {
                    $price = [
                        'experience_id' => $experience->id,
                        'passenger_category_id' => DB::table('passenger_categories')->where('name->en', $categoryName)->value('id'),
                        'season_id' => DB::table('seasons')->where('name->en', $seasonName)->value('id'),
                    ];

                    if (DB::table('experience_passenger_prices')->where($price)->exists()) {
                        continue;
                    }

                    DB::table('experience_passenger_prices')->insert($price + [
                        'price' => round($experience->base_price * $seasonMultiplier * $categoryMultiplier, 2),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
