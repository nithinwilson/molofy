<?php

namespace App\Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Share Inertia request data such as route info, locale, and translations.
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
            'translations' => Inertia::once(fn () => $this->translations(App::getLocale()))
                ->as('translations.'.App::getLocale()),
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

    /**
     * Load JSON translations for the active locale with English fallback.
     *
     * @return array<string, string>
     */
    protected function translations(string $locale): array
    {
        $fallback = (string) config('app.fallback_locale', 'en');
        $messages = $this->loadJsonTranslations($fallback);

        if ($locale !== $fallback) {
            $messages = array_merge($messages, $this->loadJsonTranslations($locale));
        }

        return $messages;
    }

    /**
     * Read and decode a single locale JSON file if it exists.
     *
     * @return array<string, string>
     */
    protected function loadJsonTranslations(string $locale): array
    {
        $path = lang_path("{$locale}.json");

        if (! File::exists($path)) {
            return [];
        }

        /** @var mixed $decoded */
        $decoded = json_decode(File::get($path), true);

        if (! is_array($decoded)) {
            return [];
        }

        /** @var array<string, string> $decoded */
        return $decoded;
    }
}
