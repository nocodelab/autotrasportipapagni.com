{{--
  Comportamento di header e menu, uguale in tutte le pagine: menu a tutto schermo e menu a tendina
  (Azienda, lingua). Il layout lo include prima degli script della pagina, così i listener del menu
  partono per primi (parco-mezzi ascolta lo stesso pulsante e legge la classe menu-open).
--}}
<script>
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const LABEL = @json(['open' => __('site.nav.menu'), 'close' => __('site.nav.close')]);

  // menu a tutto schermo
  const btn = $('#menuBtn'), menu = $('#menu');
  const setMenu = open => {
    document.body.classList.toggle('menu-open', open);
    btn.setAttribute('aria-expanded', open);
    btn.textContent = open ? LABEL.close : LABEL.open;
    menu.setAttribute('aria-hidden', !open);
    document.body.style.overflow = open ? 'hidden' : '';
  };
  btn.addEventListener('click', () => setMenu(!document.body.classList.contains('menu-open')));
  $$('a', menu).forEach(a => a.addEventListener('click', () => setMenu(false)));
  addEventListener('keydown', e => e.key === 'Escape' && setMenu(false));

  // menu a tendina (Azienda, lingua): il passaggio del mouse lo apre via CSS, clic e tastiera via classe
  $$('.dd').forEach(dd => {
    const b = $('.dd__btn', dd);
    const set = open => { dd.classList.toggle('is-open', open); b.setAttribute('aria-expanded', open); };
    b.addEventListener('click', () => set(!dd.classList.contains('is-open')));
    dd.addEventListener('focusout', e => { if (!dd.contains(e.relatedTarget)) set(false); });
    addEventListener('keydown', e => { if (e.key === 'Escape' && dd.classList.contains('is-open')) { set(false); b.focus(); } });
    addEventListener('click', e => { if (!dd.contains(e.target)) set(false); });
  });
})();
</script>
