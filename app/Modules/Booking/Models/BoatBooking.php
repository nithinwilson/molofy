<?php

namespace App\Modules\Booking\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Payments\Models\BoatPayment;
use Database\Factories\BoatBookingFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UseFactory(BoatBookingFactory::class)]
class BoatBooking extends Model
{
    /** @use HasFactory<BoatBookingFactory> */
    use HasFactory;

    protected $guarded = [];

    protected $hidden = [
        'secure_token_hash',
        'secure_token_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'deposit_percentage' => 'decimal:2',
            'deposit_fixed_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'balance_amount' => 'decimal:2',
            'free_cancel_until' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function departure(): BelongsTo
    {
        return $this->belongsTo(BoatDeparture::class, 'departure_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BoatBookingItem::class, 'booking_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(BoatPayment::class, 'booking_id');
    }

    public function holds(): HasMany
    {
        return $this->hasMany(BoatBookingHold::class, 'booking_id');
    }

    public function moves(): HasMany
    {
        return $this->hasMany(BoatBookingMove::class, 'booking_id');
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(BoatBookingCheckIn::class, 'booking_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(BoatBookingNote::class, 'booking_id');
    }

    public function consents(): HasMany
    {
        return $this->hasMany(BoatBookingConsent::class, 'booking_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(BoatEmailNotification::class, 'booking_id');
    }

    public function ticket(): HasOne
    {
        return $this->hasOne(BoatBookingTicket::class, 'booking_id');
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(BoatBookingCancellation::class, 'booking_id');
    }
}
