<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\Equipment;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentController extends Controller
{
    /**
     * Display a listing of equipment.
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/Equipment/Index', [
            'equipment' => Equipment::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Equipment $item): array => [
                    'id' => $item->id,
                    'name' => $item->name,
                ]),
        ]);
    }
}
