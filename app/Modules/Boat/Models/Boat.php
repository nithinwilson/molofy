<?php

namespace App\Modules\Boat\Models;

use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Experience\Models\BoatDepositSetting;
use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Provider\Models\Provider;
use Database\Factories\BoatFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(BoatFactory::class)]
class Boat extends Model
{
    /** @use HasFactory<BoatFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'onboard_languages' => 'array',
            'pets_allowed' => 'boolean',
            'skipper_included' => 'boolean',
            'is_active' => 'boolean',
            'length_meters' => 'decimal:2',
            'width_meters' => 'decimal:2',
            'meeting_latitude' => 'decimal:6',
            'meeting_longitude' => 'decimal:6',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(BoatTranslation::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(BoatImage::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(
            BoatAmenityCatalog::class,
            'boat_amenities',
            'boat_id',
            'amenity_id',
        );
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(BoatExperience::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(BoatDeparture::class);
    }

    public function depositSettings(): HasMany
    {
        return $this->hasMany(BoatDepositSetting::class);
    }
}
