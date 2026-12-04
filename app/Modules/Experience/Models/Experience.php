<?php

namespace App\Modules\Experience\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Catalog\Models\Location;
use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Experience extends Model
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
     * Boat this experience is operated with.
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    /**
     * Location the experience departs from.
     */
    public function departureLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'departure_location_id');
    }

    /**
     * Scheduled departures of this experience.
     */
    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class);
    }

    /**
     * Per-passenger prices of this experience, one row per passenger category and season.
     */
    public function passengerPrices(): HasMany
    {
        return $this->hasMany(ExperiencePassengerPrice::class);
    }

    /**
     * Active operators assigned to this experience.
     */
    public function operators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'experience_operators', 'experience_id', 'operator_id')
            ->wherePivot('active', true);
    }
}
