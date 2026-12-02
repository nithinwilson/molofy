<?php

namespace App\Modules\Booking\Services;

use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Models\Booking;
use App\Modules\Trip\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    /**
     * Create a booking and its contact details.
     *
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): Booking
    {
        return DB::transaction(function () use ($data): Booking {
            $boat = Boat::query()->findOrFail($data['boat_id']);
            $trip = Trip::query()->findOrFail($data['trip_id']);

            $booking = Booking::query()->create([
                'booking_number' => $this->generateBookingNumber(),
                'provider_id' => $boat->provider_id,
                'boat_id' => $boat->id,
                'trip_id' => $trip->id,
                'date' => $trip->from_date?->toDateString(),
                'time' => $trip->from_time,
                'total_amount' => $data['total_amount'],
                'online_deposit' => $data['online_deposit'],
                'balance_to_pay' => $this->balanceToPay(
                    (float) $data['total_amount'],
                    (float) $data['online_deposit'],
                ),
            ]);

            $booking->contact()->create($this->contactAttributes($data));

            return $booking->load(['boat', 'trip', 'provider', 'contact.passengerCategory']);
        });
    }

    /**
     * Update a booking and its contact details.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data): Booking {
            $boat = Boat::query()->findOrFail($data['boat_id']);
            $trip = Trip::query()->findOrFail($data['trip_id']);

            $booking->update([
                'provider_id' => $boat->provider_id,
                'boat_id' => $boat->id,
                'trip_id' => $trip->id,
                'date' => $trip->from_date?->toDateString(),
                'time' => $trip->from_time,
                'total_amount' => $data['total_amount'],
                'online_deposit' => $data['online_deposit'],
                'balance_to_pay' => $this->balanceToPay(
                    (float) $data['total_amount'],
                    (float) $data['online_deposit'],
                ),
            ]);

            $booking->contact()->updateOrCreate(
                ['booking_id' => $booking->id],
                $this->contactAttributes($data),
            );

            return $booking->fresh(['boat', 'trip', 'provider', 'contact.passengerCategory']);
        });
    }

    /**
     * Delete a booking and cascaded contact details.
     */
    public function destroy(Booking $booking): void
    {
        $booking->delete();
    }

    /**
     * Generate a unique booking number.
     */
    private function generateBookingNumber(): string
    {
        do {
            $number = sprintf('BK-%s-%s', now()->format('Ymd'), Str::upper(Str::random(4)));
        } while (Booking::query()->where('booking_number', $number)->exists());

        return $number;
    }

    /**
     * Calculate remaining balance payable on board.
     */
    private function balanceToPay(float $totalAmount, float $onlineDeposit): float
    {
        return round(max($totalAmount - $onlineDeposit, 0), 2);
    }

    /**
     * Extract contact attributes from validated booking data.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function contactAttributes(array $data): array
    {
        return [
            'passenger_category_id' => $data['passenger_category_id'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'referral_source' => $data['referral_source'] ?? null,
            'street_house_number' => $data['street_house_number'],
            'postal_code_city' => $data['postal_code_city'],
            'country' => $data['country'],
            'special_requests' => $data['special_requests'] ?? null,
            'newsletter_consent' => (bool) ($data['newsletter_consent'] ?? false),
        ];
    }
}
