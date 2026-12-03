<?php

namespace App\Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Experience extends Model
{
    use HasTranslations;

    public $timestamps = false;

    protected $guarded = [];

    public array $translatable = ['name'];
}
