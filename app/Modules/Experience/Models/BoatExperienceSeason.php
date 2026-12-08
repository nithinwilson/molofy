<?php

namespace App\Modules\Experience\Models;

use Database\Factories\BoatExperienceSeasonFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(BoatExperienceSeasonFactory::class)]
class BoatExperienceSeason extends Model
{
    /** @use HasFactory<BoatExperienceSeasonFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function experience(): BelongsTo
    {
        return $this->belongsTo(BoatExperience::class, 'experience_id');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(BoatCategoryPrice::class, 'season_id');
    }

    public function departureSchedules(): HasMany
    {
        return $this->hasMany(BoatDepartureSchedule::class, 'season_id');
    }
}
