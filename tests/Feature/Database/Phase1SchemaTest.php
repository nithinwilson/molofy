<?php

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Booking\Models\BoatBookingItem;
use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Experience\Models\BoatExperienceCategory;
use App\Modules\Provider\Models\Provider;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

test('migrations create the Phase 1 tables', function () {
    $tables = [
        'providers',
        'provider_types',
        'provider_users',
        'boat_types',
        'boats',
        'boat_experience_types',
        'boat_experiences',
        'boat_experience_itineraries',
        'boat_experience_list_items', // included and bring items
        'boat_experience_categories',
        'boat_departures',
        'boat_bookings',
        'boat_booking_contact_details',
        'boat_booking_items',
        'boat_payments',
        'audit_logs',
        'email_templates',
        'legal_documents',
    ];

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }
});

test('a provider can attach a user with membership data', function () {
    $provider = Provider::factory()->create();
    $user = User::factory()->create();

    $provider->users()->attach($user, ['role' => 'owner', 'is_active' => true]);

    expect($provider->users()->sole()->is($user))->toBeTrue()
        ->and($provider->users()->sole()->pivot->role)->toBe('owner')
        ->and((bool) $provider->users()->sole()->pivot->is_active)->toBeTrue();
});

test('duplicate provider membership is rejected', function () {
    $provider = Provider::factory()->create();
    $user = User::factory()->create();
    $provider->users()->attach($user, ['role' => 'owner', 'is_active' => true]);

    $duplicateMembership = fn () => $provider->users()->attach(
        $user,
        ['role' => 'staff', 'is_active' => true],
    );

    expect($duplicateMembership)->toThrow(QueryException::class);
});

test('a booking belongs to its departure and exposes its items', function () {
    $departure = BoatDeparture::factory()->create();
    $booking = BoatBooking::factory()->for($departure, 'departure')->create();
    $item = BoatBookingItem::factory()
        ->for($booking, 'booking')
        ->for(BoatExperienceCategory::factory(), 'experienceCategory')
        ->create();

    expect($booking->departure->is($departure))->toBeTrue()
        ->and($booking->items->sole()->is($item))->toBeTrue();
});

test('a provider with a boat cannot be deleted', function () {
    $provider = Provider::factory()->create();
    Boat::factory()->for($provider)->create();

    expect(fn () => $provider->delete())->toThrow(QueryException::class);
});
