<?php

namespace App\Modules\Trip\Database\Seeders;

use App\Modules\Boat\Models\Boat;
use App\Modules\Trip\Models\Trip;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * Seed upcoming tour date/time slots for each boat.
     */
    public function run(): void
    {
        $times = ['10:00:00', '16:00:00'];

        foreach (Boat::query()->pluck('id') as $boatId) {
            for ($day = 1; $day <= 14; $day++) {
                foreach ($times as $time) {
                    Trip::create([
                        'boat_id' => $boatId,
                        'tour_date' => now('Europe/Rome')->addDays($day)->toDateString(),
                        'time' => $time,
                    ]);
                }
            }
        }
    }
}
