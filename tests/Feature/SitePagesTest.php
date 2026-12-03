<?php

namespace Tests\Feature;

use App\Models\FuelSurcharge;
use App\Support\D2Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], ['/', '/azienda', '/parco-mezzi', '/servizi', '/fuel-surcharge', '/contatti', '/privacy', '/cookie-policy']);
    }

    #[DataProvider('pages')]
    public function test_pagina_d_e_d2(string $uri): void
    {
        $d = $this->get($uri)->assertOk()->assertSee('img/logo.svg', false);
        $this->assertStringNotContainsString('D2 · eccezioni', $d->getContent());

        $d2 = $this->get(rtrim('/d2'.$uri, '/'))->assertOk()
            ->assertSee('D2 · eccezioni', false)
            ->assertSee('img/logo-bianco.svg', false);
        // i link interni restano nella D2
        $this->assertStringContainsString('href="'.url('d2/azienda').'"', $d2->getContent());
        $this->assertStringNotContainsString('href="'.url('azienda').'"', $d2->getContent());
    }

    public static function englishPages(): array
    {
        return [
            'home' => ['/', '/en'], 'azienda' => ['/azienda', '/en/company'], 'parco-mezzi' => ['/parco-mezzi', '/en/fleet'],
            'servizi' => ['/servizi', '/en/services'], 'fuel-surcharge' => ['/fuel-surcharge', '/en/fuel-surcharge'],
            'contatti' => ['/contatti', '/en/contact'],
            'privacy' => ['/privacy', '/en/privacy'], 'cookie-policy' => ['/cookie-policy', '/en/cookie-policy'],
        ];
    }

    #[DataProvider('englishPages')]
    public function test_pagina_in_inglese_d_e_d2(string $it, string $en): void
    {
        $this->get($it)->assertOk()
            ->assertSee('<html lang="it">', false)
            ->assertSee('<link rel="alternate" hreflang="en" href="'.url($en).'">', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url($it).'">', false);

        $page = $this->get($en)->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('<meta property="og:locale" content="en_GB">', false)
            ->assertSee('<link rel="alternate" hreflang="it" href="'.url($it).'">', false)
            ->getContent();
        // i link interni restano in inglese (tolti i link all'italiano, che stanno solo nel selettore e negli hreflang)
        $this->assertStringContainsString('href="'.url('en/company').'"', $page);
        $links = preg_replace('/<(?:a|link)\b[^>]*hreflang="(?:it|x-default)"[^>]*>/', '', $page);
        $this->assertStringNotContainsString('href="'.url('azienda').'"', $links);

        $d2 = $this->get('/d2'.$en)->assertOk()->assertSee('D2 · eccezioni', false)->getContent();
        // e nella D2 restano nella D2 e in inglese, anche nel selettore della lingua
        $this->assertStringContainsString('href="'.url('d2/en/company').'"', $d2);
        $this->assertStringContainsString('hreflang="it" href="'.url(rtrim('d2'.$it, '/')).'"', $d2);
    }

    public function test_header_footer_e_modulo_tradotti(): void
    {
        $this->get('/contatti')->assertOk()
            ->assertSee('Richiedi un preventivo')
            ->assertSee('Invia la richiesta')
            ->assertSee('<option value="Distribuzione nazionale" >Distribuzione nazionale</option>', false)
            ->assertSee('<input type="hidden" name="locale" value="it">', false)
            ->assertSee('"close":"Chiudi"', false);

        $this->get('/en/contact')->assertOk()
            ->assertSee('Request a quote')
            ->assertSee('Warehouses and facilities')
            ->assertSee('Send request')
            ->assertSee('<option value="Distribuzione nazionale" >Distribution across Italy</option>', false)
            ->assertSee('<input type="hidden" name="locale" value="en">', false)
            ->assertSee('"close":"Close"', false)
            ->assertSee('"sending":"Sending\u2026"', false)
            ->assertDontSee('Invia la richiesta');
    }

    public function test_chiavi_di_traduzione_uguali_in_tutte_le_lingue(): void
    {
        $files = array_map('basename', glob(lang_path('it/*.php')));
        $this->assertContains('site.php', $files);

        foreach (array_keys(config('site.supported_locales')) as $locale) {
            $this->assertSame($files, array_map('basename', glob(lang_path("$locale/*.php"))), "file di traduzione in lang/$locale");

            foreach ($files as $file) {
                $keys = fn (string $l) => array_keys(Arr::dot(require lang_path("$l/$file")));
                $this->assertSame($keys('it'), $keys($locale), "chiavi di lang/$locale/$file");
            }
        }
    }

    #[DataProvider('englishPages')]
    public function test_titolo_e_descrizione_tradotti(string $it, string $en): void
    {
        $meta = function (string $uri) {
            $html = $this->get($uri)->assertOk()->getContent();
            preg_match('~<title>(.*?)</title>~s', $html, $t);
            preg_match('~<meta name="description" content="(.*?)">~s', $html, $d);

            return [$t[1] ?? '', $d[1] ?? ''];
        };

        [, $itDesc] = $meta($it);
        [$enTitle, $enDesc] = $meta($en);
        $this->assertNotSame('', $enTitle);
        $this->assertNotSame('', $enDesc);
        // il titolo può restare uguale (es. «Fuel Surcharge — Autotrasporti Papagni»), la descrizione no
        $this->assertNotSame($itDesc, $enDesc);
    }

    public function test_fuel_surcharge_in_inglese_senza_etichette_italiane(): void
    {
        // la vista traduce le etichette che FuelSurchargePage restituisce in italiano: se il servizio cambia
        // le frasi, la pagina inglese tornerebbe in italiano senza avvisi
        // un buco (ottobre) per avere anche la nota dei valori mancanti
        foreach (['2026-09-01' => 17.27, '2026-11-01' => 22.42, '2026-12-01' => 22.4] as $month => $value) {
            FuelSurcharge::create(['month' => $month, 'formula_value' => $value]);
        }
        $html = $this->get('/en/fuel-surcharge')->assertOk()->getContent();
        $text = preg_replace(['~<!--.*?-->~s', '~//[^\n]*~'], '', $html);

        foreach (['Mese in corso', 'Mese prossimo', 'Mese scorso', 'Ultimo valore', 'Gennaio', 'Dicembre', 'Mostra tutti'] as $it) {
            $this->assertStringNotContainsString($it, $text);
        }
        $this->assertStringContainsString('22.40', $text);
        $this->assertStringContainsString('December', $text);
    }

    public function test_pagina_404_nella_lingua_e_nella_variante_dell_indirizzo(): void
    {
        $this->get('/pagina-che-non-esiste')->assertNotFound()
            ->assertSee('<html lang="it">', false)
            ->assertSee('Pagina non trovata')
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertDontSee('D2 · eccezioni', false);

        $this->get('/en/missing-page')->assertNotFound()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Page not found')
            ->assertSee('href="'.url('en/contact').'"', false);

        $d2 = $this->get('/d2/en/missing-page')->assertNotFound()
            ->assertSee('<html lang="en">', false)
            ->assertSee('D2 · eccezioni', false)
            ->getContent();
        // i link restano nella D2 e in inglese; il selettore della lingua porta alle home
        $this->assertStringContainsString('href="'.url('d2/en/contact').'"', $d2);
        $this->assertStringContainsString('href="'.url('d2').'" lang="it" hreflang="it"', $d2);

        // le richieste JSON tengono la 404 di Laravel
        $this->getJson('/en/missing-page')->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_canonical_sulla_d_e_noindex_sulla_d2(): void
    {
        $this->get('/en/company')
            ->assertSee('<link rel="canonical" href="'.url('en/company').'">', false)
            ->assertDontSee('name="robots"', false);

        $this->get('/d2/azienda')
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertDontSee('rel="canonical"', false);
    }

    public function test_sitemap(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->getContent();

        $this->assertNotFalse(simplexml_load_string($xml), 'sitemap non valida');
        foreach (self::englishPages() as [$it, $en]) {
            $this->assertStringContainsString('<loc>'.url($it).'</loc>', $xml);
            $this->assertStringContainsString('<loc>'.url($en).'</loc>', $xml);
            $this->assertStringContainsString('<xhtml:link rel="alternate" hreflang="en" href="'.url($en).'"/>', $xml);
        }
        $this->assertSame(2 * count(self::englishPages()), substr_count($xml, '<loc>'));
        $this->assertStringNotContainsString('/d2', $xml);

    }

    public function test_senza_id_analytics_niente_banner_ne_google(): void
    {
        config(['services.google_analytics.id' => null]);

        $this->get('/')->assertOk()
            ->assertDontSee('id="consent"', false)
            ->assertDontSee('googletagmanager', false)
            ->assertDontSee('fonts.googleapis', false)
            ->assertSee('href="'.url('privacy').'"', false)
            ->assertSee('href="'.url('cookie-policy').'"', false)
            ->assertDontSee('<button type="button" data-consent-open>', false);
    }

    public function test_con_id_analytics_il_banner_chiede_il_consenso_prima_di_caricare_google(): void
    {
        config(['services.google_analytics.id' => 'G-TEST123']);

        $html = $this->get('/en')->assertOk()
            ->assertSee('<div class="cbx" id="consent" role="dialog" aria-labelledby="consent-h" aria-describedby="consent-t" hidden>', false)
            ->assertSee('>Reject</button>', false)
            ->assertSee('>Accept</button>', false)
            ->assertSee('<button type="button" data-consent-open>Cookie settings</button>', false)
            ->assertSee('"id":"G-TEST123"', false)
            ->getContent();

        // nessuno script di Google nella pagina: lo aggiunge lo script del banner solo dopo «Accetta»
        $this->assertDoesNotMatchRegularExpression('~<script[^>]+googletagmanager~', $html);

        $this->get('/d2')->assertOk()->assertSee('>Rifiuta</button>', false)->assertSee('D2 · eccezioni', false);
    }

    public function test_pagine_legali_e_link_dai_moduli(): void
    {
        $this->get('/privacy')->assertOk()
            ->assertSee('Titolare del trattamento')
            ->assertSee('P. IVA 02582550725')
            ->assertSee('href="'.url('cookie-policy').'"', false);
        $this->get('/en/cookie-policy')->assertOk()
            ->assertSee('papagni_consent')
            ->assertSee('href="'.url('en/privacy').'"', false);

        // il consenso del preventivo e la nota del modulo rapido portano all'informativa nella lingua della pagina
        $this->get('/en/contact')->assertSee('href="'.url('en/privacy').'" target="_blank">privacy policy</a>', false);
        $this->get('/')->assertSee('href="'.url('privacy').'" target="_blank">informativa sulla privacy</a>', false);
    }

    public function test_lo_scambio_d2_non_si_rimangia_da_solo(): void
    {
        $css = 'a{color:var(--navy);background:#fff;border-color:rgba(36,38,93,.2);box-shadow:0 0 0 1px rgba(255,255,255,.3)}';

        $this->assertSame(
            'a{color:#fff;background:var(--navy);border-color:rgba(255,255,255,.2);box-shadow:0 0 0 1px rgba(36,38,93,.3)}',
            D2Theme::swap($css),
        );
    }
}
