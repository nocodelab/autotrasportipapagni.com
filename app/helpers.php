<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('site_variant')) {
    /**
     * Variante grafica della pagina corrente: "d" (blu su bianco) o "d2" (bianco su blu, sotto /d2).
     */
    function site_variant(): string
    {
        $name = Route::currentRouteName();

        // senza rotta (pagina 404) decide l'indirizzo
        return $name === null
            ? (request()->is('d2', 'd2/*') ? 'd2' : 'd')
            : (str_starts_with($name, 'd2.') ? 'd2' : 'd');
    }
}

if (! function_exists('site_locale')) {
    /**
     * Lingua della pagina corrente ("it", "en"), impostata dal middleware SetLocale.
     */
    function site_locale(): string
    {
        return app()->getLocale();
    }
}

if (! function_exists('site_locales')) {
    /**
     * Lingue pubblicate (config/site.php → SITE_LOCALES), con nome, bandiera e codice og:locale.
     *
     * @return array<string, array{name: string, flag: string, og: string}>
     */
    function site_locales(): array
    {
        return array_intersect_key(config('site.supported_locales'), array_flip(config('site.locales')));
    }
}

if (! function_exists('site_url')) {
    /**
     * URL di una pagina del sito nella stessa variante (D o D2) della pagina corrente e nella lingua
     * indicata, o in quella corrente se non indicata. Per il selettore della lingua:
     * site_url($page, 'en') è la stessa pagina in inglese.
     */
    function site_url(string $page, ?string $locale = null): string
    {
        $locale ??= site_locale();
        $prefix = (site_variant() === 'd2' ? 'd2.' : '').($locale === config('site.default_locale') ? '' : $locale.'.');

        return route($prefix.$page);
    }
}
