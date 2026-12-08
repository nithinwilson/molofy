<?php

namespace App\Modules\Boat\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BoatAmenityCatalog extends Model
{
    protected $table = 'boat_amenities_catalog';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'name_translations' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function boats(): BelongsToMany
    {
        return $this->belongsToMany(
            Boat::class,
            'boat_amenities',
            'amenity_id',
            'boat_id',
        );
    }
}
