<?php

namespace App\Http\Middleware;

use App\Support\D2Theme;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rotte /d2/…: la pagina D viene ricolorata in D2 (blu e bianco invertiti) prima di partire.
 */
class ApplyD2Theme
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $type = (string) $response->headers->get('Content-Type');
        if ($response->isSuccessful() && str_contains($type, 'text/html') && is_string($content = $response->getContent())) {
            $response->setContent(D2Theme::transform($content));
        }

        return $response;
    }
}
