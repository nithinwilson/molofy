<?php

namespace App\Modules\Boat\Http\Controllers;

use App\Modules\Boat\Models\Boat;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class BoatController extends Controller
{
    /**
     * Display a listing of boats.
     */
    public function index(): Response
    {
        return Inertia::render('Boats/Index', [
            'boats' => Boat::query()
                ->with(['provider:id,name', 'boatType:id,name', 'equipment:id,name'])
                ->orderBy('id')
                ->get()
                ->map(fn (Boat $boat): array => [
                    'id' => $boat->id,
                    'name' => $boat->name,
                    'description' => $boat->description,
                    'home_port' => $boat->home_port,
                    'capacity' => $boat->capacity,
                    'base_price' => $boat->base_price,
                    'currency' => $boat->currency,
                    'deposit' => $boat->deposit,
                    'skipper_included' => $boat->skipper_included,
                    'languages_onboard' => $boat->languages_onboard,
                    'pets_allowed' => $boat->pets_allowed,
                    'provider' => $boat->provider?->name,
                    'boat_type' => $boat->boatType?->name,
                    'equipment' => $boat->equipment->pluck('name')->all(),
                    'status' => $boat->status,
                ]),
        ]);
    }
}
