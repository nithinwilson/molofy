<?php

namespace App\Modules\Trip\Http\Controllers;

use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Trip\Models\Trip;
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
                ->with('boat:id,name')
                ->orderBy('from_date')
                ->orderBy('from_time')
                ->get()
                ->map(fn (Trip $trip): array => [
                    'id' => $trip->id,
                    'name' => $trip->name,
                    'boat' => $trip->boat?->name,
                    'from_date' => $trip->from_date?->toDateString(),
                    'to_date' => $trip->to_date?->toDateString(),
                    'from_time' => substr((string) $trip->from_time, 0, 5),
                    'to_time' => substr((string) $trip->to_time, 0, 5),
                    'status' => $trip->status,
                ]),
        ]);
    }
}
