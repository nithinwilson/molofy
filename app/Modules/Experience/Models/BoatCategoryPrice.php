<?php

namespace App\Modules\Experience\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatCategoryPrice extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'price' => 'decimal:2',
        ];
    }

    public function experienceCategory(): BelongsTo
    {
        return $this->belongsTo(BoatExperienceCategory::class, 'experience_category_id');
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(BoatExperienceSeason::class, 'season_id');
    }
}
