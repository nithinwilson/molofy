<?php

namespace App\Modules\Boat\Models;

use App\Modules\Catalog\Models\BoatType;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Equipment;
use App\Modules\Catalog\Models\Experience;
use App\Modules\Catalog\Models\Location;
use App\Modules\Provider\Models\Provider;
use App\Modules\Trip\Models\Trip;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Boat extends Model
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
            'languages_onboard' => 'array',
            'pets_allowed' => 'boolean',
        ];
    }

    /**
     * Provider that operates this boat.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Listing category for this boat.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Physical location of this boat.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Boat type for this listing.
     */
    public function boatType(): BelongsTo
    {
        return $this->belongsTo(BoatType::class);
    }

    /**
     * Experiences available on this boat.
     */
    public function experiences(): BelongsToMany
    {
        return $this->belongsToMany(Experience::class, 'boat_experience');
    }

    /**
     * Equipment available on this boat.
     */
    public function equipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'boat_equipment');
    }

    /**
     * Available tour dates for this boat.
     */
    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
