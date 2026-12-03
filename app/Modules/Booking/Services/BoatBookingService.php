<?php

namespace App\Modules\Booking\Services;

use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Catalog\Models\BookingStatus;
use App\Modules\Trip\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BoatBookingService
{
    /**
     * Create a booking with its passenger categories.
     *
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): BoatBooking
    {
        return DB::transaction(function () use ($data): BoatBooking {
            $booking = BoatBooking::query()->create([
                'booking_number' => $this->generateBookingNumber(),
                'booking_status_id' => BookingStatus::query()->where('slug', 'pending')->value('id'),
                ...$this->bookingAttributes($data),
            ]);

            $booking->passengerCategories()->createMany($data['passengers']);

            return $booking->load(['boat', 'trip', 'status', 'passengerCategories']);
        });
    }

    /**
     * Update a booking and replace its passenger categories.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(BoatBooking $booking, array $data): BoatBooking
    {
        return DB::transaction(function () use ($booking, $data): BoatBooking {
            $booking->update($this->bookingAttributes($data));

            $booking->passengerCategories()->delete();
            $booking->passengerCategories()->createMany($data['passengers']);

            return $booking->fresh(['boat', 'trip', 'status', 'passengerCategories']);
        });
    }

    /**
     * Change the booking status and keep cancellation and refund details consistent with it.
     *
     * Cancelled sets the cancellation date, refunded also records the refund, and any other status clears both.
     *
     * @param  array{booking_status_id: int, notes?: string|null, refunded_amount?: float|int|string|null}  $data
     */
    public function updateStatus(BoatBooking $booking, array $data): BoatBooking
    {
        $slug = BookingStatus::query()->whereKey($data['booking_status_id'])->value('slug');
        $isRefunded = $slug === 'refunded';
        $isCancelled = $slug === 'cancelled' || $isRefunded;

        $booking->update([
            'booking_status_id' => $data['booking_status_id'],
            'notes' => array_key_exists('notes', $data) ? $data['notes'] : $booking->notes,
            'canceled_date' => $isCancelled ? ($booking->canceled_date ?? now()->toDateString()) : null,
            'refunded_date' => $isRefunded ? now()->toDateString() : null,
            'refunded_amount' => $isRefunded ? $data['refunded_amount'] : null,
        ]);

        return $booking->fresh('status');
    }

    /**
     * Delete a booking and its cascaded passenger categories.
     */
    public function destroy(BoatBooking $booking): void
    {
        $booking->delete();
    }

    /**
     * Build booking columns (trip schedule, amounts and contact details) from validated data.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function bookingAttributes(array $data): array
    {
        $trip = Trip::query()->findOrFail($data['trip_id']);
        $totalAmount = $this->totalAmount($data['passengers']);
        $onlineDeposit = (float) $data['online_deposit'];

        return [
            'boat_id' => $trip->boat_id,
            'trip_id' => $trip->id,
            'start_date' => $trip->from_date,
            'end_date' => $trip->to_date,
            'start_time' => $trip->from_time,
            'end_time' => $trip->to_time,
            'total_amount' => $totalAmount,
            'online_deposit' => $onlineDeposit,
            'balance_to_pay' => max($totalAmount - $onlineDeposit, 0),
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

    /**
     * Calculate the total booking amount from passenger counts and per-passenger prices.
     *
     * @param  list<array{booked_count: int|string, amount: float|int|string}>  $passengers
     */
    private function totalAmount(array $passengers): float
    {
        return round(collect($passengers)->sum(
            fn (array $passenger): float => (int) $passenger['booked_count'] * (float) $passenger['amount']
        ), 3);
    }

    /**
     * Generate a unique booking number.
     */
    private function generateBookingNumber(): string
    {
        do {
            $number = sprintf('BK-%s-%s', now()->format('Ymd'), Str::upper(Str::random(4)));
        } while (BoatBooking::query()->where('booking_number', $number)->exists());

        return $number;
    }
}
