<?php

namespace App\Modules\Setting\Models;

use App\Modules\Core\Concerns\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PassengerCategory extends Model
{
    use HasTranslations;
    use LogsModelActivity;

    public $timestamps = false;

    protected $guarded = [];

    public array $translatable = ['name'];
}
