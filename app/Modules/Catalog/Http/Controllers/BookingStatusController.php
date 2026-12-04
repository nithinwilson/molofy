<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Modules\Catalog\Models\BookingStatus;
use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class BookingStatusController extends Controller
{
    /**
     * Display a listing of booking statuses.
     */
    public function index(): Response
    {
        return Inertia::render('Catalog/BookingStatuses/Index', [
            'bookingStatuses' => BookingStatus::query()
                ->orderBy('id')
                ->get()
                ->map(fn (BookingStatus $status): array => [
                    'id' => $status->id,
                    'name' => $status->name,
                    'slug' => $status->slug,
                    'active' => $status->active,
                ]),
        ]);
    }
}
