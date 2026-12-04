<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Location extends Model
{
    use HasTranslations;
    use LogsModelActivity;

    public $timestamps = false;

    protected $guarded = [];

    public array $translatable = ['name', 'port_berth'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }
}
