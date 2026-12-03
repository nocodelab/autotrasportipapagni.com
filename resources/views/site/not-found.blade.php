@extends('site.layout')

@section('head')
<title>{{ __('site.not_found.title') }} — Autotrasporti Papagni</title>
@endsection

{{--
  Pagina 404 (App\Http\Responses\NotFoundPage), nella lingua e nella variante dell'indirizzo richiesto.
  Il blocco «base» sta in partials/base-styles.
--}}
@section('styles')
@include('site.partials.base-styles')

/* ════════ pagina 404 ════════ */
.nf{padding-block:calc(var(--hdr) + clamp(64px,10vw,160px)) clamp(72px,9.5vw,148px);border-bottom:1px solid var(--line)}
.nf h1{grid-column:1/9}
.nf__side{grid-column:9/13;align-self:end}
.nf__side .lead{max-width:40ch}
.nf__act{display:flex;flex-wrap:wrap;align-items:center;gap:14px 30px;margin-top:clamp(26px,3vw,40px)}

/* ── responsive (header e footer come nelle altre pagine) ── */
@media (max-width:1180px){
  .hdr__nav{display:none}
  .hdr__act{margin-left:auto}
  .menu-btn{display:inline-flex;align-items:center}
}
@media (max-width:960px){
  .nf h1,.nf__side{grid-column:1/-1}
  .nf__side{margin-top:28px}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .hdr__act .btn{display:none}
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
<section class="nf">
  <div class="wrap g12">
    <h1 class="disp">{!! __('site.not_found.heading') !!}</h1>
    <div class="nf__side">
      <p class="lead">{{ __('site.not_found.lead') }}</p>
      <div class="nf__act">
        <a class="btn" href="{{ site_url('home') }}">{{ __('site.not_found.home') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
        <a class="tlink" href="{{ site_url('contatti') }}"><span>{{ __('site.not_found.contact') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      </div>
    </div>
  </div>
</section>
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
