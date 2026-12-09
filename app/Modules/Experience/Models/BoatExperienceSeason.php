<?php

namespace App\Modules\Experience\Models;

use App\Modules\Experience\Database\Factories\BoatExperienceSeasonFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[UseFactory(BoatExperienceSeasonFactory::class)]
class BoatExperienceSeason extends Model
{
    /** @use HasFactory<BoatExperienceSeasonFactory> */
    use HasFactory;

    use HasTranslations;

    protected $guarded = [];

    /** @var list<string> */
    public array $translatable = [
        'name',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<BoatExperience, $this> */
    public function experience(): BelongsTo
    {
        return $this->belongsTo(BoatExperience::class, 'experience_id');
    }

    /** @return HasMany<BoatCategoryPrice, $this> */
    public function prices(): HasMany
    {
        return $this->hasMany(BoatCategoryPrice::class, 'season_id');
    }
}
