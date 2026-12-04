<?php

namespace App\Modules\Booking\Services;

use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Trip\Models\Departure;
use App\Modules\Trip\Models\Season;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BoatBookingService
{
    /**
     * Create a booking with its passenger categories and contact details.
     *
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): BoatBooking
    {
        return DB::transaction(function () use ($data): BoatBooking {
            $prepared = $this->prepare($data);
            $booking = BoatBooking::query()->create([
                'booking_number' => $this->generateBookingNumber(),
                ...$prepared['booking'],
            ]);

            $this->syncRelations($booking, $prepared);

            return $booking->load(['boat', 'departure', 'passengerCategories', 'contact']);
        });
    }

    /**
     * Update a booking, its passenger categories and contact details.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(BoatBooking $booking, array $data): BoatBooking
    {
        return DB::transaction(function () use ($booking, $data): BoatBooking {
            $prepared = $this->prepare($data);
            $booking->update($prepared['booking']);

            $this->syncRelations($booking, $prepared);

            return $booking->fresh(['boat', 'departure', 'passengerCategories', 'contact']);
        });
    }

    /**
     * Change the booking status and keep the cancellation date consistent with it.
     *
     * Cancelled and refunded set the cancellation date, any other status clears it.
     *
     * @param  array{status: string, notes?: string|null}  $data
     */
    public function updateStatus(BoatBooking $booking, array $data): BoatBooking
    {
        $isCancelled = in_array($data['status'], ['cancelled', 'refunded'], true);

        $booking->update([
            'status' => $data['status'],
            'notes' => array_key_exists('notes', $data) ? $data['notes'] : $booking->notes,
            'canceled_date' => $isCancelled ? ($booking->canceled_date ?? now()->toDateString()) : null,
        ]);

        return $booking->fresh();
    }

    /**
     * Delete a booking together with its passenger categories and contact details.
     */
    public function destroy(BoatBooking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $booking->passengerCategories()->delete();
            $booking->contact()->delete();
            $booking->delete();
        });
    }

    /**
     * Resolve per-passenger prices of a departure for its season, keyed by passenger category id.
     *
     * @param  Collection<int, Season>  $seasons  Active seasons ordered by priority.
     * @return SupportCollection<int, string>
     */
    public function passengerPrices(Departure $departure, Collection $seasons): SupportCollection
    {
        $season = Season::resolve($seasons, $departure->departure_date->toDateString());

        return $departure->trip->passengerPrices
            ->where('season_id', $season?->id)
            ->pluck('price', 'passenger_category_id');
    }

    /**
     * Build booking columns, priced passenger rows and contact details from validated data.
     *
     * Passenger amounts come from the departure's season prices, never from the request.
     *
     * @param  array<string, mixed>  $data
     * @return array{booking: array<string, mixed>, passengers: array<int, array<string, mixed>>, contact: array<string, mixed>}
     */
    private function prepare(array $data): array
    {
        $departure = Departure::query()
            ->with(['trip:id,boat_id', 'trip.passengerPrices:id,trip_id,passenger_category_id,season_id,price'])
            ->findOrFail($data['departure_id']);
        $seasons = Season::query()->activeByPriority()->get();
        $prices = $this->passengerPrices($departure, $seasons);

        $passengers = collect($data['passengers'])->map(function (array $passenger) use ($prices): array {
            $price = $prices->get($passenger['passenger_category_id']);

            if ($price === null && $passenger['booked_count'] > 0) {
                throw ValidationException::withMessages([
                    'passengers' => 'No price is configured for the selected passenger category.',
                ]);
            }

            return [
                'passenger_category_id' => $passenger['passenger_category_id'],
                'booked_count' => $passenger['booked_count'],
                'booking_amount' => round($passenger['booked_count'] * (float) $price, 3),
            ];
        });

        $totalAmount = round($passengers->sum('booking_amount'), 3);
        $onlineDeposit = (float) $data['online_deposit'];

        if ($onlineDeposit > $totalAmount) {
            throw ValidationException::withMessages([
                'online_deposit' => 'The online deposit cannot exceed the total amount.',
            ]);
        }

        return [
            'booking' => [
                'boat_id' => $departure->trip->boat_id,
                'departure_id' => $departure->id,
                'season_id' => Season::resolve($seasons, $departure->departure_date->toDateString())?->id,
                'total_amount' => $totalAmount,
                'online_deposit' => $onlineDeposit,
                'balance_to_pay' => $totalAmount - $onlineDeposit,
            ],
            'passengers' => $passengers->all(),
            'contact' => [
                ...Arr::only($data, [
                    'first_name',
                    'last_name',
                    'email',
                    'telephone',
                    'referral_source',
                    'street_house_number',
                    'postal_code_city',
                    'country',
                    'special_requests',
                ]),
                'newsletter_consent' => (bool) ($data['newsletter_consent'] ?? false),
            ],
        ];
    }

    /**
     * Save passenger rows per category, keeping existing cancellation data, and the contact details.
     *
     * @param  array{passengers: array<int, array<string, mixed>>, contact: array<string, mixed>}  $prepared
     */
    private function syncRelations(BoatBooking $booking, array $prepared): void
    {
        foreach ($prepared['passengers'] as $passenger) {
            $booking->passengerCategories()->updateOrCreate(
                ['passenger_category_id' => $passenger['passenger_category_id']],
                Arr::only($passenger, ['booked_count', 'booking_amount']),
            );
        }

        $booking->contact()->updateOrCreate([], $prepared['contact']);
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
