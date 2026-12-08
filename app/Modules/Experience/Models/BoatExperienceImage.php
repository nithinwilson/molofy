<?php

namespace App\Modules\Experience\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatExperienceImage extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'alt_text_translations' => 'array',
            'is_primary' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    public function experience(): BelongsTo
    {
        return $this->belongsTo(BoatExperience::class, 'experience_id');
    }
}
