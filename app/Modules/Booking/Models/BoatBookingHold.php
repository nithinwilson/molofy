<?php

namespace App\Modules\Booking\Models;

use App\Modules\Experience\Models\BoatDeparture;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatBookingHold extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<BoatBooking, $this> */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(BoatBooking::class, 'booking_id');
    }

    /** @return BelongsTo<BoatDeparture, $this> */
    public function departure(): BelongsTo
    {
        return $this->belongsTo(BoatDeparture::class, 'departure_id');
    }
}
