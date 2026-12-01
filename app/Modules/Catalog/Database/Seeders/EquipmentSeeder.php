<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\Equipment;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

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
            Equipment::updateOrCreate(
                ['name->en' => $equipment['en']],
                ['name' => $this->tr($equipment)]
            );
        }
    }
}
