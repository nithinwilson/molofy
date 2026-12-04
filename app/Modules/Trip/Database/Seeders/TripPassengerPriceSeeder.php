<?php

namespace App\Modules\Trip\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripPassengerPriceSeeder extends Seeder
{
    /**
     * Seed a price per trip, passenger category and season derived from the boat base price.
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

        $trips = DB::table('trips')
            ->join('boats', 'boats.id', '=', 'trips.boat_id')
            ->get(['trips.id', 'boats.base_price']);

        foreach ($trips as $trip) {
            foreach ($seasonMultipliers as $seasonName => $seasonMultiplier) {
                foreach ($categoryMultipliers as $categoryName => $categoryMultiplier) {
                    $price = [
                        'trip_id' => $trip->id,
                        'passenger_category_id' => DB::table('passenger_categories')->where('name->en', $categoryName)->value('id'),
                        'season_id' => DB::table('seasons')->where('name->en', $seasonName)->value('id'),
                    ];

                    if (DB::table('trip_passenger_prices')->where($price)->exists()) {
                        continue;
                    }

                    DB::table('trip_passenger_prices')->insert($price + [
                        'price' => round($trip->base_price * $seasonMultiplier * $categoryMultiplier, 2),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
