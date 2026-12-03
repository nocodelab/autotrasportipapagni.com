<!doctype html>
<html lang="{{ site_locale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@yield('head')
@php($locales = site_locales())
<meta property="og:locale" content="{{ $locales[site_locale()]['og'] }}">
@if (! $page || site_variant() === 'd2')
{{-- fuori dai risultati di ricerca: la pagina 404 e la D2, che è una variante grafica della D --}}
<meta name="robots" content="noindex, follow">
@else
<link rel="canonical" href="{{ site_url($page) }}">
@endif
@if ($page && count($locales) > 1)
@foreach ($locales as $code => $l)
@if ($code !== site_locale())<meta property="og:locale:alternate" content="{{ $l['og'] }}">
@endif
<link rel="alternate" hreflang="{{ $code }}" href="{{ site_url($page, $code) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ site_url($page, config('site.default_locale')) }}">
@endif
<meta name="theme-color" content="#24265D">
<link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
<script>document.documentElement.classList.add('js')</script>
<link rel="preload" href="{{ asset('fonts/mona-sans/mona-sans-latin-wdth-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
{{--
  Versione D (sintesi tra A e B, sulla brand identity della brochure A5 di settembre 2026).
  La D2 (/d2/…) è questa stessa pagina con blu e bianco invertiti: la genera al volo App\Support\D2Theme,
  quindi si modifica solo la D. Le eccezioni dello scambio stanno in App\Support\D2Theme.
--}}
<style>
/* Mona Sans servito dal sito (pacchetto @fontsource-variable/mona-sans, licenza OFL in public/fonts/mona-sans):
   niente Google Fonts, quindi nessun dato dei visitatori a terzi per il carattere */
@font-face{font-family:"Mona Sans";font-style:normal;font-display:swap;font-weight:200 900;font-stretch:75% 125%;
  src:url({{ asset('fonts/mona-sans/mona-sans-latin-wdth-normal.woff2') }}) format("woff2-variations");
  unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Mona Sans";font-style:normal;font-display:swap;font-weight:200 900;font-stretch:75% 125%;
  src:url({{ asset('fonts/mona-sans/mona-sans-latin-ext-wdth-normal.woff2') }}) format("woff2-variations");
  unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}
@yield('styles')
@stack('styles')
@include('site.partials.consent-styles')
</style>
</head>
<body>
<a class="skip" href="#main">{{ __('site.skip') }}</a>

<!-- la freccia del marchio, ricavata dai tracciati della brochure -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="ar" viewBox="0 0 33.4 31.9"><path d="M.7 0 12.7 15.7 0 31.9 33.4 15.5z"/></symbol></svg>

@include('site.partials.header')

<main id="main">
@yield('content')
</main>

@include('site.partials.footer')

@if (filled(config('services.google_analytics.id')))
@include('site.partials.consent')
@endif
@include('site.partials.chrome-script')
@yield('scripts')
@stack('scripts')
</body>
</html>
