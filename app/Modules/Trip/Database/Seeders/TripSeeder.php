<?php

namespace App\Modules\Trip\Database\Seeders;

use App\Modules\Boat\Models\Boat;
use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Trip\Models\Trip;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed upcoming tour date/time slots and passenger prices for each boat.
     */
    public function run(): void
    {
        $slots = [
            [
                'name' => ['de' => 'Vormittagstour', 'en' => 'Morning Tour', 'it' => 'Tour del mattino'],
                'from_time' => '10:00:00',
                'to_time' => '13:00:00',
            ],
            [
                'name' => ['de' => 'Nachmittagstour', 'en' => 'Afternoon Tour', 'it' => 'Tour del pomeriggio'],
                'from_time' => '16:00:00',
                'to_time' => '19:00:00',
            ],
        ];

        $prices = ['Adult' => 25, 'Child' => 12.5];
        $passengerCategories = PassengerCategory::query()
            ->whereIn('name->en', array_keys($prices))
            ->get()
            ->mapWithKeys(fn (PassengerCategory $category): array => [
                $category->id => $prices[$category->getTranslation('name', 'en')],
            ]);

        foreach (Boat::query()->get(['id', 'capacity']) as $boat) {
            for ($day = 1; $day <= 14; $day++) {
                $tourDate = now('Europe/Rome')->addDays($day)->toDateString();

                foreach ($slots as $slot) {
                    $trip = Trip::create([
                        'boat_id' => $boat->id,
                        'capacity' => $boat->capacity,
                        'name' => $this->tr($slot['name']),
                        'from_date' => $tourDate,
                        'to_date' => $tourDate,
                        'from_time' => $slot['from_time'],
                        'to_time' => $slot['to_time'],
                    ]);

                    $trip->passengerPrices()->createMany(
                        $passengerCategories
                            ->map(fn (float|int $price, int $categoryId): array => [
                                'passenger_category_id' => $categoryId,
                                'price' => $price,
                            ])
                            ->values()
                            ->all()
                    );
                }
            }
        }
    }
}
