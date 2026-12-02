<?php

use App\Modules\Auth\Providers\FortifyServiceProvider;
use App\Modules\Core\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
];
