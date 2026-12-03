{{--
  Invio dei moduli del sito (form[data-contact]): convalida sotto il proprio campo, token reCAPTCHA v3,
  invio in background e risposta nella riga di stato. Senza JavaScript il modulo funziona lo stesso
  (POST classico con ritorno alla pagina), ma con reCAPTCHA attivo serve JavaScript per il token.
--}}
@push('styles')
/* ── moduli: stato di invio e nota reCAPTCHA ── */
.form .btn:disabled{opacity:.6;cursor:progress}
.form__legal{grid-column:1/-1;font-size:13px;line-height:1.5;color:var(--text)}
.form__legal a{text-decoration:underline;text-underline-offset:2px}
.form__legal a:hover{color:var(--red)}
.grecaptcha-badge{visibility:hidden}
@endpush
<script>
(() => {
  const SITE_KEY = @json(\App\Rules\Recaptcha::enabled() ? config('services.recaptcha.site_key') : null);
  const MSG = @json(__('site.form.status'));

  // reCAPTCHA si carica al primo contatto con un modulo, non all'apertura della pagina
  let loading = null;
  const recaptcha = () => {
    if (!SITE_KEY) return Promise.resolve(null);
    return loading ??= new Promise((resolve, reject) => {
      const s = document.createElement('script');
      s.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(SITE_KEY);
      s.async = true;
      s.onload = () => grecaptcha.ready(() => resolve(grecaptcha));
      s.onerror = () => { loading = null; reject(new Error('reCAPTCHA non caricato')); };
      document.head.append(s);
    });
  };
  const token = async action => { const g = await recaptcha(); return g ? g.execute(SITE_KEY, { action }) : ''; };

  document.querySelectorAll('form[data-contact]').forEach(form => {
    const note = form.querySelector('.form__note'), btn = form.querySelector('[type="submit"]');
    const box = c => c.closest('.fld, .ok');
    // il testo d'errore scritto nella pagina è quello della convalida nel browser; il server può sostituirlo
    form.querySelectorAll('.err').forEach(e => { e.dataset.msg = e.textContent; });
    const mark = (c, msg) => {
      const b = box(c); if (!b) return false;
      let err = b.querySelector('.err');
      if (!err) { err = document.createElement('p'); err.className = 'err'; b.append(err); }
      err.textContent = msg || err.dataset.msg || '';
      b.classList.add('bad');
      return true;
    };

    form.addEventListener('focusin', () => recaptcha().catch(() => {}), { once: true });

    form.addEventListener('submit', async e => {
      e.preventDefault();
      if (btn.disabled) return;

      // 1. convalida nel browser: errore sotto il proprio campo
      form.querySelectorAll('.bad').forEach(b => b.classList.remove('bad'));
      let first = null;
      form.querySelectorAll('.fld :is(input,select,textarea), .ok input').forEach(c => {
        if (!c.checkValidity()) { mark(c); first ??= c; }
      });
      if (first) { note.textContent = ''; first.focus(); return; }

      // 2. invio
      btn.disabled = true;
      note.textContent = MSG.sending;
      try {
        const data = new FormData(form);
        data.set('g-recaptcha-response', await token(form.dataset.contact));
        const res = await fetch(form.action, {
          method: 'POST', body: data, credentials: 'same-origin',
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const json = await res.json().catch(() => ({}));

        if (res.ok) { form.reset(); note.textContent = json.message; return; }

        if (res.status === 422 && json.errors) {
          // errori del server: sotto il campo, oppure nella riga di stato (es. reCAPTCHA)
          let general = '';
          Object.entries(json.errors).forEach(([name, msgs]) => {
            const el = form.elements[name], c = el instanceof RadioNodeList ? el[0] : el;
            if (c && mark(c, msgs[0])) first ??= c; else general ||= msgs[0];
          });
          note.textContent = general;
          first?.focus();
          return;
        }
        note.textContent = res.status === 429 ? MSG.too_many : res.status === 419 ? MSG.expired : MSG.error;
      } catch {
        note.textContent = MSG.fail;
      } finally {
        btn.disabled = false;
      }
    });
  });
})();
</script>
