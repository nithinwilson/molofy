<?php

namespace App\Modules\Trip\Models;

use App\Modules\Catalog\Models\PassengerCategory;
use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripPassengerPrice extends Model
{
    use LogsModelActivity;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:3',
        ];
    }

    /**
     * Trip this price belongs to.
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Passenger category this price applies to.
     */
    public function passengerCategory(): BelongsTo
    {
        return $this->belongsTo(PassengerCategory::class);
    }

    /**
     * Season this price applies to.
     */
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }
}
