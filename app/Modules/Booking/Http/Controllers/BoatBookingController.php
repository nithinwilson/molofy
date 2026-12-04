<?php

namespace App\Modules\Booking\Http\Controllers;

use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Http\Requests\StoreBoatBookingRequest;
use App\Modules\Booking\Http\Requests\UpdateBoatBookingRequest;
use App\Modules\Booking\Http\Requests\UpdateBoatBookingStatusRequest;
use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Booking\Models\BookingPassengerCategory;
use App\Modules\Booking\Services\BoatBookingService;
use App\Modules\Catalog\Models\BoatType;
use App\Modules\Catalog\Models\BookingStatus;
use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Trip\Models\Trip;
use App\Modules\Trip\Models\TripPassengerPrice;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BoatBookingController extends Controller
{
    public function __construct(private BoatBookingService $bookingService) {}

    /**
     * Display a listing of bookings.
     */
    public function index(): Response
    {
        return Inertia::render('Bookings/Index', [
            'bookings' => BoatBooking::query()
                ->with([
                    'boat:id,name,provider_id',
                    'boat.provider:id,name',
                    'status:id,name,slug',
                ])
                ->latest('id')
                ->get()
                ->map(fn (BoatBooking $booking): array => [
                    'id' => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'boat' => $booking->boat?->name,
                    'provider' => $booking->boat?->provider?->name,
                    'status' => $booking->status?->only(['name', 'slug']),
                    'start_date' => $booking->start_date?->toDateString(),
                    'start_time' => substr((string) $booking->start_time, 0, 5),
                    'total_amount' => $booking->total_amount,
                    'balance_to_pay' => $booking->balance_to_pay,
                    'contact_name' => trim($booking->first_name.' '.$booking->last_name),
                    'contact_email' => $booking->email,
                ]),
        ]);
    }

    /**
     * Show the form for creating a booking.
     */
    public function create(): Response
    {
        return Inertia::render('Bookings/Create', $this->formOptions());
    }

    /**
     * Store a newly created booking.
     */
    public function store(StoreBoatBookingRequest $request): RedirectResponse
    {
        $this->bookingService->store($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking created successfully.',
        ]);

        return to_route('bookings.index');
    }

    /**
     * Display a booking with its passengers, amounts and status actions.
     */
    public function show(BoatBooking $booking): Response
    {
        $booking->load([
            'boat:id,name,provider_id',
            'boat.provider:id,name',
            'trip:id,name',
            'status:id,name,slug',
            'passengerCategories:id,booking_id,passenger_category_id,booked_count,amount',
            'passengerCategories.passengerCategory:id,name',
        ]);

        return Inertia::render('Bookings/Show', [
            'booking' => [
                'id' => $booking->id,
                'booking_number' => $booking->booking_number,
                'boat' => $booking->boat?->name,
                'provider' => $booking->boat?->provider?->name,
                'trip' => $booking->trip?->name,
                'status' => $booking->status?->only(['id', 'name', 'slug']),
                'start_date' => $booking->start_date?->toDateString(),
                'end_date' => $booking->end_date?->toDateString(),
                'start_time' => substr((string) $booking->start_time, 0, 5),
                'end_time' => substr((string) $booking->end_time, 0, 5),
                'first_name' => $booking->first_name,
                'last_name' => $booking->last_name,
                'email' => $booking->email,
                'telephone' => $booking->telephone,
                'referral_source' => $booking->referral_source,
                'street_house_number' => $booking->street_house_number,
                'postal_code_city' => $booking->postal_code_city,
                'country' => $booking->country,
                'special_requests' => $booking->special_requests,
                'newsletter_consent' => $booking->newsletter_consent,
                'total_amount' => $booking->total_amount,
                'online_deposit' => $booking->online_deposit,
                'balance_to_pay' => $booking->balance_to_pay,
                'canceled_date' => $booking->canceled_date?->toDateString(),
                'refunded_date' => $booking->refunded_date?->toDateString(),
                'refunded_amount' => $booking->refunded_amount,
                'notes' => $booking->notes,
                'passengers' => $booking->passengerCategories
                    ->map(fn (BookingPassengerCategory $passenger): array => [
                        'passenger_category' => $passenger->passengerCategory?->name,
                        'booked_count' => $passenger->booked_count,
                        'amount' => $passenger->amount,
                    ])
                    ->all(),
            ],
            'statuses' => BookingStatus::query()
                ->where('active', true)
                ->orderBy('id')
                ->get()
                ->map(fn (BookingStatus $status): array => [
                    'id' => $status->id,
                    'name' => $status->name,
                    'slug' => $status->slug,
                ]),
        ]);
    }

    /**
     * Show the form for editing a booking.
     */
    public function edit(BoatBooking $booking): Response
    {
        $booking->load('passengerCategories:id,booking_id,passenger_category_id,booked_count,amount');

        return Inertia::render('Bookings/Edit', [
            ...$this->formOptions($booking->trip_id),
            'booking' => [
                'id' => $booking->id,
                'boat_id' => $booking->boat_id,
                'trip_id' => $booking->trip_id,
                'online_deposit' => $booking->online_deposit,
                'passengers' => $booking->passengerCategories->map(fn (BookingPassengerCategory $passenger): array => [
                    'passenger_category_id' => $passenger->passenger_category_id,
                    'booked_count' => $passenger->booked_count,
                    'amount' => $passenger->amount,
                ]),
                'first_name' => $booking->first_name,
                'last_name' => $booking->last_name,
                'email' => $booking->email,
                'telephone' => $booking->telephone,
                'referral_source' => $booking->referral_source,
                'street_house_number' => $booking->street_house_number,
                'postal_code_city' => $booking->postal_code_city,
                'country' => $booking->country,
                'special_requests' => $booking->special_requests,
                'newsletter_consent' => $booking->newsletter_consent,
            ],
        ]);
    }

    /**
     * Update the specified booking.
     */
    public function update(UpdateBoatBookingRequest $request, BoatBooking $booking): RedirectResponse
    {
        $this->bookingService->update($booking, $request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking updated successfully.',
        ]);

        return to_route('bookings.index');
    }

    /**
     * Change the booking status, recording cancellation or refund details.
     */
    public function updateStatus(UpdateBoatBookingStatusRequest $request, BoatBooking $booking): RedirectResponse
    {
        $this->bookingService->updateStatus($booking, $request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking status updated successfully.',
        ]);

        return back();
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(BoatBooking $booking): RedirectResponse
    {
        $this->bookingService->destroy($booking);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking deleted successfully.',
        ]);

        return to_route('bookings.index');
    }

    /**
     * Shared select options for booking create/edit forms.
     *
     * @param  int|null  $currentTripId  Trip already booked, kept selectable even when no longer scheduled.
     * @return array<string, mixed>
     */
    private function formOptions(?int $currentTripId = null): array
    {
        return [
            'boatTypes' => BoatType::query()
                ->orderBy('id')
                ->get()
                ->map(fn (BoatType $type): array => [
                    'id' => $type->id,
                    'name' => $type->name,
                ]),
            'boats' => Boat::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Boat $boat): array => [
                    'id' => $boat->id,
                    'name' => $boat->name,
                    'boat_type_id' => $boat->boat_type_id,
                ]),
            'trips' => Trip::query()
                ->with('passengerPrices:id,trip_id,passenger_category_id,price')
                ->where(fn ($query) => $query->where('status', 'scheduled')->orWhere('id', $currentTripId))
                ->orderBy('from_date')
                ->orderBy('from_time')
                ->get()
                ->map(fn (Trip $trip): array => [
                    'id' => $trip->id,
                    'boat_id' => $trip->boat_id,
                    'name' => $trip->name,
                    'from_date' => $trip->from_date?->toDateString(),
                    'from_time' => substr((string) $trip->from_time, 0, 5),
                    'to_time' => substr((string) $trip->to_time, 0, 5),
                    'prices' => $trip->passengerPrices
                        ->mapWithKeys(fn (TripPassengerPrice $price): array => [$price->passenger_category_id => $price->price])
                        ->all(),
                ]),
            'passengerCategories' => PassengerCategory::query()
                ->orderBy('id')
                ->get()
                ->map(fn (PassengerCategory $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ]),
        ];
    }
}
