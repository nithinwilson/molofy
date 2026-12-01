<?php

namespace App\Modules\Boat\Database\Seeders;

use App\Modules\Boat\Models\Boat;
use Database\Seeders\Concerns\SeedsTranslations;
use App\Modules\Catalog\Models\BoatType;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Equipment;
use App\Modules\Catalog\Models\Experience;
use App\Modules\Provider\Models\Provider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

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
                'category' => 'Sightseeing Cruise',
                'type' => 'Passenger Ship',
                'pets_allowed' => false,
                'experiences' => ['Sightseeing', 'Aperitivo on Board'],
                'languages_onboard' => ['de', 'en', 'it'],
                'equipment' => ['Bluetooth Audio', 'Life Jackets', 'Toilet'],
                'capacity' => '30',
            ],
            [
                'provider' => 'Garda Boat Charter',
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
                'category' => 'Private Tour',
                'type' => 'Motor Yacht',
                'pets_allowed' => true,
                'experiences' => ['Swimming & Snorkeling', 'Sunset Trip'],
                'languages_onboard' => ['de', 'en'],
                'equipment' => ['Snorkels', 'Bluetooth Audio', 'Life Jackets'],
                'capacity' => '20',
            ],
            [
                'provider' => 'Costiera Sailing',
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
                'category' => 'Sailing',
                'type' => 'Sailboat',
                'pets_allowed' => false,
                'experiences' => ['Sunset Trip', 'Swimming & Snorkeling'],
                'languages_onboard' => ['en', 'it'],
                'equipment' => ['Snorkels', 'Life Jackets'],
                'capacity' => '10',
            ],
        ];

        foreach ($boats as $boatData) {
            $boat = Boat::create([
                'provider_id' => Provider::where('name->en', $boatData['provider'])->value('id'),
                'category_id' => $this->idByEnglishName(Category::class, $boatData['category']),
                'boat_type_id' => $this->idByEnglishName(BoatType::class, $boatData['type']),
                'name' => $this->tr($boatData['name']),
                'description' => $this->tr($boatData['description']),
                'languages_onboard' => $this->filterConfiguredLocales($boatData['languages_onboard']),
                'pets_allowed' => $boatData['pets_allowed'],
            ]);

            $boat->experiences()->sync(
                $this->idsByEnglishNames(Experience::class, $boatData['experiences'])
            );

            $boat->equipment()->sync(
                $this->idsByEnglishNames(Equipment::class, $boatData['equipment'])
            );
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

    /**
     * Resolve a catalog row id by its English name.
     *
     * @param  class-string  $model
     */
    private function idByEnglishName(string $model, string $name): ?int
    {
        return $model::where('name->en', $name)->value('id');
    }

    /**
     * Resolve catalog row ids by English names.
     *
     * @param  class-string  $model
     * @param  list<string>  $names
     * @return Collection<int, int>
     */
    private function idsByEnglishNames(string $model, array $names): Collection
    {
        return collect($names)
            ->map(fn (string $name): ?int => $this->idByEnglishName($model, $name))
            ->filter();
    }
}
