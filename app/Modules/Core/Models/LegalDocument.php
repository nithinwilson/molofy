<?php

namespace App\Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;

class LegalDocument extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
