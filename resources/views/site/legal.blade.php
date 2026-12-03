@extends('site.layout')

{{--
  Pagine legali (privacy e cookie policy): una sola impaginazione, i testi stanno in lang/{it,en}/{privacy,cookie-policy}.php.
  $doc = nome del file di traduzione. I dati ancora da fornire sono <span class="todo"> nei testi.
--}}
@php
    $t = fn (string $key) => __("$doc.$key", [
        'privacy_url' => site_url('privacy'),
        'cookie_url' => site_url('cookie-policy'),
        'contact_url' => site_url('contatti'),
    ]);
@endphp

@section('head')
<title>{{ $t('meta.title') }}</title>
<meta name="description" content="{{ $t('meta.description') }}">
@endsection

@section('styles')
@include('site.partials.base-styles')

/* ════════ pagine legali ════════ */
.lg{padding-block:calc(var(--hdr) + clamp(48px,7vw,110px)) clamp(72px,9.5vw,148px)}
.lg__h{grid-column:1/-1;padding-bottom:clamp(32px,4vw,56px);border-bottom:1px solid var(--navy)}
.lg__h .lead{margin-top:clamp(18px,2.4vw,30px);max-width:62ch}
.lg__upd{margin-top:14px;font-size:14px;color:#7A7C93}
.lg__toc{grid-column:1/4;align-self:start;position:sticky;top:calc(var(--hdr) + 32px);margin-top:clamp(32px,4vw,56px)}
.lg__toc h2{font-size:12px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.06em;color:var(--navy);margin-bottom:8px}
.lg__toc a{display:block;padding:7px 0;border-top:1px solid var(--line);font-size:14px;line-height:1.35;color:var(--text);transition:color .2s}
.lg__toc a:hover{color:var(--red)}
.lg__body{grid-column:5/13;max-width:72ch}
.lg__body section{padding-top:clamp(32px,4vw,56px);scroll-margin-top:var(--hdr)}
.lg__body h2{font-size:clamp(21px,1.9vw,27px);font-weight:600;line-height:1.15;letter-spacing:-.012em;color:var(--navy);margin-bottom:16px}
.lg__body h3{font-size:17px;margin:22px 0 6px}
.lg__body p+p,.lg__body p+ul,.lg__body ul+p,.lg__body table+p,.lg__body p+table{margin-top:12px}
.lg__body ul{margin-top:10px}
.lg__body li{position:relative;padding:6px 0 6px 22px;border-top:1px solid var(--line)}
.lg__body li:last-child{border-bottom:1px solid var(--line)}
.lg__body li::before{content:"";position:absolute;left:2px;top:15px;width:9px;height:9px;background:var(--red);clip-path:polygon(2% 0,38% 49%,0 100%,100% 49%)}
.lg__body strong{color:var(--ink);font-weight:600}
:is(.lg__body,.lg__h) a{color:var(--navy);text-decoration:underline;text-underline-offset:2px}
:is(.lg__body,.lg__h) a:hover{color:var(--red)}
.lg__body table{width:100%;border-collapse:collapse;font-size:15px;line-height:1.45}
.lg__body th,.lg__body td{padding:10px 12px 10px 0;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
.lg__body th{font-weight:600;color:var(--navy);border-bottom-color:var(--navy)}
.lg__body td:first-child{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;color:var(--ink);white-space:nowrap}
.lg__body .btn{margin-top:18px;text-decoration:none}
.todo{background:rgba(237,28,36,.08);box-shadow:inset 0 -1px 0 var(--red);padding:0 3px;color:var(--ink)}

/* ── responsive (header e footer come nelle altre pagine) ── */
@media (max-width:1180px){
  .hdr__nav{display:none}
  .hdr__act{margin-left:auto}
  .menu-btn{display:inline-flex;align-items:center}
}
@media (max-width:960px){
  .lg__toc{display:none}
  .lg__body{grid-column:1/-1}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .hdr__act .btn{display:none}
  .lg__body table,.lg__body thead,.lg__body tbody,.lg__body tr,.lg__body th,.lg__body td{display:block}
  .lg__body thead{display:none}
  .lg__body tr{padding:10px 0;border-bottom:1px solid var(--line)}
  .lg__body td{padding:2px 0;border:0}
  .ftr__top{grid-template-columns:1fr 1fr}
}
@media (max-width:400px){
  .hdr__logo img{height:34px}
  .hdr__act{gap:8px}
  .menu-btn{padding:0 12px}
}
@media (max-width:340px){
  .hdr__logo img{height:28px}
}
@endsection

@section('content')
<article class="lg">
  <div class="wrap g12">
    <header class="lg__h">
      <h1 class="disp">{!! $t('title') !!}</h1>
      <p class="lead">{!! $t('intro') !!}</p>
      <p class="lg__upd">{{ $t('updated') }}</p>
    </header>

    <nav class="lg__toc" aria-labelledby="toc-h">
      <h2 id="toc-h">{{ $t('toc') }}</h2>
      @foreach ($t('sections') as $s)
      <a href="#{{ $s['id'] }}">{{ $s['title'] }}</a>
      @endforeach
    </nav>

    <div class="lg__body">
      @foreach ($t('sections') as $s)
      <section id="{{ $s['id'] }}">
        <h2>{{ $s['title'] }}</h2>
        {!! $s['body'] !!}
      </section>
      @endforeach
    </div>
  </div>
</article>
@endsection

@section('scripts')
<script>
(() => {
  const hdr = document.getElementById('hdr');
  const onScroll = () => hdr.classList.toggle('is-stuck', scrollY > 8);
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
</script>
@endsection
