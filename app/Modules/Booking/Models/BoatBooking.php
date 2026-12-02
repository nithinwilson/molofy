<?php

namespace App\Modules\Booking\Models;

use App\Modules\Boat\Models\Boat;
use App\Modules\Catalog\Models\BookingStatus;
use App\Modules\Trip\Models\Trip;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoatBooking extends Model
{
    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'canceled_date' => 'date',
            'refunded_date' => 'date',
            'newsletter_consent' => 'boolean',
            'total_amount' => 'decimal:3',
            'online_deposit' => 'decimal:3',
            'balance_to_pay' => 'decimal:3',
            'refunded_amount' => 'decimal:3',
        ];
    }

    /**
     * Boat reserved by this booking.
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    /**
     * Trip reserved by this booking.
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Current status of this booking.
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(BookingStatus::class, 'booking_status_id');
    }

    /**
     * Passenger counts and prices booked per passenger category.
     */
    public function passengerCategories(): HasMany
    {
        return $this->hasMany(BookingPassengerCategory::class, 'booking_id');
    }
}
