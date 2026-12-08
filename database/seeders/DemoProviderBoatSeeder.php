<?php

namespace Database\Seeders;

use App\Modules\Boat\Models\Boat;
use App\Modules\Boat\Models\BoatAmenityCatalog;
use App\Modules\Provider\Models\BoatProviderScanAccess;
use Illuminate\Support\Facades\Hash;
use App\Modules\Experience\Models\BoatCategoryPrice;
use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Experience\Models\BoatExperienceCategory;
use App\Modules\Experience\Models\BoatExperienceItinerary;
use App\Modules\Experience\Models\BoatExperienceListItem;
use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Experience\Models\BoatExperienceSeason;
use App\Modules\Provider\Models\Provider;
use App\Modules\Provider\Models\ProviderType;
use App\Modules\Setting\Models\BoatDepositSetting;
use Illuminate\Support\Carbon;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class DemoProviderBoatSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $provider = Provider::query()->updateOrCreate(
            ['provider_code' => 'DEMO-BOAT-OPERATOR'],
            [
                'company_name' => 'Molofy Demo Boat Operator',
                'contact_person' => 'Demo Operator',
                'email' => 'demo-boat-operator@example.test',
                'phone' => '+390000000000',
                'preferred_language' => 'de',
                'accepted_payment_methods' => ['card'],
                'status' => 'active',
            ],
        );

        $providerType = ProviderType::query()->where('code', 'boat_operator')->firstOrFail();
        $provider->providerTypes()->syncWithoutDetaching([$providerType->id]);

        $scanToken = 'demo-scan-token';

        BoatProviderScanAccess::query()->updateOrCreate(
            ['provider_id' => $provider->id],
            [
                'scan_token_hash' => hash('sha256', $scanToken),
                'scan_token_encrypted' => encrypt($scanToken),
                'pin_hash' => Hash::make('1234'),
                'is_active' => true,
                'credential_version' => 1,
                'renewed_at' => now(),
                'renewed_by' => null,
            ],
        );

        $amenity = BoatAmenityCatalog::query()->updateOrCreate(
            ['code' => 'shade'],
            [
                'name' => $this->tr([
                    'de' => 'Schatten',
                    'en' => 'Shade',
                    'it' => 'Ombra',
                ]),
                'is_active' => true,
            ],
        );

        $boat = Boat::query()->updateOrCreate(
            [
                'provider_id' => $provider->id,
                'name' => 'Molofy Demo Boat',
            ],
            [
                'boat_type' => 'motorboat',
                'max_capacity' => 12,
                'online_seat_limit' => 10,
                'length_meters' => '10.50',
                'width_meters' => '3.20',
                'cabin_count' => 1,
                'home_port' => 'Demo Port',
                'description' => $this->tr([
                    'de' => 'Demo-Boot für einen Abendausflug.',
                    'en' => 'Demo boat for an evening trip.',
                    'it' => 'Barca demo per una gita serale.',
                ]),
                'boat_type_label' => $this->tr([
                    'de' => 'Motorboot',
                    'en' => 'Motorboat',
                    'it' => 'Motoscafo',
                ]),
                'general_departure_area' => $this->tr([
                    'de' => 'Demo-Hafen',
                    'en' => 'Demo marina',
                    'it' => 'Marina demo',
                ]),
                'meeting_instructions' => $this->tr([
                    'de' => 'Treffen Sie uns 15 Minuten vor Abfahrt an Pier 1.',
                    'en' => 'Meet us 15 minutes before departure at pier 1.',
                    'it' => 'Incontriamoci 15 minuti prima della partenza al molo 1.',
                ]),
                'exact_meeting_point' => 'Demo Pier 1',
                'skipper_name' => 'Demo Skipper',
                'skipper_phone' => '+390000000001',
                'onboard_languages' => ['de', 'en', 'it'],
                'skipper_included' => true,
                'pets_allowed' => false,
                'timezone' => 'Europe/Rome',
                'is_active' => true,
            ],
        );

        $boat->amenities()->syncWithoutDetaching([$amenity->id]);

        $experience = BoatExperience::query()->updateOrCreate(
            ['internal_code' => 'DEMO-SUNSET-CRUISE'],
            [
                'boat_id' => $boat->id,
                'slug' => 'demo-sunset-cruise',
                'title' => $this->tr([
                    'de' => 'Sonnenuntergangs-Ausflug',
                    'en' => 'Sunset cruise',
                    'it' => 'Crociera al tramonto',
                ]),
                'short_description' => $this->tr([
                    'de' => 'Dreistündige Fahrt bei Sonnenuntergang.',
                    'en' => 'A three-hour cruise at sunset.',
                    'it' => 'Una crociera di tre ore al tramonto.',
                ]),
                'description' => $this->tr([
                    'de' => 'Abfahrt vom Hafen, Fahrt entlang der Küste und Rückkehr zum selben Steg.',
                    'en' => 'Depart from the marina, cruise along the coast, and return to the same pier.',
                    'it' => 'Partenza dalla marina, navigazione lungo la costa e ritorno allo stesso molo.',
                ]),
                'booking_type' => 'seat_based',
                'experience_type' => 'sightseeing',
                'duration_minutes' => 180,
                'default_departure_time' => '17:00:00',
                'default_return_time' => '20:00:00',
                'min_tickets' => 1,
                'max_tickets' => 10,
                'is_active' => true,
                'sort_order' => 0,
            ],
        );

        $category = BoatExperienceCategory::query()->updateOrCreate(
            [
                'experience_id' => $experience->id,
                'code' => 'adult',
            ],
            [
                'name' => $this->tr([
                    'de' => 'Erwachsene',
                    'en' => 'Adult',
                    'it' => 'Adulto',
                ]),
                'min_age' => 18,
                'max_age' => null,
                'consumes_seat' => true,
                'base_price' => '100.00',
                'is_active' => true,
                'sort_order' => 0,
            ],
        );

        $season = BoatExperienceSeason::query()->updateOrCreate(
            [
                'experience_id' => $experience->id,
                'name' => 'Demo season',
            ],
            [
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->endOfYear()->toDateString(),
                'is_active' => true,
            ],
        );

        BoatCategoryPrice::query()->updateOrCreate(
            [
                'experience_category_id' => $category->id,
                'period_type' => 'season',
                'start_date' => $season->start_date,
                'end_date' => $season->end_date,
            ],
            [
                'season_id' => $season->id,
                'price' => '100.00',
                'currency' => 'EUR',
            ],
        );

        BoatExperienceItinerary::query()->updateOrCreate(
            [
                'experience_id' => $experience->id,
                'sort_order' => 0,
            ],
            [
                'title' => $this->tr([
                    'de' => 'Abfahrt',
                    'en' => 'Departure',
                    'it' => 'Partenza',
                ]),
            ],
        );

        BoatExperienceItinerary::query()->updateOrCreate(
            [
                'experience_id' => $experience->id,
                'sort_order' => 1,
            ],
            [
                'title' => $this->tr([
                    'de' => 'Rückkehr',
                    'en' => 'Return',
                    'it' => 'Ritorno',
                ]),
            ],
        );

        BoatDepositSetting::query()->updateOrCreate(
            [
                'experience_id' => null,
                'effective_to' => null,
            ],
            [
                'scope_type' => 'global',
                'boat_id' => null,
                'rule_type' => 'percentage',
                'percentage' => '20.00',
                'fixed_amount' => null,
                'effective_from' => '2000-01-01 00:00:00+00',
                'updated_by' => null,
            ],
        );

        $departureAt = Carbon::parse('2027-06-15 17:00:00', 'Europe/Rome');

        BoatDeparture::query()->updateOrCreate(
            [
                'experience_id' => $experience->id,
                'departure_at' => $departureAt,
            ],
            [
                'boat_id' => $boat->id,
                'return_at' => $departureAt->copy()->setTime(20, 0),
                'physical_capacity' => 12,
                'seat_limit' => 10,
                'status' => 'open',
                'closure_reason' => null,
                'closed_at' => null,
            ],
        );

        $listItems = [
            [BoatExperienceListItem::TYPE_INCLUDED, 0, [
                'de' => 'Schnorchelausrüstung',
                'en' => 'Snorkel equipment',
                'it' => 'Attrezzatura da snorkeling',
            ]],
            [BoatExperienceListItem::TYPE_INCLUDED, 1, [
                'de' => 'Mittagessen an Bord',
                'en' => 'Lunch on board',
                'it' => 'Pranzo a bordo',
            ]],
            [BoatExperienceListItem::TYPE_INCLUDED, 2, [
                'de' => 'Getränke',
                'en' => 'Drinks',
                'it' => 'Bevande',
            ]],
            [BoatExperienceListItem::TYPE_BRING, 0, [
                'de' => 'Handtuch',
                'en' => 'Towel',
                'it' => 'Telo',
            ]],
            [BoatExperienceListItem::TYPE_BRING, 1, [
                'de' => 'Sonnenschutz',
                'en' => 'Sunscreen',
                'it' => 'Protezione solare',
            ]],
            [BoatExperienceListItem::TYPE_BRING, 2, [
                'de' => 'Hut',
                'en' => 'Hat',
                'it' => 'Cappello',
            ]],
            [BoatExperienceListItem::TYPE_BRING, 3, [
                'de' => 'Wasser',
                'en' => 'Water',
                'it' => 'Acqua',
            ]],
        ];

        foreach ($listItems as [$listType, $sortOrder, $title]) {
            BoatExperienceListItem::query()->updateOrCreate(
                [
                    'experience_id' => $experience->id,
                    'list_type' => $listType,
                    'sort_order' => $sortOrder,
                ],
                [
                    'title' => $this->tr($title),
                ],
            );
        }
    }
}
