<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequestStore;
use App\Mail\ContactRequestReceived;
use App\Models\ContactRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactRequestController extends Controller
{
    public function store(ContactRequestStore $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $quote = $request->isQuote();

        $contact = ContactRequest::create([
            'type' => $data['form'],
            'locale' => app()->getLocale(), // impostata da ContactRequestStore in base al modulo
            'nome' => $data['nome'],
            'azienda' => $data['azienda'] ?? null,
            'email' => $data['email'],
            'telefono' => $data['telefono'] ?? null,
            'servizio' => $data['servizio'] ?? null,
            'messaggio' => $data['messaggio'] ?? null,
            'ritiro' => $quote ? $data['ritiro'] : null,
            'consegna' => $quote ? $data['consegna'] : null,
            'merce' => $quote ? ($data['merce'] ?? null) : null,
            'quantita' => $quote ? ($data['quantita'] ?? null) : null,
            'peso' => $quote ? ($data['peso'] ?? null) : null,
            'data_ritiro' => $quote ? ($data['data'] ?? null) : null,
            'frequenza' => $quote ? ($data['frequenza'] ?? null) : null,
            'adr' => $quote && $data['adr'],
            'haccp' => $quote && $data['haccp'],
            'privacy_accepted_at' => $quote ? now() : null,
            'recaptcha_score' => request()->attributes->get('recaptcha_score'), // messo dalla regola Recaptcha
            'page_url' => substr((string) $request->headers->get('referer'), 0, 500) ?: null,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500) ?: null,
        ]);

        // la richiesta è già salvata: se la posta non parte, resta comunque nel backend
        if ($to = config('services.contact.to')) {
            try {
                Mail::to($to)->locale('it')->send(new ContactRequestReceived($contact)); // l'ufficio legge in italiano
                $contact->forceFill(['notified_at' => now()])->save();
            } catch (Throwable $e) {
                report($e);
            }
        }

        $thanks = __('site.form.thanks');

        if ($request->expectsJson()) {
            return response()->json(['message' => $thanks]);
        }

        return redirect()
            ->to(url()->previous().($quote ? '#preventivo' : '#contatti'))
            ->with('contact_status', $thanks);
    }
}
