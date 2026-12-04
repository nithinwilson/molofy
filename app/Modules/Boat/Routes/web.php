<?php

use App\Modules\Boat\Http\Controllers\BoatController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('boats', [BoatController::class, 'index'])->name('boats.index');
});
