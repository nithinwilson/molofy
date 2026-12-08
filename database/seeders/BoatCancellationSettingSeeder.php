<?php

namespace Database\Seeders;

use App\Modules\Experience\Models\BoatCancellationSetting;
use Illuminate\Database\Seeder;

class BoatCancellationSettingSeeder extends Seeder
{
    public function run(): void
    {
        BoatCancellationSetting::query()->updateOrCreate(
            ['effective_to' => null],
            [
                'free_cancellation_hours' => 24,
                'effective_from' => '2000-01-01 00:00:00+00',
                'updated_by' => null,
            ],
        );
    }
}
