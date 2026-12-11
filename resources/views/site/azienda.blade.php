@extends('site.layout')

@section('head')
<title>{{ __('azienda.meta.title') }}</title>
<meta name="description" content="{{ __('azienda.meta.description') }}">
<meta property="og:title" content="{{ __('azienda.meta.og_title') }}">
<meta property="og:description" content="{{ __('azienda.meta.og_description') }}">
@endsection

@section('styles')
/* ════════ base: identico alla home ════════ */
:root{
  --navy:#24265D; --navy-d:#191A46; --navy-l:#30337B;
  --red:#ED1C24;
  --ink:#1E1F38; --text:#50526A; --line:#DCDEE8; --surface:#F3F4F8;
  --pad:clamp(20px,4.6vw,64px); --max:clamp(1320px,80vw,1600px); --hdr:84px;
  --ah:46px;
  --font:"Mona Sans",system-ui,-apple-system,"Segoe UI",Helvetica,Arial,sans-serif;
  --ease:cubic-bezier(.2,.7,.1,1);
}
*,*::before,*::after{box-sizing:border-box}
*{margin:0}
html{-webkit-text-size-adjust:100%;scroll-behavior:smooth;scroll-padding-top:var(--hdr)}
body{font-family:var(--font);font-size:17px;line-height:1.6;color:var(--text);background:#fff;-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility;overflow-x:clip}
img,svg{display:block;max-width:100%}
a{color:inherit;text-decoration:none}
ul,ol{list-style:none;padding:0}
button,input,select,textarea{font:inherit;color:inherit}
button{background:none;border:0;padding:0;cursor:pointer}
:focus-visible{outline:2px solid var(--red);outline-offset:3px}
::selection{background:var(--navy);color:#fff}
.skip{position:absolute;left:16px;top:-80px;z-index:200;background:var(--navy);color:#fff;padding:12px 16px;transition:top .2s}
.skip:focus{top:12px}

.wrap{width:100%;max-width:calc(var(--max) + var(--pad) * 2);margin-inline:auto;padding-inline:var(--pad)}
.g12{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:24px}
.sec{padding-block:clamp(72px,9.5vw,148px)}
.sec--surface{background:var(--surface);--line:#D3D6E3}
.disp{font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;line-height:1.07;color:var(--navy);text-wrap:balance;overflow-wrap:break-word}
h1.disp{font-size:clamp(29px,5.1vw,78px)}
h2.disp{font-size:clamp(24px,3.3vw,50px)}
h3{font-size:clamp(21px,1.9vw,27px);font-weight:600;line-height:1.15;letter-spacing:-.012em;color:var(--navy)}
.statement{font-size:clamp(20px,2vw,29px);line-height:1.32;letter-spacing:-.012em;color:var(--navy);text-wrap:pretty}
.lead{font-size:clamp(17px,1.35vw,20px);line-height:1.5}
.ar{flex:none;width:17px;height:16px;fill:currentColor}

.btn{display:inline-flex;align-items:center;justify-content:space-between;gap:16px;min-height:54px;padding:0 22px 0 24px;background:var(--navy);color:#fff;font-size:16px;font-weight:500;white-space:nowrap;transition:background .25s,color .25s,box-shadow .25s}
.btn .ar{color:var(--red);transition:transform .35s var(--ease),color .25s}
.btn:hover{background:var(--navy-d)}
.btn:hover .ar{transform:translateX(5px)}
.btn--sm{min-height:46px;padding:0 16px 0 18px;font-size:15px;gap:12px}
.btn--sm .ar{width:14px;height:13px}
.tlink{display:inline-flex;align-items:center;gap:11px;min-height:44px;font-weight:500;color:var(--navy)}
.tlink span{background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:3px}
.tlink .ar{width:13px;height:12px;transition:transform .35s var(--ease),color .25s}
.tlink:hover .ar{transform:translateX(5px);color:var(--red)}

.alist li{display:flex;align-items:baseline;gap:14px;padding:13px 0;border-top:1px solid var(--line);color:var(--ink);line-height:1.4}
.alist li:last-child{border-bottom:1px solid var(--line)}
.alist .ar{width:12px;height:11px;color:var(--navy);transform:translateY(1px)}

.ph{position:relative;overflow:hidden;background:var(--surface)}
.ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:var(--pos,50% 50%);transition:transform 1.4s var(--ease)}
.ph:hover img{transform:scale(1.035)}

.rule{position:relative;height:var(--ah);pointer-events:none}
.rule i{position:absolute;left:0;right:0;top:50%;height:1px;background:var(--navy);transform-origin:0 50%}
.rule .ar{position:absolute;top:0;left:var(--x);width:calc(var(--ah) * 1.047);height:var(--ah);transform:translateX(calc(var(--p,0) * var(--k,1) * var(--run,22vw)));will-change:transform}
.ar--navy{color:var(--navy)}
.ar--red{color:var(--red)}
.rule--edge{margin-block:calc(var(--ah) / -2);z-index:2}

.hdr{position:fixed;inset:0 0 auto 0;z-index:60;height:var(--hdr);background:rgba(255,255,255,.94);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:box-shadow .3s}
.hdr.is-stuck{box-shadow:0 1px 0 var(--line)}
.hdr__in{height:100%;display:flex;align-items:center;gap:clamp(18px,2.6vw,44px)}
.hdr__logo img{height:50px;width:auto}
.hdr__nav{display:flex;gap:clamp(14px,1.9vw,30px);margin-left:auto}
.hdr__nav a{font-size:13px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.04em;color:var(--navy);padding:10px 0;white-space:nowrap;background:linear-gradient(var(--red),var(--red)) 0 calc(100% - 4px)/0 1.5px no-repeat;transition:background-size .35s var(--ease)}
.hdr__nav a:hover,.hdr__nav a[aria-current]{background-size:100% 1.5px}
.hdr__act{display:flex;align-items:center;gap:clamp(14px,1.8vw,26px)}
.menu-btn{display:none;min-height:46px;padding:0 16px;box-shadow:inset 0 0 0 1px var(--navy);color:var(--navy);font-size:15px;font-weight:500}
.menu{position:fixed;inset:0;z-index:55;background:#fff;padding:calc(var(--hdr) + 16px) var(--pad) 28px;display:flex;flex-direction:column;gap:24px;overflow:auto;opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s}
.menu-open .menu{opacity:1;visibility:visible}
.menu ul{border-top:1px solid var(--navy)}
.menu li a{display:flex;align-items:center;justify-content:space-between;min-height:60px;border-bottom:1px solid var(--line);font-size:19px;font-stretch:125%;font-weight:500;text-transform:uppercase;letter-spacing:.03em;color:var(--navy)}
.menu .btn{width:100%}
/* menu a tendina «Azienda»: si apre al passaggio del mouse, al clic e da tastiera */
.hdr__nav{align-self:stretch;align-items:center}
.dd{position:relative;align-self:stretch;display:flex;align-items:center}
.dd__btn{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.04em;color:var(--navy);padding:10px 0;white-space:nowrap}
.dd__btn span{background:linear-gradient(var(--red),var(--red)) 0 100%/0 1.5px no-repeat;padding:6px 0;transition:background-size .35s var(--ease)}
.dd:hover .dd__btn span,.dd.is-open .dd__btn span,.dd__btn.is-cur span{background-size:100% 1.5px}
.dd__chev{flex:none;width:10px;height:6px;fill:none;stroke:currentColor;stroke-width:1.4;stroke-linecap:round;stroke-linejoin:round;transition:transform .3s var(--ease)}
.dd:hover .dd__chev,.dd.is-open .dd__chev{transform:rotate(180deg)}
.dd__panel{position:absolute;top:100%;left:-22px;min-width:230px;padding:8px 0;background:#fff;border-top:1.5px solid var(--navy);box-shadow:0 0 0 1px var(--line),0 18px 36px -18px rgba(25,26,70,.1);opacity:0;visibility:hidden;transform:translateY(6px);transition:opacity .2s,transform .3s var(--ease),visibility .2s}
.dd:hover .dd__panel,.dd.is-open .dd__panel{opacity:1;visibility:visible;transform:none}
/* switch lingua: tendina con le bandiere */
.hdr__act{align-self:stretch}
.flag{flex:none;width:24px;height:16px;object-fit:cover;box-shadow:0 0 0 1px rgba(0,0,0,.12)}
.dd--lang .dd__btn{min-height:44px;gap:9px}
.dd--lang .dd__panel{left:auto;right:-20px;min-width:190px}
.dd--lang .dd__panel a{display:flex;align-items:center;gap:12px;padding:12px 20px;font-size:13px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.04em;color:var(--navy)}
.dd--lang .dd__panel a[aria-current]{pointer-events:none}
.hdr__nav .dd__panel a{display:block;padding:12px 22px;background:none}
.dd__panel a span{background:linear-gradient(var(--red),var(--red)) 0 100%/0 1.5px no-repeat;padding-bottom:3px;transition:background-size .35s var(--ease)}
.dd__panel a:hover span,.dd__panel a[aria-current] span{background-size:100% 1.5px}
.menu .menu__grp{border-bottom:1px solid var(--line)}
.menu .menu__grp>span{display:flex;align-items:flex-end;min-height:44px;font-size:12px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.06em;color:var(--text)}
.menu .menu__grp ul{border-top:0}
.menu .menu__grp li a{padding-left:20px;min-height:54px;font-size:17px}
.menu .menu__grp li:last-child a{border-bottom:0}

.band{background:var(--navy);color:rgba(255,255,255,.8)}
.band .disp{color:#fff}
.tool{display:flex;flex-direction:column;gap:10px;min-height:230px;padding:clamp(24px,2.8vw,40px);background:#fff}
.tool p{max-width:42ch}
.tool .tlink{margin-top:auto;padding-top:20px}
.tool:hover .ar{transform:translateX(5px);color:var(--red)}

.why__grid{align-items:start;row-gap:36px}
.why__l{grid-column:1/7}
.why__l h2{margin-bottom:clamp(22px,3vw,44px)}
.why__r{grid-column:8/13}
.why .alist li{padding-block:17px;font-size:clamp(17px,1.4vw,20px)}

.contact{position:relative;background:var(--navy);color:rgba(255,255,255,.82);overflow:hidden}
.contact::before{content:"";position:absolute;inset:0;background:var(--navy-l);
  -webkit-mask:url(/img/pattern.svg) left bottom/3840px 1800px no-repeat;mask:url(/img/pattern.svg) left bottom/3840px 1800px no-repeat}
.contact__red{position:absolute;left:88px;bottom:64px;width:147.8px;height:145.2px;max-width:none;fill:var(--red)}
.contact>.wrap{position:relative;align-items:start;row-gap:36px}
.contact__l{grid-column:1/6;padding-bottom:clamp(150px,15vw,210px)}
.contact__l .disp{color:#fff;margin-bottom:clamp(18px,2.4vw,30px)}
.contact__l .lead{max-width:38ch}

.ftr{padding-block:clamp(48px,6vw,84px) 26px}
.ftr__top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:32px 24px}
.ftr__brand img{height:58px;width:auto}
.ftr__brand p{margin-top:20px;font-size:16px;max-width:32ch}
.ftr h4{font-size:15px;font-weight:600;color:var(--navy);margin-bottom:8px}
.ftr li a{display:inline-flex;align-items:center;min-height:40px;font-size:16px;color:var(--text);transition:color .2s}
.ftr li a:hover{color:var(--red)}
.ftr__legal{margin-top:clamp(36px,5vw,64px);padding-top:20px;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:12px 24px;flex-wrap:wrap;font-size:14px}
.ftr__legal a:hover{color:var(--red)}

/* ════════ pagina Azienda ════════ */

/* 1 · apertura: come l'hero della home, ma più bassa e senza numeri */
.phero{position:relative;padding-top:var(--hdr);background:#fff}
.phero__copy{position:relative;z-index:2;align-items:end;padding-top:clamp(28px,5.5vw,84px)}
.phero__copy h1{grid-column:1/8}
.phero__side{grid-column:8/13;padding-bottom:8px}
.phero__side p{font-size:clamp(17px,1.3vw,19px);line-height:1.5;color:var(--ink);max-width:44ch}
.phero__photo{position:relative;z-index:1;margin-top:calc(-1 * clamp(20px,5vw,84px));height:clamp(300px,46vw,720px);overflow:hidden}
/* sfumatura in alto sul contenitore di foto e video (non sui singoli livelli: la foto sotto non traspare dal video) */
.phero__media{position:absolute;inset:0;
  -webkit-mask-image:linear-gradient(to bottom,transparent 0,rgba(0,0,0,.16) 12%,rgba(0,0,0,.72) 28%,#000 40%);mask-image:linear-gradient(to bottom,transparent 0,rgba(0,0,0,.16) 12%,rgba(0,0,0,.72) 28%,#000 40%)}
.phero__photo :is(img,video){width:100%;height:100%;object-fit:cover;object-position:50% 78%}
/* due video in ciclo (discesa del drone sulla sede, poi sul deposito): ognuno entra in dissolvenza sopra l'altro;
   .top tiene sopra quello che sta entrando */
.phero__photo video{position:absolute;inset:0;opacity:0;transition:opacity 1.2s ease}
.phero__photo video.top{z-index:1}
.phero__photo video.on{opacity:1}

/* fascia tra storia e valori: foto degli uffici affiancate a tutta larghezza, larghe in proporzione a --f */
.strip{display:flex;height:clamp(210px,36vw,560px)}
.strip .ph{flex:var(--f,1)}

/* 2 · storia: la linea con freccia della brochure fa da asse del tempo e prosegue oltre il bordo destro */
.story h2{margin-bottom:clamp(30px,4.4vw,64px)}
.tl{position:relative;--yh:clamp(52px,6.3vw,98px)}
.tl ol{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(0,1fr);column-gap:clamp(20px,2.8vw,44px)}
.tl__y{display:block;height:var(--yh);font-stretch:125%;font-weight:300;font-size:clamp(30px,4.4vw,68px);line-height:1;text-transform:uppercase;color:var(--navy);white-space:nowrap}
.tl li h3{margin-top:calc(var(--ah) + clamp(14px,1.8vw,26px))}
.tl li p{margin-top:10px;max-width:32ch}
.tl .rule{position:absolute;left:0;top:var(--yh);right:calc(-1 * max(var(--pad),(100vw - var(--max)) / 2))}

/* 3 · valori: tre gradini blu che salgono verso destra, il titolo nello spazio sopra il primo.
   All'ingresso crescono uno dopo l'altro; sotto il puntatore (o a fuoco) il gradino sale a piena altezza
   e scopre la sua foto, virata nel blu del marchio. Il testo resta fermo: si muove solo la superficie. */
.vg{--st:clamp(44px,6.4vw,104px);--base:clamp(290px,28vw,400px);--pd:clamp(22px,2.8vw,40px);position:relative;display:grid;grid-template-columns:repeat(3,minmax(0,1fr))}
.vg__h{grid-area:1/1;align-self:start;pointer-events:none;transition:opacity .9s var(--ease)}
.vg__col{grid-row:1;grid-column:var(--c);position:relative;z-index:1;display:flex;flex-direction:column;color:rgba(255,255,255,.88);outline-offset:-4px}
.vg__bg{position:absolute;inset:0 -1px 0 0;overflow:hidden;background:var(--navy);clip-path:inset(calc(var(--n) * var(--st)) 0 0 0);transition:clip-path 1s var(--ease)}
.vg__col:last-child .vg__bg{right:0}
.vg__bg img{width:100%;height:100%;object-fit:cover;object-position:var(--pos,50% 50%);mix-blend-mode:luminosity;opacity:0;transform:scale(1.07);transition:opacity .9s ease,transform 2s var(--ease)}
.vg__bg::after{content:"";position:absolute;inset:0;background:rgba(36,38,93,.3);opacity:0;transition:opacity .9s ease}
.vg__txt{position:relative;flex:1;display:flex;flex-direction:column;min-height:var(--base);margin-top:calc(var(--n) * var(--st));padding:var(--pd);transition:opacity .9s var(--ease),transform .9s var(--ease)}
.vg__txt h3{font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(21px,2.5vw,36px);line-height:1.1;color:#fff}
.vg__txt p{margin-top:clamp(12px,1.4vw,20px);max-width:26ch;font-size:clamp(17px,1.55vw,22px);line-height:1.42}
.vg__txt .ar{width:30px;height:29px;margin-top:auto;color:var(--navy-l);transition:color .5s,transform .8s var(--ease)}
.vg__col:last-child .ar{color:var(--red)}
.vg__col:is(:hover,:focus-visible) .vg__bg{clip-path:inset(0 0 0 0)}
.vg__col:is(:hover,:focus-visible) .vg__bg img{opacity:.46;transform:none}
.vg__col:is(:hover,:focus-visible) .vg__bg::after{opacity:1}
.vg__col:is(:hover,:focus-visible) .ar{color:var(--red);transform:translateX(8px)}
/* il titolo sta sotto i gradini e non si muove: quando sale il primo, la foto lo copre */
/* ingresso: i gradini crescono dal basso, da sinistra a destra, poi compare il testo */
.js .vg:not(.in) .vg__bg{clip-path:inset(100% 0 0 0)}
.js .vg:not(.in) .vg__txt{opacity:0;transform:translateY(18px)}
.js .vg:not(.in) .vg__h{opacity:0}
.js .vg.in:not(.ready) .vg__bg{transition-duration:1.4s;transition-delay:calc((2 - var(--n)) * .2s)}
.js .vg.in:not(.ready) .vg__txt{transition-delay:calc((2 - var(--n)) * .2s + .6s)}

/* 4 · persone */
.people{padding-top:clamp(56px,7.5vw,112px)}
.people__grid{align-items:start;row-gap:28px}
.people__l{grid-column:1/7}
.people__r{grid-column:8/13}

/* 5 · sede: la foto dall'alto da bordo a bordo, titolo grande sopra, scheda blu con indirizzo e link che sporge
   dal bordo inferiore. La foto si rimpicciolisce piano con lo scroll (--p viene dallo script). Nessun numero:
   i metri quadri stanno sulla home. */
.sede{position:relative;z-index:2}
.ss__ph{position:relative;height:clamp(440px,56vw,840px);overflow:hidden;background:var(--navy)}
.ss__ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 46%;transform:scale(calc(1.14 - var(--p,0) * .14));will-change:transform}
.ss__ph::after{content:"";position:absolute;inset:0;background:linear-gradient(to top right,rgba(25,26,70,.9) 0,rgba(25,26,70,.42) 36%,rgba(25,26,70,0) 62%)}
.ss__t{position:absolute;inset:auto 0 0 0;z-index:1;padding-bottom:clamp(26px,4.2vw,68px)}
.ss__t h2{max-width:calc(100% - clamp(300px,32vw,420px) - 32px);color:#fff;font-size:clamp(34px,6vw,96px);line-height:1;text-wrap:initial}
.ss__c{position:absolute;left:0;right:0;bottom:-64px;z-index:2;display:flex;justify-content:flex-end;pointer-events:none}
.ss__card{pointer-events:auto;width:clamp(300px,32vw,420px);background:var(--navy);color:rgba(255,255,255,.84);padding:clamp(22px,2.6vw,36px)}
.ss__card strong{display:block;font-weight:600;color:#fff}
.ss__card .tlink{color:#fff}
.sede__links{display:flex;flex-direction:column;align-items:flex-start;margin-top:clamp(14px,1.6vw,22px)}

/* 6 · iscrizioni e certificazioni */
.inl{color:var(--navy);font-weight:500;background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:2px;transition:color .2s}
.inl:hover{color:var(--red)}
.why__l p{max-width:46ch}

/* 7 · chiusura: stesso fondo dei contatti della home, due riquadri al posto del modulo */
.cta{grid-column:7/13;display:grid;grid-template-columns:1fr 1fr;gap:24px}
.cta .tool{color:var(--text)}
.cta .tool--dark{background:var(--navy-d);color:rgba(255,255,255,.8)}
.tool--dark h3,.tool--dark .tlink{color:#fff}

/* ── movimento ── */
.js .phero [data-in]{opacity:0;transform:translateY(20px);animation:in 1s var(--ease) forwards;animation-delay:calc(var(--i,0) * .11s + .08s)}
@keyframes in{to{opacity:1;transform:none}}
.js .phero__photo img{opacity:0;animation:fade 1.4s ease .25s forwards}
@keyframes fade{to{opacity:1}}
.js .rule i{transform:scaleX(0);transition:transform 1.6s var(--ease)}
.js .rule.in i{transform:none}
.js .rv{opacity:0;transform:translateY(22px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0s)}
.js .rv.in{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation:none!important;transition:none!important}
  .js .phero [data-in],.js .phero__photo img,.js .rv{opacity:1;transform:none}
  .js .rule i{transform:none}
  .js .vg:not(.in) .vg__bg{clip-path:inset(calc(var(--n) * var(--st)) 0 0 0)}
  .js .vg:not(.in) :is(.vg__txt,.vg__h){opacity:1;transform:none}
}

/* ── responsive ── */
@media (max-width:1180px){
  .hdr__nav{display:none}
  .hdr__act{margin-left:auto}
  .menu-btn{display:inline-flex;align-items:center}
  .cta{grid-template-columns:1fr}
  .tool{min-height:0}
}
@media (max-width:960px){
  :root{--ah:38px}
  .phero__copy h1,.phero__side{grid-column:1/-1}
  .phero__side{margin-top:20px;padding-bottom:0}
  .phero__side p{max-width:52ch}
  /* la linea del tempo diventa una colonna: anno a sinistra, testo a destra */
  .tl ol{grid-auto-flow:row;grid-auto-columns:auto}
  .tl li{display:grid;grid-template-columns:clamp(104px,27vw,190px) 1fr;column-gap:20px;align-items:baseline;padding-block:22px;border-top:1px solid var(--line)}
  .tl li:first-child{border-top-color:var(--navy)}
  .tl li:last-child{border-bottom:1px solid var(--line)}
  .tl__y{height:auto;grid-row:1/3;font-size:clamp(26px,6.4vw,44px)}
  .tl li h3{margin-top:0}
  .tl li p{grid-column:2;max-width:none}
  .tl .rule{display:none}
  .people__l,.people__r,.why__l,.why__r,.contact__l,.cta{grid-column:1/-1}
  .ss__c{position:static;display:block;max-width:none;padding:0}
  .ss__card{width:auto;padding:28px var(--pad)}
  .ss__t h2{max-width:none}
  .cta{grid-template-columns:1fr 1fr}
  .contact__l{padding-bottom:0}
  .contact{padding-bottom:260px}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .hdr__act .btn{display:none}
  .phero__photo :is(img,video){object-position:56% 78%}
  .strip{height:auto;flex-direction:column}
  .strip .ph{flex:none;aspect-ratio:16/10}
  .strip .ph:nth-child(2){display:none}
  .vg{--st:0px;--base:0px;grid-template-columns:1fr}
  .vg__h,.vg__col{grid-area:auto}
  .vg__h{margin-bottom:24px}
  .vg__col{margin-left:calc((2 - var(--n)) * 7%)}
  .vg__bg{right:0}
  .vg__bg img{opacity:.36;transform:none}
  .vg__bg::after{opacity:1}
  .vg__txt .ar{margin-top:24px}
  .cta{grid-template-columns:1fr}
  .contact{padding-bottom:230px}
  .contact__red{left:40px;bottom:44px}
  .contact::before{-webkit-mask-position:-48px calc(100% + 20px);mask-position:-48px calc(100% + 20px)}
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

<!-- 1 · APERTURA -->
<section class="phero">
  <div class="wrap g12 phero__copy">
    <h1 class="disp" data-in style="--i:0">{!! __('azienda.hero.title') !!}</h1>
    <div class="phero__side">
      <p data-in style="--i:1">{{ __('azienda.hero.lead') }}</p>
    </div>
  </div>
  <div class="phero__photo">
    <div class="phero__media">
      <img src="{{ asset('img/sede-grande.webp') }}" alt="{{ __('azienda.hero.photo_alt') }}" width="1890" height="1082" fetchpriority="high">
      {{-- parte solo con JavaScript, non con «riduci movimento» né con risparmio dati --}}
      <video muted playsinline preload="none" aria-hidden="true" data-lg="{{ asset('video/azienda-sede-1080.mp4') }}" data-sm="{{ asset('video/azienda-sede-720.mp4') }}" data-first-lg="{{ asset('img/azienda-sede-inizio.webp') }}" data-first-sm="{{ asset('img/azienda-sede-inizio-720.webp') }}"></video>
      <video muted playsinline preload="none" aria-hidden="true" data-lg="{{ asset('video/azienda-deposito-1080.mp4') }}" data-sm="{{ asset('video/azienda-deposito-720.mp4') }}"></video>
    </div>
  </div>
</section>

<!-- 2 · STORIA -->
<section class="sec story" id="storia">
  <div class="wrap">
    <h2 class="disp rv">{{ __('azienda.story.title') }}</h2>
    <div class="tl rv">
      <ol>
        <li>
          <span class="tl__y">1968</span>
          <h3>{{ __('azienda.story.start.title') }}</h3>
          <p>{{ __('azienda.story.start.text') }}</p>
        </li>
        <li>
          <span class="tl__y">1981</span>
          <h3>{{ __('azienda.story.company.title') }}</h3>
          <p>{{ __('azienda.story.company.text') }}</p>
        </li>
        <li>
          <span class="tl__y">1992</span>
          <h3>{{ __('azienda.story.intermodal.title') }}</h3>
          <p>{{ __('azienda.story.intermodal.text') }}</p>
        </li>
        <li>
          <span class="tl__y">{{ __('azienda.story.today.year') }}</span>
          <h3>{{ __('azienda.story.today.title') }}</h3>
          <p>{{ __('azienda.story.today.text') }}</p>
        </li>
      </ol>
      <div class="rule" aria-hidden="true" style="--run:58vw"><i></i><svg class="ar ar--navy" style="--x:0%;--k:.5"><use href="#ar"/></svg><svg class="ar ar--red" style="--x:5%;--k:1"><use href="#ar"/></svg></div>
    </div>
  </div>
</section>

<!-- fascia di foto degli uffici: scrivania, direzione, riunione -->
<div class="strip" id="uffici">
  <figure class="ph" style="--f:1.5;--pos:56% 50%"><img loading="lazy" src="{{ asset('img/ufficio-scrivania.webp') }}" srcset="{{ asset('img/ufficio-scrivania-900.webp') }} 900w, {{ asset('img/ufficio-scrivania.webp') }} 1800w" sizes="(max-width:640px) 100vw, 45vw" alt="{{ __('azienda.offices.desk_alt') }}" width="1800" height="1200"></figure>
  <figure class="ph" style="--f:.85;--pos:48% 50%"><img loading="lazy" src="{{ asset('img/ufficio-direzione.webp') }}" srcset="{{ asset('img/ufficio-direzione-900.webp') }} 900w, {{ asset('img/ufficio-direzione.webp') }} 1500w" sizes="(max-width:640px) 100vw, 30vw" alt="{{ __('azienda.offices.management_alt') }}" width="1500" height="1000"></figure>
  <figure class="ph" style="--f:1.5;--pos:50% 55%"><img loading="lazy" src="{{ asset('img/ufficio-riunione.webp') }}" srcset="{{ asset('img/ufficio-riunione-900.webp') }} 900w, {{ asset('img/ufficio-riunione.webp') }} 1800w" sizes="(max-width:640px) 100vw, 45vw" alt="{{ __('azienda.offices.meeting_alt') }}" width="1800" height="1200"></figure>
</div>

<!-- 3 · VALORI -->
<section class="sec sec--surface val" id="valori">
  <!-- Le tre parole sono della brochure («un’azienda fondata su affidabilità, lavoro e attenzione al cliente»).
       Anche le righe sotto ogni parola sono frasi della brochure: provvisorie, da confermare. Le foto sono di sfondo. -->
  <div class="wrap">
    <div class="vg">
      <h2 class="disp vg__h">{!! __('azienda.values.title') !!}</h2>
      <article class="vg__col" style="--n:2;--c:1" tabindex="0">
        <div class="vg__bg"><img loading="lazy" src="{{ asset('img/rotatoria.webp') }}" alt="" width="1400" height="1796" style="--pos:50% 62%"></div>
        <div class="vg__txt"><h3>{{ __('azienda.values.reliability.title') }}</h3><p>{{ __('azienda.values.reliability.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></div>
      </article>
      <article class="vg__col" style="--n:1;--c:2" tabindex="0">
        <div class="vg__bg"><img loading="lazy" src="{{ asset('img/corsia.webp') }}" alt="" width="1500" height="997"></div>
        <div class="vg__txt"><h3>{{ __('azienda.values.work.title') }}</h3><p>{{ __('azienda.values.work.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></div>
      </article>
      <article class="vg__col" style="--n:0;--c:3" tabindex="0">
        <div class="vg__bg"><img loading="lazy" src="{{ asset('img/operativo-telefono.webp') }}" alt="" width="1600" height="1067" style="--pos:66% 40%"></div>
        <div class="vg__txt"><h3>{!! __('azienda.values.customer.title') !!}</h3><p>{{ __('azienda.values.customer.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></div>
      </article>
    </div>
  </div>
</section>

<!-- 4 · PERSONE -->
<!-- fascia di foto: le persone alternate ai mezzi su strada, scorre al contrario della Home -->
<div id="persone">
@include('site.partials.photo-band', ['label' => __('site.photos.band_team'), 'dir' => -1, 'photos' => [
  ['direzione-scrivania', 'site.photos.direzione_scrivania', 1.5, '50% 50%'],
  ['camion-curva', 'site.photos.camion_curva', 1.4, '50% 62%'],
  ['traffico-pc', 'site.photos.traffico_pc', 1.3, '58% 50%'],
  ['camion-strada', 'site.photos.camion_strada', 1.4, '50% 58%'],
  ['amministrazione', 'site.photos.amministrazione', 1.15, '45% 45%'],
  ['camion-rotatoria', 'site.photos.camion_rotatoria', 1.6, '50% 68%'],
  ['ufficio-confronto', 'site.photos.ufficio_confronto', 1.5, '45% 50%'],
  ['ufficio-documenti', 'azienda.people.photo_documents_alt', 1.1, '60% 60%'],
  ['traffico-telefono', 'site.photos.traffico_telefono', 1.1, '60% 50%'],
]])
</div>
<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--navy" style="--x:6%;--k:.5"><use href="#ar"/></svg><svg class="ar ar--red" style="--x:19%;--k:1"><use href="#ar"/></svg></div>
<section class="sec people">
  <div class="wrap g12 people__grid">
    <div class="people__l rv">
      <h2 class="disp">{{ __('azienda.people.title') }}</h2>
    </div>
    <div class="people__r rv" style="--d:.1s">
      <p class="statement">{{ __('azienda.people.statement') }}</p>
    </div>
  </div>
</section>

<!-- 5 · SEDE — indirizzo dal vecchio sito -->
<section class="sede" id="sede">
  <figure class="ss__ph" data-p>
    <img loading="lazy" src="{{ asset('img/sede-drone.webp') }}" srcset="{{ asset('img/sede-drone-900.webp') }} 900w, {{ asset('img/sede-drone.webp') }} 1800w" sizes="100vw" alt="{{ __('site.photos.sede_drone') }}" width="1800" height="1350">
    <figcaption class="wrap ss__t"><h2 class="disp">{!! __('azienda.site.title') !!}</h2></figcaption>
  </figure>
  <div class="wrap ss__c">
    <div class="ss__card">
      <p><strong>Autotrasporti Papagni Leonardo S.r.l.</strong>Via dei Calafati, 1-1/A<br>70056 Molfetta (BA)</p>
      <div class="sede__links">
        <a class="tlink" href="https://www.google.com/maps/search/?api=1&query=Via+dei+Calafati+1+Molfetta" target="_blank" rel="noopener"><span>{{ __('azienda.site.directions') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      </div>
    </div>
  </div>
</section>

<!-- 6 · ISCRIZIONI E CERTIFICAZIONI (da confermare con l'azienda: vengono dal sito del 2016) -->
<section class="sec why" id="certificazioni">
  <div class="wrap g12 why__grid">
    <div class="why__l rv">
      <h2 class="disp">{{ __('azienda.certifications.title') }}</h2>
      <p>{!! __('azienda.certifications.text', ['link' => '<a class="inl" href="'.e(site_url('parco-mezzi')).'#partenza">'.e(__('azienda.certifications.link')).'</a>']) !!}</p>
    </div>
    <ul class="alist why__r rv" style="--d:.1s">
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('azienda.certifications.hauliers') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('azienda.certifications.forwarders') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('azienda.certifications.iso') }}</li>
    </ul>
  </div>
</section>

<!-- 7 · CHIUSURA -->
<section class="sec contact" id="contatti">
  <svg class="contact__red" viewBox="0 0 147.8 145.2" aria-hidden="true"><polygon points="100,0 147.8,145.2 0,90.9 86.8,82.3"/></svg>
  <div class="wrap g12">
    <div class="contact__l rv">
      <h2 class="disp">{{ __('azienda.cta.title') }}</h2>
      <p class="lead">{{ __('azienda.cta.lead') }}</p>
    </div>
    <div class="cta">
      <a class="tool rv" href="{{ site_url('home') }}#contatti">
        <h3>{{ __('azienda.cta.quote.title') }}</h3>
        <p>{{ __('azienda.cta.quote.text') }}</p>
        <span class="tlink"><span>{{ __('azienda.cta.quote.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
      <a class="tool tool--dark rv" style="--d:.08s" href="{{ site_url('servizi') }}">
        <h3>{{ __('azienda.cta.services.title') }}</h3>
        <p>{{ __('azienda.cta.services.text') }}</p>
        <span class="tlink"><span>{{ __('azienda.cta.services.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp01 = v => Math.min(1, Math.max(0, v));

  const hdr = $('#hdr');

  // frecce dei divisori e della linea del tempo: seguono lo scroll con inerzia, ognuna con il suo passo (--k nel markup)
  const rules = $$('.rule, [data-p]').map(el => ({ el, cur: 0 }));
  let raf = 0, last = 0;
  const target = r => {
    const b = r.el.getBoundingClientRect();
    return clamp01((innerHeight - b.top) / (innerHeight + b.height));
  };
  const tick = now => {
    const a = 1 - Math.exp(-Math.min(64, now - last) / 320); last = now;
    let moving = false;
    rules.forEach(r => {
      const d = target(r) - r.cur;
      if (Math.abs(d) < .0004) return;
      r.cur += d * a; moving = true;
      r.el.style.setProperty('--p', r.cur.toFixed(4));
    });
    raf = moving ? requestAnimationFrame(tick) : 0;
  };
  const onScroll = () => {
    hdr.classList.toggle('is-stuck', scrollY > 8);
    if (!reduce && !raf) { last = performance.now(); raf = requestAnimationFrame(tick); }
  };
  addEventListener('scroll', onScroll, { passive: true });
  addEventListener('resize', onScroll);
  onScroll();

  // entrata dei blocchi e delle linee con freccia, una volta sola
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return;
    e.target.classList.add('in'); io.unobserve(e.target);
    if (e.target.classList.contains('vg')) setTimeout(() => e.target.classList.add('ready'), 2400);
  }), { threshold: .12, rootMargin: '0px 0px -8% 0px' });
  $$('.rv, .rule, .vg').forEach(el => io.observe(el));

  $('#yr').textContent = new Date().getFullYear();
})();

// apertura: due video del drone in ciclo, prima la sede e poi il deposito. Il primo entra in dissolvenza quando è
// pronto; poco prima della fine di ciascuno parte il successivo, che entra in dissolvenza sopra (stacco morbido).
// Il successivo si scarica solo quando il precedente è partito. Finché il primo carica, sotto c'è il suo primo
// fotogramma (vista dall'alto) al posto della foto frontale, così la dissolvenza d'ingresso non si nota.
// Si ferma se l'apertura esce dallo schermo e riprende quando torna.
(() => {
  const vids = [...document.querySelectorAll('.phero__photo video')];
  if (!vids.length || matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) return;
  const FADE = 1.2; // secondi, come la transizione nel CSS
  const small = matchMedia('(max-width:900px)').matches;
  const load = v => { if (!v.src) { v.src = small ? v.dataset.sm : v.dataset.lg; v.preload = 'auto'; } };
  const img = vids[0].parentElement.querySelector('img');
  img.src = small ? vids[0].dataset.firstSm : vids[0].dataset.firstLg;
  let cur = 0, switching = false, inView = true;
  vids.forEach(v => {
    v.muted = true;
    v.addEventListener('playing', () => {
      if (v !== vids[cur]) return;
      v.classList.add('on');
      load(vids[(cur + 1) % vids.length]);
    });
    // il nuovo è del tutto visibile: quello sotto si ferma e si nasconde
    v.addEventListener('transitionend', () => {
      if (v !== vids[cur] || !v.classList.contains('on')) return;
      vids.forEach(o => { if (o !== v) { o.pause(); o.classList.remove('on'); } });
      switching = false;
    });
    v.addEventListener('timeupdate', () => {
      if (v !== vids[cur] || switching || !v.duration || v.duration - v.currentTime > FADE) return;
      switching = true;
      cur = (cur + 1) % vids.length;
      const next = vids[cur];
      load(next);
      vids.forEach(o => o.classList.toggle('top', o === next));
      next.currentTime = 0;
      if (inView) next.play().catch(() => {});
    });
  });
  load(vids[0]);
  new IntersectionObserver(([e]) => {
    inView = e.isIntersecting;
    if (inView) vids[cur].play().catch(() => {}); else vids.forEach(v => v.pause());
  }).observe(img.closest('.phero__photo'));
})();
</script>
@endsection
