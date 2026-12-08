<?php

namespace App\Modules\Boat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoatTranslation extends Model
{
    protected $guarded = [];

    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }
}
