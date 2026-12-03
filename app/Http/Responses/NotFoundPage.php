<?php

namespace App\Http\Responses;

use App\Support\D2Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pagina 404 del sito, nella lingua e nella variante (D o D2) dell'indirizzo richiesto.
 *
 * Un indirizzo inesistente non ha una rotta, quindi né SetLocale né ApplyD2Theme partono: lingua e
 * variante si ricavano qui dal percorso (/d2/en/xyz → D2 in inglese). Le richieste JSON e quelle del
 * pannello Filament tengono la 404 predefinita di Laravel.
 */
class NotFoundPage
{
    public static function render(Request $request): ?Response
    {
        if ($request->expectsJson() || $request->is('admin', 'admin/*', 'livewire/*', 'filament/*')) {
            return null;
        }

        $segments = $request->segments();
        $d2 = ($segments[0] ?? null) === 'd2';
        if ($d2) {
            array_shift($segments);
        }

        $locale = in_array($segments[0] ?? null, config('site.locales'), true) ? $segments[0] : config('site.default_locale');
        app()->setLocale($locale);
        Carbon::setLocale($locale);

        $response = response()->view('site.not-found', ['page' => null], 404);

        return $d2 ? $response->setContent(D2Theme::transform((string) $response->getContent())) : $response;
    }
}
