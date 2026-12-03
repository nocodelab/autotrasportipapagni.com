@php
    $home = $page === 'home' ? '' : site_url('home');
    $servizi = $page === 'servizi' ? '' : site_url('servizi');
    $quoteUrl = match ($page) { 'home' => '#contatti', 'contatti' => '#preventivo', default => site_url('home').'#contatti' };
@endphp
<footer class="ftr">
  <div class="wrap">
    <div class="ftr__top">
      <div class="ftr__brand">
        <img src="{{ asset('img/logo.svg') }}" alt="Autotrasporti Papagni Leonardo S.r.l." width="293" height="72" loading="lazy">
        <p>Autotrasporti Papagni Leonardo S.r.l.<br>Via dei Calafati, 1-1/A, 70056 Molfetta (BA)</p>
      </div>
      <div><h4>{{ __('site.footer.company') }}</h4><ul><li><a href="{{ site_url('azienda') }}">{{ __('site.footer.about') }}</a></li><li><a href="{{ $home }}#struttura">{{ __('site.footer.facilities') }}</a></li><li><a href="{{ site_url('parco-mezzi') }}">{{ __('site.footer.fleet') }}</a></li><li><a href="{{ $home }}#perche">{{ __('site.footer.why') }}</a></li></ul></div>
      <div><h4>{{ __('site.footer.services') }}</h4><ul><li><a href="{{ $home }}#distribuzione">{{ __('site.footer.distribution') }}</a></li><li><a href="{{ $servizi }}#nazionale">{{ __('site.footer.national') }}</a></li><li><a href="{{ $servizi }}#internazionali">{{ __('site.footer.international') }}</a></li><li><a href="{{ $servizi }}#supporto">{{ __('site.footer.support') }}</a></li></ul></div>
      <div><h4>{{ __('site.footer.clients') }}</h4><ul><li><a href="https://coral.acoinformatica.it/Papagni/" target="_blank" rel="noopener">{{ __('site.footer.tracking') }}</a></li><li><a href="{{ site_url('fuel-surcharge') }}"{!! $page === 'fuel-surcharge' ? ' aria-current="page"' : '' !!}>{{ __('site.footer.fuel_surcharge') }}</a></li><li><a href="{{ $quoteUrl }}">{{ __('site.footer.quotes') }}</a></li></ul></div>
    </div>
    <div class="ftr__legal"><span>© <span id="yr">{{ date('Y') }}</span> Autotrasporti Papagni Leonardo S.r.l. · {{ __('site.footer.vat') }} 02582550725</span><span class="ftr__links"><a href="{{ site_url('privacy') }}"{!! $page === 'privacy' ? ' aria-current="page"' : '' !!}>{{ __('site.footer.privacy') }}</a><a href="{{ site_url('cookie-policy') }}"{!! $page === 'cookie-policy' ? ' aria-current="page"' : '' !!}>{{ __('site.footer.cookies') }}</a>@if (filled(config('services.google_analytics.id')))<button type="button" data-consent-open>{{ __('site.footer.cookie_settings') }}</button>@endif</span></div>
  </div>
</footer>
