<?php

namespace App\Modules\Booking\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatBookingCancellationItem extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'cancelled_amount' => 'decimal:2',
            'cancelled_deposit' => 'decimal:2',
            'cancelled_balance' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<BoatBookingCancellation, $this> */
    public function cancellation(): BelongsTo
    {
        return $this->belongsTo(BoatBookingCancellation::class, 'cancellation_id');
    }

    /** @return BelongsTo<BoatBookingItem, $this> */
    public function bookingItem(): BelongsTo
    {
        return $this->belongsTo(BoatBookingItem::class, 'booking_item_id');
    }
}
