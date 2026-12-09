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

    /** @return BelongsTo<BoatPayment, $this> */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(BoatPayment::class, 'payment_id');
    }

    /** @return BelongsTo<BoatBookingCancellation, $this> */
    public function cancellation(): BelongsTo
    {
        return $this->belongsTo(BoatBookingCancellation::class, 'cancellation_id');
    }

    /** @return BelongsTo<User, $this> */
    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }
}
