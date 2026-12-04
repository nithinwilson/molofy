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
use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Trip\Models\Departure;
use App\Modules\Trip\Models\Season;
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
                    'departure:id,departure_date,departure_time',
                    'contact:id,booking_id,first_name,last_name,email',
                ])
                ->latest('id')
                ->get()
                ->map(fn (BoatBooking $booking): array => [
                    'id' => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'boat' => $booking->boat?->name,
                    'provider' => $booking->boat?->provider?->name,
                    'status' => $booking->status,
                    'departure_date' => $booking->departure?->departure_date?->toDateString(),
                    'departure_time' => substr((string) $booking->departure?->departure_time, 0, 5),
                    'total_amount' => $booking->total_amount,
                    'balance_to_pay' => $booking->balance_to_pay,
                    'contact_name' => trim($booking->contact?->first_name.' '.$booking->contact?->last_name),
                    'contact_email' => $booking->contact?->email,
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
            'departure:id,trip_id,departure_date,departure_time,arrival_date,arrival_time',
            'departure.trip:id,title',
            'contact',
            'passengerCategories:id,booking_id,passenger_category_id,booked_count,cancelled_count,booking_amount',
            'passengerCategories.passengerCategory:id,name',
        ]);

        return Inertia::render('Bookings/Show', [
            'booking' => [
                'id' => $booking->id,
                'booking_number' => $booking->booking_number,
                'boat' => $booking->boat?->name,
                'provider' => $booking->boat?->provider?->name,
                'trip' => $booking->departure?->trip?->title,
                'status' => $booking->status,
                'departure_date' => $booking->departure?->departure_date?->toDateString(),
                'departure_time' => substr((string) $booking->departure?->departure_time, 0, 5),
                'arrival_date' => $booking->departure?->arrival_date?->toDateString(),
                'arrival_time' => substr((string) $booking->departure?->arrival_time, 0, 5),
                'first_name' => $booking->contact?->first_name,
                'last_name' => $booking->contact?->last_name,
                'email' => $booking->contact?->email,
                'telephone' => $booking->contact?->telephone,
                'referral_source' => $booking->contact?->referral_source,
                'street_house_number' => $booking->contact?->street_house_number,
                'postal_code_city' => $booking->contact?->postal_code_city,
                'country' => $booking->contact?->country,
                'special_requests' => $booking->contact?->special_requests,
                'newsletter_consent' => (bool) $booking->contact?->newsletter_consent,
                'total_amount' => $booking->total_amount,
                'online_deposit' => $booking->online_deposit,
                'balance_to_pay' => $booking->balance_to_pay,
                'canceled_date' => $booking->canceled_date?->toDateString(),
                'notes' => $booking->notes,
                'passengers' => $booking->passengerCategories
                    ->map(fn (BookingPassengerCategory $passenger): array => [
                        'passenger_category' => $passenger->passengerCategory?->name,
                        'booked_count' => $passenger->booked_count,
                        'cancelled_count' => $passenger->cancelled_count,
                        'booking_amount' => $passenger->booking_amount,
                    ])
                    ->all(),
            ],
            'statuses' => BoatBooking::STATUSES,
        ]);
    }

    /**
     * Show the form for editing a booking.
     */
    public function edit(BoatBooking $booking): Response
    {
        $booking->load(['contact', 'passengerCategories:id,booking_id,passenger_category_id,booked_count']);

        return Inertia::render('Bookings/Edit', [
            ...$this->formOptions($booking->departure_id),
            'booking' => [
                'id' => $booking->id,
                'boat_id' => $booking->boat_id,
                'departure_id' => $booking->departure_id,
                'online_deposit' => $booking->online_deposit,
                'passengers' => $booking->passengerCategories->map(fn (BookingPassengerCategory $passenger): array => [
                    'passenger_category_id' => $passenger->passenger_category_id,
                    'booked_count' => $passenger->booked_count,
                ]),
                'first_name' => $booking->contact?->first_name,
                'last_name' => $booking->contact?->last_name,
                'email' => $booking->contact?->email,
                'telephone' => $booking->contact?->telephone,
                'referral_source' => $booking->contact?->referral_source,
                'street_house_number' => $booking->contact?->street_house_number,
                'postal_code_city' => $booking->contact?->postal_code_city,
                'country' => $booking->contact?->country,
                'special_requests' => $booking->contact?->special_requests,
                'newsletter_consent' => (bool) $booking->contact?->newsletter_consent,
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
     * Change the booking status, recording the cancellation date when cancelled.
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
     * @param  int|null  $currentDepartureId  Departure already booked, kept selectable even when no longer scheduled.
     * @return array<string, mixed>
     */
    private function formOptions(?int $currentDepartureId = null): array
    {
        $seasons = Season::query()->activeByPriority()->get();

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
            'departures' => Departure::query()
                ->with([
                    'trip:id,boat_id,title',
                    'trip.passengerPrices:id,trip_id,passenger_category_id,season_id,price',
                ])
                ->where(fn ($query) => $query->where('status', 'scheduled')->orWhere('id', $currentDepartureId))
                ->orderBy('departure_date')
                ->orderBy('departure_time')
                ->get()
                ->map(fn (Departure $departure): array => [
                    'id' => $departure->id,
                    'boat_id' => $departure->trip->boat_id,
                    'trip' => $departure->trip->title,
                    'departure_date' => $departure->departure_date->toDateString(),
                    'departure_time' => substr($departure->departure_time, 0, 5),
                    'arrival_time' => substr($departure->arrival_time, 0, 5),
                    'prices' => $this->bookingService->passengerPrices($departure, $seasons)->all(),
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
