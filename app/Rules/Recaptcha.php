<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Verifica lato server del token di Google reCAPTCHA v3.
 *
 * Il token è valido se Google lo riconosce, se l'azione è quella attesa e se il punteggio
 * raggiunge services.recaptcha.min_score. Senza chiavi configurate la verifica è spenta
 * (utile in locale e nei test); in produzione le chiavi vanno impostate.
 */
class Recaptcha implements ValidationRule
{
    public function __construct(private readonly string $action) {}

    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key')) && filled(config('services.recaptcha.secret_key'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::enabled()) {
            return;
        }

        $message = __('site.form.errors.recaptcha');

        if (! is_string($value) || $value === '') {
            $fail($message);

            return;
        }

        try {
            $result = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ])->json();
        } catch (Throwable $e) {
            report($e);
            $fail($message);

            return;
        }

        $score = isset($result['score']) ? (float) $result['score'] : null;
        request()->attributes->set('recaptcha_score', $score); // salvato insieme alla richiesta

        $ok = ($result['success'] ?? false) === true
            && ($result['action'] ?? null) === $this->action
            && ($score ?? 0) >= (float) config('services.recaptcha.min_score', 0.5);

        if (! $ok) {
            Log::info('reCAPTCHA respinto', [
                'action' => $result['action'] ?? null,
                'score' => $score,
                'errors' => $result['error-codes'] ?? [],
            ]);
            $fail($message);
        }
    }
}
