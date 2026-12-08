<?php

namespace App\Modules\Boat\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BoatSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed sample boats with translated fields and catalog relations.
     */
    public function run(): void
    {
        $boats = [
            [
                'provider' => 'Adriatica Cruises S.r.l.',
                'skipper_email' => 'skipper.adriatica@example.com',
                'name' => [
                    'de' => 'MS Adriatica',
                    'en' => 'MS Adriatica',
                    'it' => 'MS Adriatica',
                ],
                'description' => [
                    'de' => 'Klassische Sightseeing-Kreuzfahrt durch die Lagune von Venedig.',
                    'en' => 'Classic sightseeing cruise through the Venetian lagoon.',
                    'it' => 'Classica crociera panoramica nella laguna di Venezia.',
                ],
                'type' => 'Passenger Ship',
                'pets_allowed' => false,
                'languages_onboard' => ['de', 'en', 'it'],
                'equipment' => ['Bluetooth Audio', 'Life Jackets', 'Toilet'],
                'capacity' => 30,
                'base_price' => 45,
                'home_port' => 'Venice',
                'deposit' => 10,
            ],
            [
                'provider' => 'Garda Boat Charter',
                'skipper_email' => 'skipper.garda@example.com',
                'name' => [
                    'de' => 'Sea Breeze',
                    'en' => 'Sea Breeze',
                    'it' => 'Sea Breeze',
                ],
                'description' => [
                    'de' => 'Private Motoryacht-Tour auf dem Gardasee mit Bademöglichkeit.',
                    'en' => 'Private motor yacht tour on Lake Garda with swimming stops.',
                    'it' => 'Tour privato in yacht a motore sul Lago di Garda con soste per il bagno.',
                ],
                'type' => 'Motor Yacht',
                'pets_allowed' => true,
                'languages_onboard' => ['de', 'en'],
                'equipment' => ['Snorkels', 'Bluetooth Audio', 'Life Jackets'],
                'capacity' => 20,
                'base_price' => 90,
                'home_port' => 'Bardolino',
                'deposit' => 20,
            ],
            [
                'provider' => 'Costiera Sailing',
                'skipper_email' => 'skipper.costiera@example.com',
                'name' => [
                    'de' => 'Bella Vela',
                    'en' => 'Bella Vela',
                    'it' => 'Bella Vela',
                ],
                'description' => [
                    'de' => 'Segelerlebnis entlang der Amalfiküste bei Sonnenuntergang.',
                    'en' => 'Sailing experience along the Amalfi Coast at sunset.',
                    'it' => 'Esperienza di vela lungo la Costiera Amalfitana al tramonto.',
                ],
                'type' => 'Sailboat',
                'pets_allowed' => false,
                'languages_onboard' => ['en', 'it'],
                'equipment' => ['Snorkels', 'Life Jackets'],
                'capacity' => 10,
                'base_price' => 120,
                'home_port' => 'Amalfi',
                'deposit' => 20,
            ],
        ];

        foreach ($boats as $boatData) {
            if (DB::table('boats')->where('name->en', $boatData['name']['en'])->exists()) {
                continue;
            }

            $skipperId = DB::table('users')->where('email', $boatData['skipper_email'])->value('id');

            if ($skipperId === null) {
                throw new RuntimeException("Skipper user [{$boatData['skipper_email']}] must be seeded before boats.");
            }

            $boatId = DB::table('boats')->insertGetId([
                'provider_id' => DB::table('providers')->where('name->en', $boatData['provider'])->value('id'),
                'skipper_id' => $skipperId,
                'boat_type_id' => DB::table('boat_types')->where('name->en', $boatData['type'])->value('id'),
                'name' => json_encode($this->tr($boatData['name'])),
                'description' => json_encode($this->tr($boatData['description'])),
                'capacity' => $boatData['capacity'],
                'languages_onboard' => json_encode($this->filterConfiguredLocales($boatData['languages_onboard'])),
                'pets_allowed' => $boatData['pets_allowed'],
                'home_port' => $boatData['home_port'],
                'base_price' => $boatData['base_price'],
                'deposit' => $boatData['deposit'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($boatData['equipment'] as $equipmentName) {
                DB::table('boat_equipment')->insert([
                    'boat_id' => $boatId,
                    'equipment_id' => DB::table('equipment')->where('name->en', $equipmentName)->value('id'),
                ]);
            }
        }
    }

    /**
     * Keep only locale codes that exist in localization config.
     *
     * @param  list<string>  $locales
     * @return list<string>
     */
    private function filterConfiguredLocales(array $locales): array
    {
        $supported = $this->locales();

        return array_values(array_filter(
            $locales,
            fn (string $locale): bool => in_array($locale, $supported, true)
        ));
    }
}
