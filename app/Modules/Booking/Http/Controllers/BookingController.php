<?php

namespace App\Modules\Booking\Http\Controllers;

use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Http\Requests\StoreBookingRequest;
use App\Modules\Booking\Http\Requests\UpdateBookingRequest;
use App\Modules\Booking\Models\Booking;
use App\Modules\Booking\Services\BookingService;
use App\Modules\Catalog\Models\BoatType;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Trip\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService) {}

    /**
     * Display a listing of bookings.
     */
    public function index(): Response
    {
        return Inertia::render('Bookings/Index', [
            'bookings' => Booking::query()
                ->with([
                    'boat:id,name',
                    'provider:id,name',
                    'trip:id,from_date,from_time',
                    'contact:id,booking_id,first_name,last_name,email',
                ])
                ->latest('id')
                ->get()
                ->map(fn (Booking $booking): array => [
                    'id' => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'boat' => $booking->boat?->name,
                    'provider' => $booking->provider?->name,
                    'date' => $booking->date?->toDateString(),
                    'time' => substr((string) $booking->time, 0, 5),
                    'total_amount' => $booking->total_amount,
                    'online_deposit' => $booking->online_deposit,
                    'balance_to_pay' => $booking->balance_to_pay,
                    'contact_name' => trim(($booking->contact?->first_name ?? '').' '.($booking->contact?->last_name ?? '')),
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
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $this->bookingService->store($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking created successfully.',
        ]);

        return to_route('bookings.index');
    }

    /**
     * Show the form for editing a booking.
     */
    public function edit(Booking $booking): Response
    {
        $booking->load('contact');

        return Inertia::render('Bookings/Edit', [
            ...$this->formOptions(),
            'booking' => [
                'id' => $booking->id,
                'boat_id' => $booking->boat_id,
                'trip_id' => $booking->trip_id,
                'total_amount' => $booking->total_amount,
                'online_deposit' => $booking->online_deposit,
                'passenger_category_id' => $booking->contact?->passenger_category_id,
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
    public function update(UpdateBookingRequest $request, Booking $booking): RedirectResponse
    {
        $this->bookingService->update($booking, $request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Booking updated successfully.',
        ]);

        return to_route('bookings.index');
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(Booking $booking): RedirectResponse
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
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'boatTypes' => BoatType::query()
                ->orderBy('id')
                ->get()
                ->map(fn (BoatType $type): array => [
                    'id' => $type->id,
                    'name' => $type->name,
                ]),
            'categories' => Category::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ]),
            'boats' => Boat::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Boat $boat): array => [
                    'id' => $boat->id,
                    'name' => $boat->name,
                    'category_id' => $boat->category_id,
                    'boat_type_id' => $boat->boat_type_id,
                    'provider_id' => $boat->provider_id,
                ]),
            'trips' => Trip::query()
                ->orderBy('from_date')
                ->orderBy('from_time')
                ->get()
                ->map(fn (Trip $trip): array => [
                    'id' => $trip->id,
                    'boat_id' => $trip->boat_id,
                    'tour_date' => $trip->from_date?->toDateString(),
                    'time' => substr((string) $trip->from_time, 0, 5),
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
