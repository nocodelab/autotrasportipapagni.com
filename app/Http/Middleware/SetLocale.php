<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pagine del sito: imposta la lingua della richiesta, passata come parametro dal gruppo di rotte
 * (SetLocale:it, SetLocale:en). La lingua la decide solo l'indirizzo, mai il browser.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
