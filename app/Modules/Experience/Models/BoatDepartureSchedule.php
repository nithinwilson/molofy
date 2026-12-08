<?php

namespace App\Modules\Experience\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoatDepartureSchedule extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'days_of_week' => 'array',
            'valid_from' => 'date',
            'valid_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function experience(): BelongsTo
    {
        return $this->belongsTo(BoatExperience::class, 'experience_id');
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(BoatExperienceSeason::class, 'season_id');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(BoatDeparture::class, 'schedule_id');
    }
}
