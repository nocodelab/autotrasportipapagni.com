{{-- stili del banner dei cookie e dei link legali del footer (inclusi nel <style> del layout) --}}
/* ── footer: link legali e preferenze cookie ── */
.ftr__links{display:flex;flex-wrap:wrap;gap:4px 22px}
.ftr__links button{font-size:inherit;color:inherit;transition:color .2s}
.ftr__links button:hover{color:var(--red)}
/* ── banner dei cookie: «Accetta» e «Rifiuta» hanno lo stesso peso, come chiede il Garante ── */
.cbx{position:fixed;left:var(--pad);bottom:20px;z-index:70;width:min(560px,calc(100% - var(--pad) * 2));padding:22px 24px 24px;background:var(--navy);color:rgba(255,255,255,.84);box-shadow:0 18px 50px rgba(25,26,70,.28);font-size:15px;line-height:1.5}
.cbx[hidden]{display:none}
.cbx{opacity:0;transform:translateY(24px);transition:opacity .5s var(--ease),transform .6s var(--ease)}
.cbx.is-in{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){.cbx{transform:none;transition:opacity .2s}}
.cbx__top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:10px}
.cbx__top h2{font-size:12px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.06em;color:#fff}
.cbx__x{display:grid;place-items:center;width:36px;height:36px;margin:-8px -10px -8px 0;color:#fff}
.cbx__x svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:1.6;stroke-linecap:round}
.cbx a{color:#fff;text-decoration:underline;text-underline-offset:2px}
.cbx__act{display:flex;gap:12px;margin-top:18px}
.cbx__act button{flex:1;min-height:46px;padding:0 16px;box-shadow:inset 0 0 0 1px rgba(255,255,255,.6);color:#fff;font-size:15px;font-weight:500;transition:background .25s,color .25s}
.cbx__act button:hover{background:#fff;color:var(--navy)}
@media (max-width:640px){
  .cbx{left:12px;bottom:12px;width:calc(100% - 24px);padding:18px 18px 20px}
}
