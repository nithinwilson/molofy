<?php

use App\Modules\Catalog\Http\Controllers\BoatTypeController;
use App\Modules\Catalog\Http\Controllers\BookingStatusController;
use App\Modules\Catalog\Http\Controllers\EquipmentController;
use App\Modules\Catalog\Http\Controllers\ExperienceController;
use App\Modules\Catalog\Http\Controllers\LocationController;
use App\Modules\Catalog\Http\Controllers\PassengerCategoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('boat-types', [BoatTypeController::class, 'index'])->name('boat-types.index');
    Route::get('locations', [LocationController::class, 'index'])->name('locations.index');
    Route::get('experiences', [ExperienceController::class, 'index'])->name('experiences.index');
    Route::get('equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::get('booking-statuses', [BookingStatusController::class, 'index'])->name('booking-statuses.index');
    Route::get('passenger-categories', [PassengerCategoryController::class, 'index'])->name('passenger-categories.index');
});
