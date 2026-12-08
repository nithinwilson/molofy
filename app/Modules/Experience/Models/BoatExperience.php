<?php

namespace App\Modules\Experience\Models;

use App\Modules\Boat\Models\Boat;
use Database\Factories\BoatExperienceFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(BoatExperienceFactory::class)]
class BoatExperience extends Model
{
    /** @use HasFactory<BoatExperienceFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(BoatExperienceTranslation::class, 'experience_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(BoatExperienceImage::class, 'experience_id');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(BoatExperienceCategory::class, 'experience_id');
    }

    public function seasons(): HasMany
    {
        return $this->hasMany(BoatExperienceSeason::class, 'experience_id');
    }

    public function depositSettings(): HasMany
    {
        return $this->hasMany(BoatDepositSetting::class, 'experience_id');
    }

    public function departureSchedules(): HasMany
    {
        return $this->hasMany(BoatDepartureSchedule::class, 'experience_id');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(BoatDeparture::class, 'experience_id');
    }
}
