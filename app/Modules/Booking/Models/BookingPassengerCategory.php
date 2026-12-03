<?php

namespace App\Modules\Booking\Models;

use App\Modules\Catalog\Models\PassengerCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPassengerCategory extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:3',
        ];
    }

    /**
     * Booking these passengers belong to.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(BoatBooking::class, 'booking_id');
    }

    /**
     * Passenger category (Adult, Child, ...).
     */
    public function passengerCategory(): BelongsTo
    {
        return $this->belongsTo(PassengerCategory::class);
    }
}
