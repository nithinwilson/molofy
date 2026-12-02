<?php

namespace App\Modules\Trip\Models;

use App\Modules\Boat\Models\Boat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class Trip extends Model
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
            'tour_date' => 'date',
        ];
    }

    /**
     * Boat this tour date belongs to.
     */
    public function boat(): BelongsTo
    {
        return $this->belongsTo(Boat::class);
    }
}
