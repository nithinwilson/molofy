<?php

namespace App\Modules\Booking\Models;

use App\Modules\Catalog\Models\PassengerCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingContact extends Model
{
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
     * Booking this contact belongs to.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Passenger category associated with this booking contact.
     */
    public function passengerCategory(): BelongsTo
    {
        return $this->belongsTo(PassengerCategory::class);
    }
}
