<?php

use App\Http\Responses\NotFoundPage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // davanti c'è Cloudflare, che parla con l'origine in HTTP: senza fidarsi del proxy Laravel
        // crede di essere in http:// (URL generati in http → mixed content) e vede l'IP di Cloudflare
        // al posto di quello del visitatore (limite dei moduli contatti). L'host resta quello della richiesta.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PORT | Request::HEADER_X_FORWARDED_PROTO,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // indirizzi inesistenti: la 404 del sito, nella lingua e nella variante dell'indirizzo
        $exceptions->render(fn (NotFoundHttpException $e, Request $request) => NotFoundPage::render($request));

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
