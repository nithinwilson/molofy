<?php

namespace App\Modules\Booking\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Core\Concerns\LogsModelActivity;
use App\Modules\Experience\Models\Departure;
use App\Modules\Experience\Models\Season;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BoatBooking extends Model
{
    use LogsModelActivity;

    public const STATUSES = ['pending', 'confirmed', 'onboarded', 'cancelled', 'refunded'];

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'canceled_date' => 'date',
            'checked_in_at' => 'datetime',
            'total_amount' => 'decimal:3',
            'online_deposit' => 'decimal:3',
            'balance_to_pay' => 'decimal:3',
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
     * Departure reserved by this booking.
     */
    public function departure(): BelongsTo
    {
        return $this->belongsTo(Departure::class);
    }

    /**
     * Season applied to the experience price.
     */
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    /**
     * Operator who handled this booking.
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * Passenger counts and amounts booked per passenger category.
     */
    public function passengerCategories(): HasMany
    {
        return $this->hasMany(BookingPassengerCategory::class, 'booking_id');
    }

    /**
     * Contact details of the person who made the booking.
     */
    public function contact(): HasOne
    {
        return $this->hasOne(BookingContactDetail::class, 'booking_id');
    }
}
