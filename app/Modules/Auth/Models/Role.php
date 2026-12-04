<?php

namespace App\Modules\Auth\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Translatable\HasTranslations;

class Role extends SpatieRole
{
    use HasTranslations;

    public array $translatable = ['label'];
}
