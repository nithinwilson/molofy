<?php

namespace App\Modules\Provider\Models;

use App\Modules\Boat\Models\Boat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Provider extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['name'];

    /**
     * Boats operated by this provider.
     */
    public function boats(): HasMany
    {
        return $this->hasMany(Boat::class);
    }
}
