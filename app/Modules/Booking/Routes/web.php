<?php

use App\Modules\Booking\Http\Controllers\BoatBookingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('bookings', BoatBookingController::class)->except(['show']);
});
