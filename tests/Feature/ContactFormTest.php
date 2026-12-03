<?php

namespace Tests\Feature;

use App\Mail\ContactRequestReceived;
use App\Models\ContactRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        config([
            'services.contact.to' => 'richieste@papagni.test',
            'services.recaptcha.site_key' => null,
            'services.recaptcha.secret_key' => null,
        ]);
    }

    private function quote(array $over = []): array
    {
        return array_merge([
            'form' => 'preventivo',
            'nome' => 'Mario Rossi',
            'email' => 'mario@example.test',
            'servizio' => 'Trasporto ADR',
            'ritiro' => 'Molfetta',
            'consegna' => 'Milano',
            'data' => '2026-12-15',
            'frequenza' => 'ricorrente',
            'adr' => '1',
            'privacy' => '1',
        ], $over);
    }

    public function test_contatto_rapido_della_home(): void
    {
        $this->postJson('/richieste', [
            'form' => 'contatto', 'nome' => 'Anna', 'email' => 'anna@example.test', 'messaggio' => 'Due pallet per Bari',
        ])->assertOk()->assertJsonPath('message', fn ($m) => str_starts_with($m, 'Grazie'));

        $this->assertDatabaseHas('contact_requests', ['type' => 'contatto', 'nome' => 'Anna', 'ritiro' => null]);
        Mail::assertSent(ContactRequestReceived::class, fn ($m) => $m->hasTo('richieste@papagni.test') && $m->hasReplyTo('anna@example.test'));
    }

    public function test_preventivo_completo(): void
    {
        $this->postJson('/richieste', $this->quote())->assertOk();

        $c = ContactRequest::sole();
        $this->assertTrue($c->isQuote());
        $this->assertTrue($c->adr);
        $this->assertFalse($c->haccp);
        $this->assertSame('ricorrente', $c->frequenza);
        $this->assertNotNull($c->privacy_accepted_at);
        $this->assertNotNull($c->notified_at);
    }

    public function test_errori_sotto_i_campi_con_i_testi_del_sito(): void
    {
        $this->postJson('/richieste', $this->quote(['nome' => '', 'email' => 'no', 'ritiro' => '', 'privacy' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'nome' => 'Inserite il vostro nome.',
                'email' => 'Inserite un indirizzo e-mail valido.',
                'ritiro' => 'Indicate da dove parte la merce.',
                'privacy' => 'Per inviare la richiesta serve il consenso.',
            ]);

        $this->postJson('/richieste', ['form' => 'contatto', 'nome' => 'A', 'email' => 'a@example.test'])
            ->assertJsonValidationErrors(['messaggio' => 'Scrivete due righe sulla spedizione.']);

        $this->assertDatabaseCount('contact_requests', 0);
        Mail::assertNothingSent();
    }

    public function test_modulo_inviato_dalla_versione_inglese(): void
    {
        // errori e conferma nella lingua della pagina, che arriva con il campo nascosto «locale»
        $this->postJson('/richieste', $this->quote(['locale' => 'en', 'nome' => '', 'servizio' => 'Altro']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nome' => 'Please enter your name.', 'servizio' => 'Please choose a service from the list.']);

        $this->postJson('/richieste', $this->quote(['locale' => 'en']))
            ->assertOk()
            ->assertJsonPath('message', fn ($m) => str_starts_with($m, 'Thank you'));

        // il servizio resta salvato in italiano; la richiesta ricorda la lingua
        $this->assertDatabaseHas('contact_requests', ['locale' => 'en', 'servizio' => 'Trasporto ADR']);

        // l'e-mail all'ufficio resta in italiano e avvisa di rispondere in inglese
        Mail::assertSent(ContactRequestReceived::class, function ($m) {
            $this->assertSame('it', $m->locale);
            $this->assertStringContainsString('rispondete in inglese', $m->render());

            return true;
        });
    }

    public function test_lingua_non_pubblicata_vale_come_italiano(): void
    {
        $this->postJson('/richieste', $this->quote(['locale' => 'fr', 'nome' => '']))
            ->assertJsonValidationErrors(['nome' => 'Inserite il vostro nome.']);

        $this->postJson('/richieste', $this->quote(['locale' => 'fr']))->assertOk();
        $this->assertSame('it', ContactRequest::sole()->locale);
    }

    public function test_senza_javascript_torna_alla_pagina_con_la_conferma(): void
    {
        $this->from('/contatti')->post('/richieste', $this->quote())
            ->assertRedirect(url('/contatti').'#preventivo')
            ->assertSessionHas('contact_status');
    }

    public function test_recaptcha_attivo(): void
    {
        config(['services.recaptcha.site_key' => 'site', 'services.recaptcha.secret_key' => 'secret', 'services.recaptcha.min_score' => 0.5]);

        Http::fake(['www.google.com/recaptcha/*' => Http::sequence()
            ->push(['success' => true, 'action' => 'preventivo', 'score' => 0.9])
            ->push(['success' => true, 'action' => 'preventivo', 'score' => 0.1])
            ->push(['success' => true, 'action' => 'contatto', 'score' => 0.9]),
        ]);

        // buon punteggio e azione giusta: passa e il punteggio resta salvato
        $this->postJson('/richieste', $this->quote(['g-recaptcha-response' => 'tok']))->assertOk();
        $this->assertSame(0.9, ContactRequest::sole()->recaptcha_score);

        // punteggio basso, azione sbagliata, token mancante: respinti
        $this->postJson('/richieste', $this->quote(['g-recaptcha-response' => 'tok']))->assertJsonValidationErrors('g-recaptcha-response');
        $this->postJson('/richieste', $this->quote(['g-recaptcha-response' => 'tok']))->assertJsonValidationErrors('g-recaptcha-response');
        $this->postJson('/richieste', $this->quote())->assertJsonValidationErrors('g-recaptcha-response');

        $this->assertDatabaseCount('contact_requests', 1);
    }

    public function test_richieste_cancellate_dopo_il_periodo_di_conservazione(): void
    {
        $this->postJson('/richieste', $this->quote())->assertOk();
        $this->postJson('/richieste', $this->quote(['email' => 'vecchia@example.test']))->assertOk();
        ContactRequest::where('email', 'vecchia@example.test')
            ->update(['created_at' => now()->subMonths(ContactRequest::RETENTION_MONTHS)->subDay()]);

        $this->artisan('model:prune', ['--model' => [ContactRequest::class]])->assertSuccessful();

        $this->assertDatabaseCount('contact_requests', 1);
        $this->assertDatabaseMissing('contact_requests', ['email' => 'vecchia@example.test']);
    }
}
