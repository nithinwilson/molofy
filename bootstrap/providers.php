<?php

use App\Modules\Auth\Providers\FortifyServiceProvider;
use App\Modules\Core\Providers\AppServiceProvider;
use App\Modules\Core\Providers\ModuleServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    ModuleServiceProvider::class,
];
