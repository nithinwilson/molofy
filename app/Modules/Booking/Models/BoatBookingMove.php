<?php

namespace App\Modules\Booking\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Experience\Models\BoatDeparture;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatBookingMove extends Model
{
    protected $guarded = [];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(BoatBooking::class, 'booking_id');
    }

    public function oldDeparture(): BelongsTo
    {
        return $this->belongsTo(BoatDeparture::class, 'old_departure_id');
    }

    public function newDeparture(): BelongsTo
    {
        return $this->belongsTo(BoatDeparture::class, 'new_departure_id');
    }

    public function movedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moved_by');
    }
}
