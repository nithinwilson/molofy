<?php

namespace App\Modules\Core\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolve and apply the active application locale for each request.
 */
class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->resolveLocale($request);

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }

    /**
     * Resolve the best supported locale from user, session, cookie, or default config.
     */
    protected function resolveLocale(Request $request): string
    {
        /** @var array<string, array{name: string, dir: string}> $supportedLocales */
        $supportedLocales = config('localization.supported_locales', []);
        $supportedCodes = array_keys($supportedLocales);
        $fallback = (string) config('app.locale', 'de');

        $candidates = [
            $request->user()?->locale,
            $request->hasSession() ? $request->session()->get('locale') : null,
            $request->cookie('locale'),
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && in_array($candidate, $supportedCodes, true)) {
                return $candidate;
            }
        }

        return in_array($fallback, $supportedCodes, true) ? $fallback : 'de';
    }
}
