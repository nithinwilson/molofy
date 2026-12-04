<?php

namespace App\Modules\Trip\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Catalog\Models\Location;
use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Trip extends Model
{
    use HasTranslations;
    use LogsModelActivity;

    protected $guarded = [];

    public array $translatable = ['title', 'subtitle', 'description', 'itenary', 'meeting_point_details'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'languages_onboard' => 'array',
            'included_services' => 'array',
            'not_included_services' => 'array',
            'requirements' => 'array',
        ];
    }

    /**
     * Boat this trip is operated with.
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    /**
     * Location the trip departs from.
     */
    public function departureLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'departure_location_id');
    }

    /**
     * Scheduled departures of this trip.
     */
    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class);
    }

    /**
     * Per-passenger prices of this trip, one row per passenger category and season.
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
