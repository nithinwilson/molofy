<?php

namespace App\Modules\Payments\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Booking\Models\BoatBookingCancellation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatRefund extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'refunded_at' => 'datetime',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(BoatPayment::class, 'payment_id');
    }

    public function cancellation(): BelongsTo
    {
        return $this->belongsTo(BoatBookingCancellation::class, 'cancellation_id');
    }

    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }
}
