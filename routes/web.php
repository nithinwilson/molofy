
<?php

use App\Modules\Core\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::post('locale', [LocaleController::class, 'update'])
    ->name('locale.update');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')
        ->name('dashboard');

    Route::inertia('bookings/demo', 'booking/Show')
        ->name('bookings.demo');
});

require __DIR__.'/settings.php';
