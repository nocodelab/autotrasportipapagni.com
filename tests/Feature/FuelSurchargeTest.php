<?php

namespace Tests\Feature;

use App\Filament\Resources\FuelSurcharges\Pages\EditFuelSurcharge;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Mail\FuelSurchargeCalculated;
use App\Models\DieselPrice;
use App\Models\FuelSurcharge;
use App\Models\User;
use App\Services\FuelSurcharge\FuelSurchargeCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class FuelSurchargeTest extends TestCase
{
    use RefreshDatabase;

    private function fakeMase(array $rows): void
    {
        $csv = "ANNO,CODICE_MESE,NOME_MESE,CODICE_PRODOTTO,NOME_PRODOTTO,PREZZO,IVA,ACCISA,NETTO\n";
        foreach ($rows as [$y, $m, $p]) {
            $csv .= "{$y},{$m},X,2,Gasolio auto,\"{$p}\",\"1\",\"1\",\"1\"\n";
        }
        Http::fake(['sisen.mase.gov.it/*' => Http::response($csv)]);
    }

    private static function fs(float $price): float
    {
        return (new FuelSurchargeCalculator)->fromPrice($price);
    }

    public function test_la_sincronizzazione_crea_i_mesi_nuovi_e_rispetta_sovrascritture_e_blocco(): void
    {
        $this->travelTo('2026-12-10');
        // dicembre è cominciato (bloccato); gennaio no; novembre è sovrascritto dall'admin
        FuelSurcharge::create(['month' => '2026-11-01', 'formula_value' => 22.42, 'override_value' => 30.0, 'override_note' => 'prova']);
        FuelSurcharge::create(['month' => '2026-12-01', 'formula_value' => 22.40]);
        FuelSurcharge::create(['month' => '2027-01-01', 'formula_value' => 1.00]);
        // il Ministero ha rivisto ottobre e pubblicato novembre
        $this->fakeMase([[2026, 9, '2.248,00'], [2026, 10, '2.300,00'], [2026, 11, '2.100,00'], [2026, 12, '2.000,00']]);

        $this->artisan('fuel-surcharge:sync')->assertSuccessful();

        $this->assertSame(4, DieselPrice::count());
        $month = fn (string $m) => FuelSurcharge::whereDate('month', $m)->sole();
        $this->assertSame(30.0, $month('2026-11-01')->value);                    // sovrascrittura intatta
        $this->assertSame(22.40, $month('2026-12-01')->formula_value);           // bloccato: la revisione non passa
        $this->assertSame(self::fs(2.1), $month('2027-01-01')->formula_value);   // non ancora cominciato: aggiornato
        $this->assertSame(self::fs(2.0), $month('2027-02-01')->value);           // nuovo, dalla formula
        $this->assertFalse($month('2027-02-01')->isOverridden());

        // rilanciata non cambia nulla
        $this->artisan('fuel-surcharge:sync')->assertSuccessful();
        $this->assertSame(4, FuelSurcharge::count());
    }

    public function test_il_mese_nuovo_arriva_per_email_a_chi_riceve_le_comunicazioni(): void
    {
        Mail::fake();
        $this->travelTo('2026-12-10');
        $admin = User::factory()->create(['receives_communications' => true]);
        User::factory()->create(); // senza spunta
        FuelSurcharge::create(['month' => '2027-01-01', 'formula_value' => 1.00]);
        $this->fakeMase([[2026, 11, '2.100,00'], [2026, 12, '2.000,00']]);

        $this->artisan('fuel-surcharge:sync')->assertSuccessful();

        // solo febbraio è nuovo (gennaio c'era già ed è solo aggiornato), solo all'utente con la spunta
        Mail::assertSent(FuelSurchargeCalculated::class, 1);
        Mail::assertSent(FuelSurchargeCalculated::class, function (FuelSurchargeCalculated $mail) use ($admin) {
            $percent = FuelSurcharge::formatPercent(self::fs(2.0)).'%';

            return $mail->hasTo($admin->email)
                && count($mail->to) === 1
                && $mail->surcharge->month->format('Y-m') === '2027-02'
                && $mail->envelope()->subject === "Fuel Surcharge di Febbraio 2027: {$percent} da applicare"
                && str_contains($mail->render(), $percent);
        });

        // rilanciata non c'è niente di nuovo: nessuna e-mail
        $this->artisan('fuel-surcharge:sync')->assertSuccessful();
        Mail::assertSent(FuelSurchargeCalculated::class, 1);
    }

    public function test_senza_destinatari_non_parte_nessuna_email(): void
    {
        Mail::fake();
        $this->travelTo('2026-12-10');
        User::factory()->create(); // nessuno con la spunta
        $this->fakeMase([[2026, 12, '2.000,00']]);
        $this->artisan('fuel-surcharge:sync')->assertSuccessful();
        Mail::assertNothingSent();
    }

    public function test_con_la_sincronizzazione_fallita_non_parte_nessuna_email(): void
    {
        Mail::fake();
        User::factory()->create(['receives_communications' => true]);
        Http::fake(['sisen.mase.gov.it/*' => Http::response('', 500)]);
        $this->artisan('fuel-surcharge:sync')->assertFailed();
        Mail::assertNothingSent();
    }

    public function test_la_spunta_ricevi_comunicazioni_si_attiva_dal_backend(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm(['receives_communications' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($user->fresh()->receives_communications);
        $this->assertTrue($user->fresh()->password === $user->password); // password vuota: non cambia
    }

    public function test_la_pagina_del_sito_mostra_la_formula_o_la_sovrascrittura(): void
    {
        $this->travelTo('2026-12-10');
        FuelSurcharge::create(['month' => '2026-09-01', 'formula_value' => 17.27]);
        FuelSurcharge::create(['month' => '2026-11-01', 'formula_value' => 22.42]);
        FuelSurcharge::create(['month' => '2026-12-01', 'formula_value' => 22.40, 'override_value' => 21.00, 'override_note' => 'prova']);

        $this->get('/fuel-surcharge')->assertOk()
            ->assertSee('Mese in corso')->assertSee('21,00')->assertDontSee('22,40')
            ->assertSee('Mese scorso')->assertSee('22,42')
            ->assertSee('Mancano ottobre 2026', false);
        $this->get('/d2/fuel-surcharge')->assertOk()->assertSee('21,00');
    }

    public function test_sovrascrivere_e_tornare_alla_formula_dal_backend(): void
    {
        $this->actingAs(User::factory()->create());
        $fs = FuelSurcharge::create(['month' => '2026-08-01', 'formula_value' => 15.56, 'diesel_price' => 1.95353]);

        // senza motivo non si salva
        Livewire::test(EditFuelSurcharge::class, ['record' => $fs->getRouteKey()])
            ->fillForm(['overridden' => true, 'override_value' => 16.56, 'override_note' => ''])
            ->call('save')
            ->assertHasFormErrors(['override_note' => 'required']);

        Livewire::test(EditFuelSurcharge::class, ['record' => $fs->getRouteKey()])
            ->fillForm(['overridden' => true, 'override_value' => 16.56, 'override_note' => 'valore concordato'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame(16.56, $fs->fresh()->value);

        Livewire::test(EditFuelSurcharge::class, ['record' => $fs->getRouteKey()])->callAction('backToFormula');
        $this->assertSame(15.56, $fs->fresh()->value);
        $this->assertNull($fs->fresh()->override_note);

        // spegnere l'interruttore e salvare toglie la sovrascrittura
        $fs->update(['override_value' => 20, 'override_note' => 'x']);
        Livewire::test(EditFuelSurcharge::class, ['record' => $fs->getRouteKey()])
            ->fillForm(['overridden' => false])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertFalse($fs->fresh()->isOverridden());
    }

    public function test_le_pagine_del_backend_si_aprono(): void
    {
        $this->actingAs($user = User::factory()->create());
        $fs = FuelSurcharge::create(['month' => '2026-12-01', 'formula_value' => 22.40, 'override_value' => 21.0, 'override_note' => 'x']);

        foreach (['/admin', '/admin/fuel-surcharges', "/admin/fuel-surcharges/{$fs->id}/edit", '/admin/diesel-prices', '/admin/contact-requests', '/admin/users', '/admin/users/create', "/admin/users/{$user->id}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/fuel-surcharges/create')->assertNotFound();
    }
}
