<?php

use App\Modules\Auth\Models\User;
use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Trip\Models\Departure;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->actingAs(User::factory()->create());
});

/**
 * Valid booking payload for a seeded departure with two adults and one child.
 *
 * @return array<string, mixed>
 */
function bookingPayload(array $overrides = []): array
{
    return [
        'departure_id' => Departure::query()->value('id'),
        'online_deposit' => 10,
        'passengers' => [
            ['passenger_category_id' => 1, 'booked_count' => 2],
            ['passenger_category_id' => 2, 'booked_count' => 1],
        ],
        'first_name' => 'Anna',
        'last_name' => 'Rossi',
        'email' => 'anna@example.com',
        'telephone' => '+39123456',
        'street_house_number' => 'Via Roma 1',
        'postal_code_city' => '30100 Venice',
        'country' => 'Italy',
        ...$overrides,
    ];
}

test('catalog and trip pages render with the current schema', function (string $route) {
    $this->get(route($route))->assertOk();
})->with(['boats.index', 'trips.index', 'boat-types.index', 'bookings.index', 'bookings.create']);

test('a booking is priced from the departure season and stores contact details', function () {
    $this->post(route('bookings.store'), bookingPayload())->assertRedirect(route('bookings.index'));

    $booking = BoatBooking::query()->with(['contact', 'passengerCategories'])->sole();

    expect($booking->status)->toBe('pending')
        ->and((float) $booking->total_amount)->toBeGreaterThan(0)
        ->and((float) $booking->balance_to_pay)->toBe((float) $booking->total_amount - 10)
        ->and($booking->season_id)->not->toBeNull()
        ->and($booking->contact->email)->toBe('anna@example.com')
        ->and($booking->passengerCategories)->toHaveCount(2);
});

test('the online deposit cannot exceed the total amount', function () {
    $this->post(route('bookings.store'), bookingPayload(['online_deposit' => 100000]))
        ->assertSessionHasErrors('online_deposit');

    expect(BoatBooking::query()->count())->toBe(0);
});

test('updating a booking keeps a single contact and passenger row per category', function () {
    $this->post(route('bookings.store'), bookingPayload());
    $booking = BoatBooking::query()->sole();

    $this->put(route('bookings.update', $booking), bookingPayload(['first_name' => 'Maria']))
        ->assertRedirect(route('bookings.index'));

    expect($booking->contact()->count())->toBe(1)
        ->and($booking->contact->first_name)->toBe('Maria')
        ->and($booking->passengerCategories()->count())->toBe(2);
});

test('cancelling a booking records the cancellation date and reopening clears it', function () {
    $this->post(route('bookings.store'), bookingPayload());
    $booking = BoatBooking::query()->sole();

    $this->patch(route('bookings.status.update', $booking), ['status' => 'cancelled']);
    expect($booking->fresh()->canceled_date)->not->toBeNull();

    $this->patch(route('bookings.status.update', $booking), ['status' => 'confirmed']);
    expect($booking->fresh()->canceled_date)->toBeNull();
});

test('an unknown booking status is rejected', function () {
    $this->post(route('bookings.store'), bookingPayload());
    $booking = BoatBooking::query()->sole();

    $this->patch(route('bookings.status.update', $booking), ['status' => 'unknown'])
        ->assertSessionHasErrors('status');
});

test('the booking show and edit pages render', function () {
    $this->post(route('bookings.store'), bookingPayload());
    $booking = BoatBooking::query()->sole();

    $this->get(route('bookings.show', $booking))->assertOk();
    $this->get(route('bookings.edit', $booking))->assertOk();
});
