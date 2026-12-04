<?php

namespace App\Modules\Boat\Models;

use App\Modules\Catalog\Models\BoatType;
use App\Modules\Catalog\Models\Equipment;
use App\Modules\Core\Concerns\LogsModelActivity;
use App\Modules\Experience\Models\Experience;
use App\Modules\Provider\Models\Provider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Boat extends Model
{
    use HasTranslations;
    use LogsModelActivity;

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
            'skipper_included' => 'boolean',
            'status' => 'boolean',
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
     * Boat type for this listing.
     */
    public function boatType(): BelongsTo
    {
        return $this->belongsTo(BoatType::class);
    }

    /**
     * Equipment available on this boat.
     */
    public function equipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'boat_equipment');
    }

    /**
     * Experiences offered on this boat.
     */
    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class);
    }
}
