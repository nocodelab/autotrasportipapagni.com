<?php

namespace App\Http\Requests;

use App\Models\ContactRequest;
use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * I due moduli del sito:
 *  - «contatto»: richiesta rapida in fondo alla home;
 *  - «preventivo»: modulo completo della pagina Contatti (dati della spedizione e consenso privacy).
 * I messaggi d'errore sono quelli dei prototipi, mostrati sotto il campo, nella lingua della pagina
 * da cui parte il modulo (campo nascosto «locale», vedi prepareForValidation).
 */
class ContactRequestStore extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function isQuote(): bool
    {
        return $this->input('form') === ContactRequest::TYPE_QUOTE;
    }

    protected function prepareForValidation(): void
    {
        // la rotta POST è unica per tutte le lingue: la lingua arriva dal modulo e vale per gli errori
        // di convalida, per il messaggio di conferma e per la colonna «locale» della richiesta
        $locale = $this->input('locale');
        if (is_string($locale) && in_array($locale, config('site.locales'), true)) {
            app()->setLocale($locale);
        }

        $this->merge([
            'adr' => $this->boolean('adr'),
            'haccp' => $this->boolean('haccp'),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'form' => ['required', Rule::in([ContactRequest::TYPE_CONTACT, ContactRequest::TYPE_QUOTE])],
            'nome' => ['required', 'string', 'max:150'],
            'azienda' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'servizio' => ['nullable', Rule::in(ContactRequest::SERVICES)],
            'messaggio' => [$this->isQuote() ? 'nullable' : 'required', 'string', 'max:5000'],
            // con reCAPTCHA attivo il token è obbligatorio: senza «required» un invio privo del campo salterebbe la verifica
            'g-recaptcha-response' => [Recaptcha::enabled() ? 'required' : 'nullable', new Recaptcha($this->isQuote() ? 'preventivo' : 'contatto')],
        ];

        if ($this->isQuote()) {
            $rules += [
                'ritiro' => ['required', 'string', 'max:150'],
                'consegna' => ['required', 'string', 'max:150'],
                'merce' => ['nullable', 'string', 'max:190'],
                'quantita' => ['nullable', 'string', 'max:50'],
                'peso' => ['nullable', 'string', 'max:50'],
                'data' => ['nullable', 'date'],
                'frequenza' => ['nullable', Rule::in(['singola', 'ricorrente'])],
                'adr' => ['boolean'],
                'haccp' => ['boolean'],
                'privacy' => ['accepted'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nome.required' => __('site.form.errors.name'),
            'email.required' => __('site.form.errors.email'),
            'email.email' => __('site.form.errors.email'),
            'messaggio.required' => __('site.form.errors.message'),
            'ritiro.required' => __('site.form.errors.pickup'),
            'consegna.required' => __('site.form.errors.delivery'),
            'data.date' => __('site.form.errors.date'),
            'privacy.accepted' => __('site.form.errors.privacy'),
            '*.max' => __('site.form.errors.too_long'),
            'servizio.in' => __('site.form.errors.service'),
            'g-recaptcha-response.required' => __('site.form.errors.recaptcha'),
            // campi nascosti o a scelta fissa: un errore qui vuol dire un modulo manomesso o una pagina vecchia
            '*.required' => __('site.form.errors.invalid'),
            '*.in' => __('site.form.errors.invalid'),
            '*.boolean' => __('site.form.errors.invalid'),
        ];
    }
}
