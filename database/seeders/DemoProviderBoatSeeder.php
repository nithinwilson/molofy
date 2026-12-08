<?php

namespace Database\Seeders;

use App\Modules\Boat\Models\Boat;
use App\Modules\Experience\Models\BoatCategoryPrice;
use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Experience\Models\BoatExperienceCategory;
use App\Modules\Experience\Models\BoatExperienceSeason;
use App\Modules\Provider\Models\Provider;
use App\Modules\Provider\Models\ProviderType;
use Illuminate\Database\Seeder;

class DemoProviderBoatSeeder extends Seeder
{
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
                'general_departure_area' => 'Demo Marina',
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

        $experience = BoatExperience::query()->updateOrCreate(
            ['internal_code' => 'DEMO-SUNSET-CRUISE'],
            [
                'boat_id' => $boat->id,
                'slug' => 'demo-sunset-cruise',
                'booking_type' => 'seat_based',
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
                'name_translations' => [
                    'de' => 'Erwachsene',
                    'en' => 'Adult',
                    'it' => 'Adulto',
                ],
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
    }
}
