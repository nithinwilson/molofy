<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\Location;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    /**
     * Display a listing of boat locations.
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/Locations/Index', [
            'locations' => Location::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Location $location): array => [
                    'id' => $location->id,
                    'name' => $location->name,
                    'port_berth' => $location->port_berth,
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                ]),
        ]);
    }
}
