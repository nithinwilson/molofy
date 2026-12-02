<?php

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Models\Booking;
use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Trip\Models\Trip;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guests cannot view bookings', function () {
    $this->get(route('bookings.index'))->assertRedirect(route('login'));
});

test('authenticated users can view bookings index', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('bookings.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Bookings/Index')
            ->has('bookings'));
});

test('authenticated users can create a booking with contact details', function () {
    $user = User::factory()->create();
    $boat = Boat::query()->firstOrFail();
    $trip = Trip::query()->where('boat_id', $boat->id)->firstOrFail();
    $passengerCategory = PassengerCategory::query()->firstOrFail();

    $payload = [
        'boat_id' => $boat->id,
        'trip_id' => $trip->id,
        'total_amount' => 100,
        'online_deposit' => 20,
        'passenger_category_id' => $passengerCategory->id,
        'first_name' => 'Anna',
        'last_name' => 'Müller',
        'email' => 'anna@example.test',
        'telephone' => '+49 170 1111111',
        'referral_source' => 'Google',
        'street_house_number' => 'Hauptstraße 12',
        'postal_code_city' => '80331 München',
        'country' => 'Germany',
        'special_requests' => null,
        'newsletter_consent' => true,
    ];

    $this->actingAs($user)
        ->post(route('bookings.store'), $payload)
        ->assertRedirect(route('bookings.index'));

    $booking = Booking::query()->with('contact')->first();

    expect($booking)->not->toBeNull()
        ->and($booking->boat_id)->toBe($boat->id)
        ->and($booking->trip_id)->toBe($trip->id)
        ->and($booking->provider_id)->toBe($boat->provider_id)
        ->and((float) $booking->balance_to_pay)->toBe(80.0)
        ->and($booking->contact?->email)->toBe('anna@example.test')
        ->and($booking->contact?->passenger_category_id)->toBe($passengerCategory->id);
});

test('authenticated users can delete a booking', function () {
    $user = User::factory()->create();
    $boat = Boat::query()->firstOrFail();
    $trip = Trip::query()->where('boat_id', $boat->id)->firstOrFail();
    $passengerCategory = PassengerCategory::query()->firstOrFail();

    $this->actingAs($user)->post(route('bookings.store'), [
        'boat_id' => $boat->id,
        'trip_id' => $trip->id,
        'total_amount' => 50,
        'online_deposit' => 10,
        'passenger_category_id' => $passengerCategory->id,
        'first_name' => 'John',
        'last_name' => 'Smith',
        'email' => 'john@example.test',
        'telephone' => '+44 7700 900123',
        'street_house_number' => '221 Baker Street',
        'postal_code_city' => 'NW1 6XE London',
        'country' => 'United Kingdom',
        'newsletter_consent' => false,
    ])->assertRedirect(route('bookings.index'));

    $booking = Booking::query()->firstOrFail();

    $this->actingAs($user)
        ->delete(route('bookings.destroy', $booking))
        ->assertRedirect(route('bookings.index'));

    expect(Booking::query()->count())->toBe(0);
});
