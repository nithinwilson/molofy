<?php

namespace App\Modules\Booking\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Payments\Models\BoatRefund;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoatBookingCancellation extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'within_free_period' => 'boolean',
            'cancelled_amount' => 'decimal:2',
            'cancelled_deposit' => 'decimal:2',
            'cancelled_balance' => 'decimal:2',
            'refundable_amount' => 'decimal:2',
            'seats_released_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(BoatBooking::class, 'booking_id');
    }

    public function departure(): BelongsTo
    {
        return $this->belongsTo(BoatDeparture::class, 'departure_id');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function cancellationItems(): HasMany
    {
        return $this->hasMany(BoatBookingCancellationItem::class, 'cancellation_id');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(BoatRefund::class, 'cancellation_id');
    }
}
