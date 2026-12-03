{{--
  Banner dei cookie e Google Analytics 4 (config/services.php → google_analytics.id; config/site.php → consent).
  Analytics si carica SOLO dopo «Accetta»: prima nessuno script di Google. Alla prima visita il banner compare al
  primo scroll, ma non prima di 2,5 secondi dall'apertura della pagina (lo scroll lo mostra soltanto: il consenso
  è solo il clic su «Accetta»). La scelta resta nel cookie tecnico
  papagni_consent per 6 mesi; «Preferenze cookie» ([data-consent-open], footer e cookie policy) riapre il banner.
  Revocando il consenso, Analytics si ferma e i cookie _ga si cancellano. Se cambia qualcosa qui, aggiornare
  lang/{it,en}/cookie-policy.php.
--}}
<div class="cbx" id="consent" role="dialog" aria-labelledby="consent-h" aria-describedby="consent-t" hidden>
  <div class="cbx__top">
    <h2 id="consent-h">{{ __('site.consent.label') }}</h2>
    <button class="cbx__x" type="button" data-consent="denied" aria-label="{{ __('site.consent.close') }}"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M1 1l12 12M13 1L1 13"/></svg></button>
  </div>
  <p id="consent-t">{!! __('site.consent.text', ['link' => '<a href="'.e(site_url('cookie-policy')).'">'.e(__('site.consent.link')).'</a>']) !!}</p>
  <div class="cbx__act">
    <button type="button" data-consent="denied">{{ __('site.consent.reject') }}</button>
    <button type="button" data-consent="granted">{{ __('site.consent.accept') }}</button>
  </div>
</div>
<script>
(() => {
  const C = @json(['id' => config('services.google_analytics.id'), 'cookie' => config('site.consent.cookie'), 'days' => config('site.consent.days')]);
  const box = document.getElementById('consent');
  const read = () => (document.cookie.match(new RegExp('(?:^|; )' + C.cookie + '=(granted|denied)')) || [])[1];
  const save = v => {
    document.cookie = `${C.cookie}=${v}; Max-Age=${C.days * 86400}; Path=/; SameSite=Lax` + (location.protocol === 'https:' ? '; Secure' : '');
  };

  let loaded = false;
  const startAnalytics = () => {
    if (loaded) return;
    loaded = true;
    window['ga-disable-' + C.id] = false;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { dataLayer.push(arguments); };
    gtag('consent', 'default', { analytics_storage: 'granted', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
    gtag('js', new Date());
    gtag('config', C.id, { allow_google_signals: false, allow_ad_personalization_signals: false });
    const s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(C.id);
    document.head.append(s);
  };
  // revoca: Analytics si ferma subito e i suoi cookie (_ga, _ga_<ID>) spariscono, su questo dominio e sui domini padre
  const stopAnalytics = () => {
    window['ga-disable-' + C.id] = true;
    const parts = location.hostname.split('.');
    document.cookie.split('; ').map(c => c.split('=')[0]).filter(n => n === '_ga' || n.startsWith('_ga_')).forEach(n => {
      document.cookie = `${n}=; Max-Age=0; Path=/`;
      for (let i = 0; i < parts.length - 1; i++) document.cookie = `${n}=; Max-Age=0; Path=/; Domain=.${parts.slice(i).join('.')}`;
    });
  };

  const show = (open, focus) => {
    box.hidden = !open;
    box.classList.remove('is-in');
    if (open) requestAnimationFrame(() => requestAnimationFrame(() => box.classList.add('is-in'))); // entrata animata
    if (open && focus) box.querySelector('[data-consent="granted"]').focus();
  };
  // prima visita: il banner aspetta il primo scroll, e comunque non compare prima di DELAY dall'apertura
  const DELAY = 2500;
  const showOnScroll = () => {
    const onScroll = () => {
      removeEventListener('scroll', onScroll);
      // performance.now() conta i millisecondi dall'apertura della pagina
      setTimeout(() => { if (!read()) show(true, false); }, Math.max(0, DELAY - performance.now()));
    };
    addEventListener('scroll', onScroll, { passive: true });
  };
  box.querySelectorAll('[data-consent]').forEach(b => b.addEventListener('click', () => {
    const v = b.dataset.consent;
    save(v);
    show(false);
    v === 'granted' ? startAnalytics() : stopAnalytics();
  }));
  document.addEventListener('click', e => {
    if (e.target.closest('[data-consent-open]')) { e.preventDefault(); show(true, true); }
  });
  addEventListener('keydown', e => { if (e.key === 'Escape' && !box.hidden && read()) show(false); });

  const choice = read();
  if (choice === 'granted') startAnalytics();
  else if (!choice) showOnScroll(); // senza rubare il focus
})();
</script>
