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
     *
     * @return list<string>
     */
    protected function locales(): array
    {
        $supported = config('localization.supported_locales', []);

        return is_array($supported) ? array_map('strval', array_keys($supported)) : [];
    }

    /**
     * Normalize a locale => value map to every supported locale.
     *
     * @param  array<string, string>  $values
     * @return array<string, string>
     */
    protected function tr(array $values): array
    {
        $first = reset($values);
        $fallback = $values[config('app.fallback_locale')]
            ?? $values[config('app.locale')]
            ?? ($first !== false ? $first : '');

        $out = [];
        foreach ($this->locales() as $locale) {
            $out[$locale] = $values[$locale] ?? $fallback;
        }

        return $out;
    }
}
