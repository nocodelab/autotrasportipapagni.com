{{--
  Fascia di foto a tutta larghezza (Home e Azienda) che scorre in orizzontale mentre si scorre la pagina:
  quando la fascia entra dal basso mostra le prime foto e poi avanza lentamente (al massimo RATE px per px di scroll).
  Niente movimento automatico: si muove solo con lo scroll, con un'inerzia morbida.
  Parametri: label (nome della fascia per i lettori di schermo), dir (1 = scorre verso sinistra, -1 = verso destra),
  photos = [[img, alt, r, pos], …]  img: nome in public/img senza .webp (se esiste img-900.webp va nel srcset),
  alt: chiave di traduzione, r: larghezza/altezza del riquadro, pos: punto di ritaglio (null = centro).
  Le foto oltre la strada percorsa restano fuori schermo: le più importanti vanno messe per prime.
  Con «riduci movimento» o senza JavaScript resta ferma e si scorre a mano.
--}}
@once
@push('styles')
/* ── fascia di foto legata allo scroll ── */
.pband{--h:clamp(220px,27vw,440px);overflow:hidden}
.pband__track{display:flex;overflow-x:auto;scrollbar-width:none}
.pband__track::-webkit-scrollbar{display:none}
.pband__set{display:flex;flex:none}
.pband .ph{flex:none;height:var(--h);width:calc(var(--h) * var(--r,1.5))}
.js .pband__track{overflow:visible}
.js .pband__set{transform:translate3d(calc(var(--x,0) * 1px),0,0);will-change:transform}
@media (prefers-reduced-motion:reduce){.js .pband__track{overflow-x:auto}.js .pband__set{transform:none}}
@media (max-width:700px){.pband{--h:240px}.pband .ph{width:calc(var(--h) * min(var(--r,1.5),1.3))}}
@endpush
@push('scripts')
<script>
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const bands = [...document.querySelectorAll('.pband')].map(el => ({
    el, set: el.querySelector('.pband__set'), dir: Number(el.dataset.dir) || 1, cur: null, run: 0,
  }));
  if (!bands.length) return;
  // strada orizzontale: al massimo RATE px per ogni px di scroll mentre la fascia attraversa lo schermo
  // (le ultime foto possono restare fuori: meglio lenta che completa)
  const RATE = .6;
  const measure = () => bands.forEach(b => {
    b.run = Math.min(Math.max(0, b.set.scrollWidth - b.el.clientWidth), (innerHeight + b.el.offsetHeight) * RATE);
  });
  // 0 quando la fascia spunta dal basso, 1 quando sparisce in alto
  const target = b => {
    const r = b.el.getBoundingClientRect();
    const p = Math.min(1, Math.max(0, (innerHeight - r.top) / (innerHeight + r.height)));
    return -b.run * (b.dir > 0 ? p : 1 - p);
  };
  let raf = 0, last = 0;
  const tick = now => {
    const a = 1 - Math.exp(-Math.min(64, now - last) / 450); last = now;
    let moving = false;
    bands.forEach(b => {
      const t = target(b);
      if (b.cur === null) b.cur = t;
      const d = t - b.cur;
      if (Math.abs(d) > .3) { b.cur += d * a; moving = true; } else b.cur = t;
      b.set.style.setProperty('--x', b.cur.toFixed(1));
    });
    raf = moving ? requestAnimationFrame(tick) : 0;
  };
  const kick = () => { if (!raf) { last = performance.now(); raf = requestAnimationFrame(tick); } };
  addEventListener('scroll', kick, { passive: true });
  addEventListener('resize', () => { measure(); kick(); });
  measure(); kick();
})();
</script>
@endpush
@endonce
<section class="pband" data-dir="{{ $dir ?? 1 }}" aria-label="{{ $label }}">
  <div class="pband__track">
    <div class="pband__set">
@foreach ($photos as [$img, $alt, $r, $pos])
@php($small = file_exists(public_path("img/$img-900.webp")))
      <figure class="ph" style="--r:{{ $r }}@if ($pos);--pos:{{ $pos }}@endif"><img loading="lazy" src="{{ asset("img/$img.webp") }}"@if ($small) srcset="{{ asset("img/$img-900.webp") }} 900w, {{ asset("img/$img.webp") }} 1800w" sizes="(max-width:700px) 320px, 45vw"@endif alt="{{ __($alt) }}" draggable="false"></figure>
@endforeach
    </div>
  </div>
</section>
