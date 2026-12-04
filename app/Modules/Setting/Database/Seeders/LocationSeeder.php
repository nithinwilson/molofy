<?php

namespace App\Modules\Setting\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $locations = [
            [
                'name' => ['de' => 'Venedig', 'en' => 'Venice', 'it' => 'Venezia'],
                'port_berth' => [
                    'de' => 'San Marco Pier, Liegeplatz 3',
                    'en' => 'San Marco Pier, Berth 3',
                    'it' => 'Molo San Marco, Ormeggio 3',
                ],
                'latitude' => 45.4342000,
                'longitude' => 12.3385000,
            ],
            [
                'name' => ['de' => 'Gardasee', 'en' => 'Lake Garda', 'it' => 'Lago di Garda'],
                'port_berth' => [
                    'de' => 'Hafen Bardolino, Steg B',
                    'en' => 'Bardolino Harbour, Pier B',
                    'it' => 'Porto di Bardolino, Molo B',
                ],
                'latitude' => 45.5468000,
                'longitude' => 10.7219000,
            ],
            [
                'name' => ['de' => 'Amalfiküste', 'en' => 'Amalfi Coast', 'it' => 'Costiera Amalfitana'],
                'port_berth' => [
                    'de' => 'Marina di Amalfi, Dock 1',
                    'en' => 'Marina di Amalfi, Dock 1',
                    'it' => 'Marina di Amalfi, Molo 1',
                ],
                'latitude' => 40.6340000,
                'longitude' => 14.6026000,
            ],
        ];

        foreach ($locations as $location) {
            if (DB::table('locations')->where('name->en', $location['name']['en'])->exists()) {
                continue;
            }

            DB::table('locations')->insert([
                'name' => json_encode($this->tr($location['name'])),
                'port_berth' => json_encode($this->tr($location['port_berth'])),
                'latitude' => $location['latitude'],
                'longitude' => $location['longitude'],
            ]);
        }
    }
}
