<?php

use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\ApplyD2Theme;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
| Pagine del sito. Ogni pagina esiste in due varianti grafiche e in ogni lingua pubblicata:
|   D   → /, /azienda, …  ·  /en, /en/company, …          (blu su bianco)
|   D2  → /d2, /d2/azienda, …  ·  /d2/en, /d2/en/company   (la D con blu e bianco invertiti, generata al volo da App\Support\D2Theme)
| Lingue e indirizzi tradotti stanno in config/site.php. Nomi delle rotte: home, en.home, d2.home, d2.en.home.
| I link interni restano nella variante e nella lingua correnti grazie all'helper site_url().
*/
$site = function () {
    foreach (config('site.locales') as $locale) {
        $group = Route::middleware(SetLocale::class.':'.$locale);
        if ($locale !== config('site.default_locale')) {
            $group->prefix($locale)->name($locale.'.');
        }

        $group->group(function () use ($locale) {
            foreach (config('site.pages') as $name => $uris) {
                Route::view($uris[$locale], "site.$name", ['page' => $name])->name($name);
            }
        });
    }
};

Route::group([], $site);
Route::prefix('d2')->name('d2.')->middleware(ApplyD2Theme::class)->group($site);

// motori di ricerca: sitemap con le lingue pubblicate (robots.txt resta un file statico in public/:
// su Forge nginx lo serve direttamente, senza passare da Laravel)
Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

// invio dei moduli (contatto rapido della home e preventivo della pagina Contatti)
Route::post('richieste', [ContactRequestController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
