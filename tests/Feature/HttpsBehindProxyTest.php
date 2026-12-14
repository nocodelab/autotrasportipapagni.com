<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Dietro Cloudflare la richiesta arriva all'origine in HTTP con X-Forwarded-Proto: https.
 * Tutti gli URL generati (srcset, font, video) devono uscire in https://, altrimenti il browser li blocca.
 */
class HttpsBehindProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_dietro_il_proxy_gli_url_sono_in_https(): void
    {
        $html = $this->get('/', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Port' => '443'])
            ->assertOk()->getContent();

        $this->assertStringContainsString('srcset="https://localhost/img/hero-1200.webp', $html);
        $this->assertStringContainsString('url(https://localhost/fonts/mona-sans/', $html);
        $this->assertDoesNotMatchRegularExpression('#(src|srcset|href)="http://localhost#', $html);
        $this->assertStringNotContainsString('url(http://localhost', $html);
    }

    public function test_in_produzione_gli_url_sono_in_https_anche_senza_proxy(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->app->getProvider(\App\Providers\AppServiceProvider::class)->boot();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('srcset="https://localhost/img/hero-1200.webp', $html);
        $this->assertStringNotContainsString('url(http://localhost', $html);
    }
}
