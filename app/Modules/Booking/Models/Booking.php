<?php

namespace App\Modules\Booking\Models;

use App\Modules\Boat\Models\Boat;
use App\Modules\Provider\Models\Provider;
use App\Modules\Trip\Models\Trip;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'total_amount' => 'decimal:2',
            'online_deposit' => 'decimal:2',
            'balance_to_pay' => 'decimal:2',
        ];
    }

    /**
     * Provider for this booking.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Boat reserved by this booking.
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    /**
     * Tour slot reserved by this booking.
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Contact details for the person making the booking.
     */
    public function contact(): HasOne
    {
        return $this->hasOne(BookingContact::class);
    }
}
