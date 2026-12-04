<?php

namespace Database\Seeders\Concerns;

/**
 * Builds Spatie translation arrays for locales in config/localization.php.
 * Missing locale values fall back to app.fallback_locale, then app.locale, then the first value.
 */
trait SeedsTranslations
{
    /**
     * Return configured locale codes.
     */
    protected function locales(): array
    {
        return array_keys(config('localization.supported_locales', []));
    }

    /**
     * Normalize a locale => value map to every supported locale.
     *
     * @param  array<string, string>  $values
     * @return array<string, string>
     */
    protected function tr(array $values): array
    {
        $fallback = $values[config('app.fallback_locale')]
            ?? $values[config('app.locale')]
            ?? reset($values);

        $out = [];
        foreach ($this->locales() as $locale) {
            $out[$locale] = $values[$locale] ?? $fallback;
        }

        return $out;
    }
}
