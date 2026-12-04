<?php

namespace App\Modules\Setting\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $settings = [
            [
                'key' => 'deposit',
                'name' => ['de' => 'Deposit Settings', 'en' => 'Deposit Settings', 'it' => 'Deposit Settings'],
                'value' => 20,
                'unit' => 'percentage',
            ],
            [
                'key' => 'cancellation',
                'name' => ['de' => 'Cancellation Settings', 'en' => 'Cancellation Settings', 'it' => 'Cancellation Settings'],
                'value' => 24,
                'unit' => 'hours',
            ],
        ];

        foreach ($settings as $setting) {
            if (DB::table('settings')->where('key', $setting['key'])->exists()) {
                continue;
            }

            DB::table('settings')->insert([
                ...$setting,
                'name' => json_encode($this->tr($setting['name'])),
            ]);
        }
    }
}
