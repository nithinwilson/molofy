<?php

namespace App\Modules\Provider\Http\Controllers;

use App\Modules\Core\Http\Controllers\Controller;
use App\Modules\Provider\Models\Provider;
use Inertia\Inertia;
use Inertia\Response;

class ProviderController extends Controller
{
    /**
     * Display a listing of providers.
     */
    public function index(): Response
    {
        return Inertia::render('Providers/Index', [
            'providers' => Provider::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Provider $provider): array => [
                    'id' => $provider->id,
                    'name' => $provider->name,
                    'active' => (bool) $provider->active,
                ]),
        ]);
    }
}
