<?php

namespace App\Modules\Setting\Database\Seeders;

use App\Modules\Setting\Models\BoatCancellationSetting;
use Illuminate\Database\Seeder;

class BoatCancellationSettingSeeder extends Seeder
{
    public function run(): void
    {
        BoatCancellationSetting::query()->updateOrCreate(
            [
                'scope_type' => 'global',
                'effective_to' => null,
            ],
            [
                'boat_id' => null,
                'experience_id' => null,
                'free_cancellation_hours' => 24,
                'effective_from' => '2000-01-01 00:00:00+00',
                'updated_by' => null,
            ],
        );
    }
}
