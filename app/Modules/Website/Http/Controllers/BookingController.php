<?php

namespace App\Modules\Website\Http\Controllers;

use App\Modules\Core\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    /**
     * Show the date and guests step.
     */
    public function create(): Response
    {
        return Inertia::render('website/booking/Create');
    }

    /**
     * Show the visitor information step.
     */
    public function visitorInformation(): Response
    {
        return Inertia::render('website/booking/VisitorInformation');
    }

    /**
     * Show the booking summary step.
     */
    public function summary(): Response
    {
        return Inertia::render('website/booking/Summary');
    }

    /**
     * Show the checkout step.
     */
    public function checkout(): Response
    {
        return Inertia::render('website/booking/Checkout');
    }

    /**
     * Show the booking confirmation page.
     */
    public function confirmation(): Response
    {
        return Inertia::render('website/booking/Confirmation');
    }
}
