@php
    // $page: home | azienda | parco-mezzi | servizi | fuel-surcharge | contatti, null nella pagina 404
    $isHome = $page === 'home';
    $homeUrl = $isHome ? '#main' : site_url('home');
    $quoteUrl = match ($page) { 'home' => '#contatti', 'contatti' => '#preventivo', default => site_url('home').'#contatti' };
    $cur = fn (string $p) => $page === $p ? ' aria-current="page"' : '';
    $arr = fn (string $p) => $page === $p ? 'ar ar--red' : 'ar';
    $tracking = 'https://coral.acoinformatica.it/Papagni/';
@endphp
<header class="hdr" id="hdr">
  <div class="wrap hdr__in">
    <a class="hdr__logo" href="{{ $homeUrl }}" aria-label="{{ __('site.logo_home') }}">
      <img src="{{ asset('img/logo.svg') }}" alt="Autotrasporti Papagni Leonardo S.r.l." width="293" height="72">
    </a>
    <nav class="hdr__nav" aria-label="{{ __('site.nav.label') }}">
      <a href="{{ $homeUrl }}">{{ __('site.nav.home') }}</a>
      <div class="dd">
        <button class="dd__btn{{ in_array($page, ['azienda', 'parco-mezzi']) ? ' is-cur' : '' }}" type="button" aria-expanded="false" aria-controls="dd-azienda"><span>{{ __('site.nav.company') }}</span> <svg class="dd__chev" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1l4 4 4-4"/></svg></button>
        <div class="dd__panel" id="dd-azienda">
          <a href="{{ site_url('azienda') }}"{!! $cur('azienda') !!}><span>{{ __('site.nav.about') }}</span></a>
          <a href="{{ site_url('parco-mezzi') }}"{!! $cur('parco-mezzi') !!}><span>{{ __('site.nav.fleet') }}</span></a>
        </div>
      </div>
      <a href="{{ site_url('servizi') }}"{!! $cur('servizi') !!}>{{ __('site.nav.services') }}</a>
      <a href="{{ site_url('fuel-surcharge') }}"{!! $cur('fuel-surcharge') !!}>{{ __('site.nav.fuel_surcharge') }}</a>
      <a href="{{ $tracking }}" target="_blank" rel="noopener">{{ __('site.nav.tracking') }}</a>
      <a href="{{ site_url('contatti') }}"{!! $cur('contatti') !!}>{{ __('site.nav.contact') }}</a>
    </nav>
    <div class="hdr__act">
      @php($locales = site_locales())
      <div class="dd dd--lang">
        <button class="dd__btn" type="button" aria-expanded="false" aria-controls="dd-lang" aria-label="{{ __('site.language') }}: {{ $locales[site_locale()]['name'] }}"><img class="flag" src="{{ asset($locales[site_locale()]['flag']) }}" alt="" width="24" height="16"></button>
        <div class="dd__panel" id="dd-lang">
          @foreach ($locales as $code => $l)
          <a href="{{ site_url($page ?? 'home', $code) }}" lang="{{ $code }}" hreflang="{{ $code }}"{!! $code === site_locale() ? ' aria-current="true"' : '' !!}><img class="flag" src="{{ asset($l['flag']) }}" alt="" width="24" height="16"><span>{{ $l['name'] }}</span></a>
          @endforeach
        </div>
      </div>
      <a class="btn btn--sm" href="{{ $quoteUrl }}">{{ __('site.nav.quote') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="menu">{{ __('site.nav.menu') }}</button>
    </div>
  </div>
</header>

<div class="menu" id="menu" aria-hidden="true">
  <ul>
    <li><a href="{{ $homeUrl }}">{{ __('site.nav.home') }} <svg class="{{ $arr('home') }}" aria-hidden="true"><use href="#ar"/></svg></a></li>
    <li class="menu__grp"><span>{{ __('site.nav.company') }}</span>
      <ul>
        <li><a href="{{ site_url('azienda') }}"{!! $cur('azienda') !!}>{{ __('site.nav.about') }} <svg class="{{ $arr('azienda') }}" aria-hidden="true"><use href="#ar"/></svg></a></li>
        <li><a href="{{ site_url('parco-mezzi') }}"{!! $cur('parco-mezzi') !!}>{{ __('site.nav.fleet') }} <svg class="{{ $arr('parco-mezzi') }}" aria-hidden="true"><use href="#ar"/></svg></a></li>
      </ul>
    </li>
    <li><a href="{{ site_url('servizi') }}"{!! $cur('servizi') !!}>{{ __('site.nav.services') }} <svg class="{{ $arr('servizi') }}" aria-hidden="true"><use href="#ar"/></svg></a></li>
    <li><a href="{{ site_url('fuel-surcharge') }}"{!! $cur('fuel-surcharge') !!}>{{ __('site.nav.fuel_surcharge') }} <svg class="{{ $arr('fuel-surcharge') }}" aria-hidden="true"><use href="#ar"/></svg></a></li>
    <li><a href="{{ $tracking }}" target="_blank" rel="noopener">{{ __('site.nav.tracking') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a></li>
    <li><a href="{{ site_url('contatti') }}"{!! $cur('contatti') !!}>{{ __('site.nav.contact') }} <svg class="{{ $arr('contatti') }}" aria-hidden="true"><use href="#ar"/></svg></a></li>
  </ul>
  <a class="btn" href="{{ $quoteUrl }}">{{ __('site.nav.quote') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
</div>
