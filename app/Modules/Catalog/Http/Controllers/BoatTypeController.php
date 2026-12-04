<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\BoatType;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class BoatTypeController extends Controller
{
    /**
     * Display a listing of boat types.
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/BoatTypes/Index', [
            'boatTypes' => BoatType::query()
                ->orderBy('id')
                ->get()
                ->map(fn (BoatType $boatType): array => [
                    'id' => $boatType->id,
                    'name' => $boatType->name,
                    'cancellation_time' => $boatType->cancellation_time,
                    'active' => (bool) $boatType->active,
                ]),
        ]);
    }
}
