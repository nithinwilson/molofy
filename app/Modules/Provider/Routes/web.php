<?php

use App\Modules\Provider\Http\Controllers\ProviderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('providers', [ProviderController::class, 'index'])->name('providers.index');
});
