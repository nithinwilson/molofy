<?php

namespace App\Modules\Trip\Http\Controllers;

use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Trip\Models\Trip;
use App\Modules\Trip\Models\TripPassengerPrice;
use Inertia\Inertia;
use Inertia\Response;

class TripController extends Controller
{
    /**
     * Display a listing of trips.
     */
    public function index(): Response
    {
        return Inertia::render('Trips/Index', [
            'trips' => Trip::query()
                ->with([
                    'boat:id,name',
                    'departureLocation:id,name',
                    'operators:id,name',
                    'passengerPrices:id,trip_id,passenger_category_id,season_id,price',
                    'passengerPrices.passengerCategory:id,name',
                    'passengerPrices.season:id,name',
                ])
                ->withCount('departures')
                ->orderBy('id')
                ->get()
                ->map(fn (Trip $trip): array => [
                    'id' => $trip->id,
                    'title' => $trip->title,
                    'subtitle' => $trip->subtitle,
                    'boat' => $trip->boat?->name,
                    'trip_type' => $trip->trip_type,
                    'duration_label' => $trip->duration_label,
                    'languages_onboard' => $trip->languages_onboard,
                    'departure_location' => $trip->departureLocation?->name,
                    'meeting_point' => $trip->meeting_point,
                    'departures_count' => $trip->departures_count,
                    'operators' => $trip->operators->pluck('name')->all(),
                    'prices' => $trip->passengerPrices
                        ->map(fn (TripPassengerPrice $price): array => [
                            'passenger_category' => $price->passengerCategory?->name,
                            'season' => $price->season?->name,
                            'price' => $price->price,
                        ])
                        ->all(),
                ]),
        ]);
    }
}
