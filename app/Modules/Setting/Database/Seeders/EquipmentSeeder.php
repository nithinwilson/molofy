<?php

namespace App\Modules\Setting\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $equipments = [
            ['de' => 'Schnorchelausrüstung', 'en' => 'Snorkels', 'it' => 'Attrezzatura snorkeling'],
            ['de' => 'Bluetooth-Audio', 'en' => 'Bluetooth Audio', 'it' => 'Audio Bluetooth'],
            ['de' => 'Schwimmwesten', 'en' => 'Life Jackets', 'it' => 'Giubbotti di salvataggio'],
            ['de' => 'Toilette', 'en' => 'Toilet', 'it' => 'Bagno'],
        ];

        foreach ($equipments as $equipment) {
            if (DB::table('equipment')->where('name->en', $equipment['en'])->exists()) {
                continue;
            }

            DB::table('equipment')->insert([
                'name' => json_encode($this->tr($equipment)),
            ]);
        }
    }
}
