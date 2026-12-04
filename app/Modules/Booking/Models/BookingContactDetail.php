<?php

namespace App\Modules\Booking\Models;

use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingContactDetail extends Model
{
    use LogsModelActivity;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'newsletter_consent' => 'boolean',
        ];
    }

    /**
     * Booking these contact details belong to.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(BoatBooking::class, 'booking_id');
    }
}
