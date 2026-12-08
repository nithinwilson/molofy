<?php

namespace App\Modules\Boat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatImage extends Model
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

    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }
}
