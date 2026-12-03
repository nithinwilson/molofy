<?php

use App\Modules\Trip\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('trips', [TripController::class, 'index'])->name('trips.index');
});
