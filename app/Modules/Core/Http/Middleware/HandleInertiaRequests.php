<?php

namespace App\Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Share Inertia request data such as auth, locale, and validation errors.
 */
class HandleInertiaRequests
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        Inertia::setRootView('app');

        Inertia::share([
            'auth' => fn () => [
                'user' => $request->user(),
                'permissions' => $request->user()?->getAllPermissions()->pluck('name')->values()->all() ?? [],
            ],
            'locale' => fn () => App::getLocale(),
            'locales' => fn () => $this->availableLocales(),
            'errors' => function () {
                return session('errors') ? session('errors')->getBag('default')->getMessages() : new \stdClass;
            },
        ]);

        return $next($request);
    }

    /**
     * Return supported locales formatted for the frontend.
     *
     * @return list<array{code: string, name: string, dir: string}>
     */
    protected function availableLocales(): array
    {
        /** @var array<string, array{name: string, dir: string}> $supported */
        $supported = config('localization.supported_locales', []);

        $locales = [];

        foreach ($supported as $code => $meta) {
            $locales[] = [
                'code' => $code,
                'name' => $meta['name'],
                'dir' => $meta['dir'],
            ];
        }

        return $locales;
    }
}
