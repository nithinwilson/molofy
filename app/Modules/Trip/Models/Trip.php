<?php

namespace App\Modules\Trip\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Trip extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['name', 'description'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_date' => 'date',
            'to_date' => 'date',
            'canceled_date' => 'date',
        ];
    }

    /**
     * Boat this tour date belongs to.
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    /**
     * Per-passenger prices of this trip, one row per passenger category.
     */
    public function passengerPrices(): HasMany
    {
        return $this->hasMany(TripPassengerPrice::class);
    }

    /**
     * Active operators assigned to this trip.
     */
    public function operators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'trip_operators', 'trip_id', 'operator_id')
            ->wherePivot('active', true);
    }
}
