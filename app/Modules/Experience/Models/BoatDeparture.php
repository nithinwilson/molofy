<?php

namespace App\Modules\Experience\Models;

use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Booking\Models\BoatBookingCancellation;
use App\Modules\Booking\Models\BoatBookingCheckIn;
use App\Modules\Booking\Models\BoatBookingHold;
use App\Modules\Booking\Models\BoatBookingMove;
use Database\Factories\BoatDepartureFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(BoatDepartureFactory::class)]
class BoatDeparture extends Model
{
    /** @use HasFactory<BoatDepartureFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'return_at' => 'datetime',
        ];
    }

    public function experience(): BelongsTo
    {
        return $this->belongsTo(BoatExperience::class, 'experience_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(BoatDepartureSchedule::class, 'schedule_id');
    }

    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(BoatBooking::class, 'departure_id');
    }

    public function holds(): HasMany
    {
        return $this->hasMany(BoatBookingHold::class, 'departure_id');
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(BoatBookingCancellation::class, 'departure_id');
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(BoatBookingCheckIn::class, 'departure_id');
    }

    public function movesFrom(): HasMany
    {
        return $this->hasMany(BoatBookingMove::class, 'old_departure_id');
    }

    public function movesTo(): HasMany
    {
        return $this->hasMany(BoatBookingMove::class, 'new_departure_id');
    }
}
