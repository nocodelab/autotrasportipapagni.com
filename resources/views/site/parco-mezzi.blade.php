@extends('site.layout')

@section('head')
<title>{{ __('parco-mezzi.meta.title') }}</title>
<meta name="description" content="{{ __('parco-mezzi.meta.description') }}">
<meta property="og:title" content="{{ __('parco-mezzi.meta.og_title') }}">
<meta property="og:description" content="{{ __('parco-mezzi.meta.og_description') }}">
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
.strip{display:flex;height:clamp(210px,36vw,560px)}
.strip .ph{flex:var(--f,1)}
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

/* ════════ pagina Parco mezzi ════════ */

/* 1 · apertura: titolo e riga di testo a sinistra; a destra tre foto ritagliate nella freccia del marchio, sopra una trama di
   frecce a solo bordo. Non c'è la linea con le frecce: l'apertura continua nella sezione dei mezzi. */
.phero{position:relative;z-index:1;display:flex;flex-direction:column;padding-top:var(--hdr);background:#fff;--edge:max(var(--pad),(100vw - var(--max)) / 2);--hb:clamp(200px,21vw,372px);--tx:clamp(220px,21vw,420px)}
.phero__bg{position:absolute;inset:0;pointer-events:none}
.phero__copy{position:relative;z-index:1;align-items:end;padding-top:clamp(28px,5.5vw,84px);padding-bottom:clamp(34px,4.2vw,76px)}
.phero__copy h1{grid-column:1/9}
.phero__side{grid-column:1/7;margin-top:clamp(16px,1.8vw,28px)}
.phero__side p{font-size:clamp(17px,1.3vw,19px);line-height:1.5;color:var(--ink);max-width:44ch}

/* le tre foto-freccia, sovrapposte: la grande sta dietro ed esce dal bordo destro del contenitore, la media e la piccola le stanno
   davanti. Stanno in basso, lontane dalla testata. Con lo scroll avanzano a passo diverso: --p è l'avanzamento già addolcito
   dallo script, --k dà il passo. --a e --b sono lo scostamento da destra e dal basso, in parti della freccia grande. */
.harr{position:absolute;height:var(--s);aspect-ratio:33.4/31.9;right:calc(var(--edge) + var(--hb) * var(--a));bottom:calc(var(--hb) * (var(--b) - .07));
  transform:translateX(calc(var(--p,0) * var(--k,1) * 20vw));will-change:transform}
.harr__c{width:100%;height:100%;clip-path:polygon(2.1% 0,38% 49.2%,0 100%,100% 48.6%)}
.harr img{width:100%;height:100%;max-width:none;object-fit:cover;object-position:var(--pos,50% 50%)}
.harr--1{--s:var(--hb);--a:-.16;--b:0;z-index:3}
.harr--2{--s:calc(var(--hb) * .62);--a:.5;--b:.3;z-index:4}
.harr--3{--s:calc(var(--hb) * .36);--a:.8;--b:.05;z-index:5}

/* la trama: le stesse frecce del modulo contatti, a solo bordo. Si perde verso sinistra, scende dietro la sezione dei mezzi
   (che non ha fondo proprio) e sfuma fin sotto il disegno. */
.htex{position:absolute;inset:0 0 auto 0;height:calc(100% + var(--tx));background:var(--navy);opacity:.22;
  -webkit-mask-image:url(/img/pattern-linee.svg),linear-gradient(to right,transparent 28%,#000 78%),linear-gradient(to bottom,#000 0,#000 calc(100% - var(--tx) * 1.15),transparent 100%);-webkit-mask-size:2880px 1350px,100% 100%,100% 100%;-webkit-mask-position:right -60px top -90px,0 0,0 0;-webkit-mask-repeat:no-repeat;-webkit-mask-composite:source-in,source-in;
  mask-image:url(/img/pattern-linee.svg),linear-gradient(to right,transparent 28%,#000 78%),linear-gradient(to bottom,#000 0,#000 calc(100% - var(--tx) * 1.15),transparent 100%);mask-size:2880px 1350px,100% 100%,100% 100%;mask-position:right -60px top -90px,0 0,0 0;mask-repeat:no-repeat;mask-composite:intersect,intersect}

/* 2 · i mezzi: indice verticale a sinistra, i sei disegni nella stessa cella a destra. Sotto gli 860 px le voci
   diventano fasce impilate e si apre quella scelta. I disegni prendono i colori dalle variabili --bl, --bf, --bw. */
.bp{position:relative;z-index:2;padding-block:clamp(26px,3.2vw,50px) clamp(48px,6vw,92px);
  --bl:var(--navy);--bf:var(--surface);--bw:var(--navy);--bwl:rgba(255,255,255,.78);--nav:clamp(250px,23vw,340px)}

/* fasce impilate: forma di base, per gli schermi stretti */
.vx__it{border-bottom:1px solid var(--line)}
.vx__h{display:flex;align-items:center;gap:clamp(12px,1.3vw,18px);width:100%;min-height:clamp(62px,5.6vw,86px);padding-block:10px;text-align:left;
  font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(15px,1.5vw,23px);line-height:1.15;color:var(--navy);outline-offset:-3px;transition:color .35s,border-color .35s}
.vx__it.on .vx__h{font-weight:400}
.vx__mini{margin-left:auto;flex:none;height:clamp(24px,2.7vw,40px);width:auto;overflow:visible;opacity:.7;transition:opacity .35s}
.vx__it.on .vx__mini{opacity:0}
.vx__mini *{vector-effect:non-scaling-stroke;stroke-linejoin:round}
.vx__mini .b,.vx__mini .l{fill:none;stroke:var(--navy);stroke-width:1}
.vx__mini .w{fill:var(--navy);stroke:var(--navy);stroke-width:1}
.vx__mini :is(.t,.u,.d,.g,.wh circle+circle){display:none}
.vx__b{display:grid;grid-template-rows:0fr;transition:grid-template-rows .9s var(--ease)}
.vx__it.on .vx__b{grid-template-rows:1fr}
.vx__bi{min-height:0;overflow:hidden}

.bp__fig{position:relative;margin:0;aspect-ratio:1960/812}
/* la linea di terra: il mezzo ci appoggia sopra */
.bp__fig::before{content:"";position:absolute;left:0;right:0;top:var(--gy,59.11%);height:1px;background:var(--bl);opacity:.34}
.bp__draw{position:absolute;inset:0}
.bp__draw.wipe{animation:wipe 1.3s var(--ease) both}
@keyframes wipe{from{clip-path:inset(-12% 100% -4% -4%)}to{clip-path:inset(-12% -4% -4% -4%)}}
.bp__draw svg{width:100%;height:100%;overflow:visible}
.bp__draw svg *{vector-effect:non-scaling-stroke;stroke-linejoin:round;stroke-linecap:round}
.bp__draw .b{fill:var(--bf);stroke:var(--bl);stroke-width:1.5}
.bp__draw .w{fill:var(--bw);stroke:var(--bl);stroke-width:1.5}
.bp__draw .l{fill:none;stroke:var(--bl);stroke-width:1.5}
.bp__draw .t{fill:none;stroke:var(--bl);stroke-opacity:.62;stroke-width:1}
.bp__draw .u{fill:none;stroke:var(--bl);stroke-opacity:.26;stroke-width:1}
.bp__draw .g{fill:var(--bl);fill-opacity:.13;stroke:var(--bl);stroke-opacity:.66;stroke-width:1}
.bp__draw .d{fill:var(--bl);fill-opacity:.6;stroke:none}
.bp__draw .wh .t{stroke:var(--bwl);stroke-opacity:1}
.bp__draw .wh .d{fill:var(--bwl);fill-opacity:1}
.bp__draw .p{fill:var(--bl);fill-opacity:0;stroke:var(--bl);stroke-opacity:.36;stroke-width:1;transition:fill-opacity .45s ease,stroke-opacity .45s ease}
.bp__draw .p.on{fill-opacity:1;stroke-opacity:1}
.bp__draw .dm{fill:none;stroke:var(--bl);stroke-opacity:.7;stroke-width:1}
.bp__draw .dt{fill:var(--bl);stroke:none;font-size:calc(14px / var(--k,1));font-weight:500;letter-spacing:.01em}

/* scheda del mezzo */
.bp__it{padding-block:clamp(16px,2vw,28px) clamp(20px,2.4vw,34px)}
.bp__n{max-width:34ch;font-size:clamp(19px,1.75vw,26px);line-height:1.32;letter-spacing:-.012em;color:var(--navy);text-wrap:pretty}
.bp__d{display:grid;grid-template-columns:repeat(3,minmax(min-content,1fr));margin-top:clamp(20px,2.4vw,32px)}
.bp__d>div{display:flex;flex-direction:column-reverse;justify-content:flex-end;gap:10px;padding:2px clamp(12px,1.5vw,24px) 6px;border-left:1px solid var(--line)}
.bp__d>div:first-child{border-left:0;padding-left:0}
.bp__d dd{font-stretch:125%;font-weight:300;font-size:clamp(21px,2.1vw,32px);line-height:1;color:var(--navy);white-space:nowrap}
.bp__d dd small{font-stretch:100%;font-weight:400;font-size:.46em;color:var(--text);margin-right:.2em;white-space:normal}
.bp__d dt{font-size:15px;line-height:1.35}
.bp__note{margin-top:clamp(16px,2vw,26px);font-size:14px;color:#7A7C93}

@media (min-width:861px){
  .bp__in{display:grid;grid-template-columns:var(--nav) minmax(0,1fr);grid-template-rows:repeat(6,auto) 1fr auto;column-gap:clamp(28px,4vw,64px)}
  .vx,.vx__it{display:contents}
  .vx__t{grid-column:1}
  .vx__it:nth-child(1) .vx__t{grid-row:1}
  .vx__it:nth-child(2) .vx__t{grid-row:2}
  .vx__it:nth-child(3) .vx__t{grid-row:3}
  .vx__it:nth-child(4) .vx__t{grid-row:4}
  .vx__it:nth-child(5) .vx__t{grid-row:5}
  .vx__it:nth-child(6) .vx__t{grid-row:6}
  .vx__mini{display:none}
  /* le voci non scelte restano attenuate; quella scelta è piena e ha il filetto blu */
  .vx__h{min-height:clamp(54px,4.7vw,70px);font-size:clamp(14px,1.22vw,19px);border-bottom:1px solid var(--line);color:rgba(36,38,93,.5)}
  .vx__h:hover{color:var(--navy)}
  .vx__it.on .vx__h{color:var(--navy);border-bottom-color:var(--navy)}
  .vx__b{grid-column:2;grid-row:1/8;display:block;opacity:0;visibility:hidden;transition:opacity .3s ease,visibility .3s}
  .vx__it.on .vx__b{opacity:1;visibility:visible;transition-delay:.22s}
  .vx__bi{overflow:visible}
  .bp__it{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);column-gap:clamp(24px,3vw,48px);align-items:start}
  .bp__d{margin-top:0}
  .bp__d>div:first-child{border-left:1px solid var(--line);padding-left:clamp(12px,1.5vw,24px)}
  .bp__note{grid-column:2;grid-row:8;margin-top:0}
}

/* il carico: barra fissa che sale dal basso mentre si guardano i mezzi e riscende quando si lascia la sezione.
   Il cursore è la freccia del marchio; i pallet si accendono nella pianta e, superata la capienza, cambia il mezzo. */
.load{position:fixed;inset:auto 0 0 0;z-index:50;background:#fff;border-top:1px solid var(--navy);box-shadow:0 -14px 44px rgba(25,26,70,.1);padding-bottom:env(safe-area-inset-bottom,0px);
  transform:translateY(calc(100% + 50px));visibility:hidden;transition:transform .9s var(--ease),visibility .9s}
.load.on{transform:none;visibility:visible}
.load__in{display:flex;align-items:center;gap:14px clamp(22px,3vw,52px);min-height:92px;padding-block:12px}
.load__q{flex:0 0 auto;display:flex;align-items:center;gap:clamp(16px,2vw,30px)}
.load__q label{font-size:clamp(15px,1.15vw,17px);line-height:1.3;color:var(--ink);max-width:14ch}
.load .sm{display:none}
.load__n{display:flex;align-items:baseline;gap:10px;white-space:nowrap}
.load__n output{font-stretch:125%;font-weight:300;font-size:clamp(32px,3vw,46px);line-height:1;color:var(--navy);font-variant-numeric:tabular-nums;min-width:1.5em}
.load__r{flex:1 1 280px;min-width:0;position:relative;padding-bottom:22px}
.load__r input{-webkit-appearance:none;appearance:none;display:block;width:100%;height:40px;margin:0;background:transparent;cursor:pointer;outline-offset:2px}
.load__r input::-webkit-slider-runnable-track{height:1px;background:linear-gradient(to right,var(--navy) var(--f,0%),#B9BCD0 var(--f,0%))}
.load__r input::-moz-range-track{height:1px;background:linear-gradient(to right,var(--navy) var(--f,0%),#B9BCD0 var(--f,0%))}
.load__r input::-webkit-slider-thumb{-webkit-appearance:none;width:34px;height:32px;margin-top:-16px;border:0;border-radius:0;background:var(--red);clip-path:polygon(2% 0,38% 49%,0 100%,100% 48.6%)}
.load__r input::-moz-range-thumb{width:34px;height:32px;border:0;border-radius:0;background:var(--red);clip-path:polygon(2% 0,38% 49%,0 100%,100% 48.6%)}
.load__m{position:absolute;inset:auto 0 0 0;height:26px;pointer-events:none}
.load__m span{position:absolute;top:0;left:calc(17px + (100% - 34px) * var(--at));transform:translateX(-50%);padding-top:10px;font-size:14px;line-height:1;color:#8A8CA3;transition:color .3s}
.load__m span::before{content:"";position:absolute;left:50%;top:0;width:1px;height:6px;background:currentColor}
.load__m span.on{color:var(--navy);font-weight:600}
.load__go{flex:0 0 auto}

/* 3 · prima di ogni partenza: stesso blocco dei trasporti internazionali nella pagina Servizi (foto da bordo a bordo,
   titolo grande, fascia blu a cavallo del bordo inferiore). La foto si rimpicciolisce piano con lo scroll. */
.go{--lap:clamp(44px,8.4vw,124px);position:relative;z-index:1;padding-bottom:clamp(64px,8vw,120px)}
.go__ph{position:relative;margin:0;height:clamp(430px,52vw,790px);overflow:hidden;background:var(--navy)}
.go__ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 40%;transform:scale(calc(1.1 - var(--p,0) * .1));will-change:transform}
.go__ph::after{content:"";position:absolute;inset:0;background:linear-gradient(to top right,rgba(25,26,70,.94) 0,rgba(25,26,70,.56) 36%,rgba(25,26,70,0) 68%)}
.go__t{position:absolute;inset:auto 0 0 0;z-index:1;padding-bottom:calc(var(--lap) + clamp(22px,3vw,48px))}
.go__t h2{color:#fff;font-size:clamp(25px,6vw,96px);line-height:1;text-wrap:initial}
.modes{position:relative;z-index:2;margin-top:calc(-1 * var(--lap));display:grid;grid-template-columns:repeat(4,minmax(0,1fr));background:var(--navy);color:rgba(255,255,255,.86)}
.modes li{display:flex;flex-direction:column;min-height:clamp(240px,23vw,340px);padding:clamp(22px,2.6vw,38px);border-left:1px solid rgba(255,255,255,.2)}
.modes li:first-child{border-left:0}
.modes h3{font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(18px,1.75vw,26px);line-height:1.12;color:#fff}
.modes p{margin-top:clamp(10px,1.2vw,16px);padding-bottom:26px;max-width:32ch}
.modes .inl{color:#fff}
.modes .inl:hover{color:#fff;background-image:linear-gradient(var(--red),var(--red))}
.modes .ar{width:26px;height:25px;margin-top:auto;color:var(--navy-l);transition:color .5s,transform .8s var(--ease)}
.modes li:last-child .ar{color:var(--red)}
.modes li:hover .ar{color:var(--red);transform:translateX(7px)}
.inl{color:var(--navy);font-weight:500;background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:2px;transition:color .2s}
.inl:hover{color:var(--red)}

/* 4 · chiusura: come nelle altre pagine */
.cta{grid-column:7/13;display:grid;grid-template-columns:1fr 1fr;gap:24px}
.cta .tool{color:var(--text)}
.cta .tool--dark{background:var(--navy-d);color:rgba(255,255,255,.8)}
.tool--dark h3,.tool--dark .tlink{color:#fff}

/* ── movimento ── */
.js .phero [data-in]{opacity:0;transform:translateY(20px);animation:in 1s var(--ease) forwards;animation-delay:calc(var(--i,0) * .11s + .08s)}
@keyframes in{to{opacity:1;transform:none}}
.js .harr{animation:harr 1.9s cubic-bezier(.16,.84,.2,1) both;animation-delay:calc(var(--i,0) * .2s + .2s)}
@keyframes harr{from{opacity:0;translate:-12vw 0}to{opacity:1;translate:0 0}}
.js .rule i{transform:scaleX(0);transition:transform 1.6s var(--ease)}
.js .rule.in i{transform:none}
.js .rv{opacity:0;transform:translateY(22px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0s)}
.js .rv.in{opacity:1;transform:none}
html:not(.js) :is(.bp__fig,.load,.vx__mini){display:none}
html:not(.js) .vx__b{grid-template-rows:1fr}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation:none!important;transition:none!important}
  .js .phero [data-in],.js .rv{opacity:1;transform:none}
  .js .rule i{transform:none}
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
  .phero__side p{max-width:52ch}
  .modes{grid-template-columns:1fr 1fr}
  .modes li{min-height:clamp(190px,30vw,260px)}
  .modes li:nth-child(odd){border-left:0}
  .modes li:nth-child(n+3){border-top:1px solid rgba(255,255,255,.2)}
  .contact__l,.cta{grid-column:1/-1}
  .cta{grid-template-columns:1fr 1fr}
  .contact__l{padding-bottom:0}
  .contact{padding-bottom:260px}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
}
@media (max-width:860px){
  .load__in{flex-wrap:wrap;min-height:0;padding-block:12px 10px}
  .load__q{flex:1 1 auto}
  .load__q label{max-width:none}
  .load__r{flex:1 1 100%;order:3}
}
@media (max-width:760px){
  /* apertura: foto e frecce scendono sotto il testo */
  .phero__copy{padding-bottom:22px}
  .phero{--hb:clamp(150px,44vw,300px);--tx:150px}
  .phero__bg{position:relative;order:2;height:clamp(170px,50vw,330px);margin-top:6px}
  .htex{-webkit-mask-size:1920px 900px,100% 100%,100% 100%;mask-size:1920px 900px,100% 100%,100% 100%}
  /* la tavola ha altezza fissa: lo script inquadra il singolo mezzo invece di tenerli tutti nella stessa scala */
  .bp__fig{aspect-ratio:auto;height:clamp(190px,54vw,400px)}
  .bp__draw .b,.bp__draw .w,.bp__draw .l{stroke-width:1.15}
  .bp__draw .t,.bp__draw .u,.bp__draw .g,.bp__draw .p,.bp__draw .dm{stroke-width:.7}
  .bp__draw .dt{font-size:calc(13px / var(--k,1))}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .hdr__act .btn{display:none}
  .bp__d>div{padding-inline:12px}
  .bp__d dd{font-size:21px}
  .bp__d dt{font-size:14px}
  .load .lg{display:none}
  .load .sm{display:inline}
  .load__q{gap:12px}
  .load__in{column-gap:12px}
  .load__n output{font-size:30px}
  .load__go{min-height:44px;padding:0 14px 0 16px;font-size:15px;gap:10px}
  .modes{grid-template-columns:1fr}
  .modes li{min-height:0;border-left:0}
  .modes li:nth-child(n+2){border-top:1px solid rgba(255,255,255,.2)}
  .modes .ar{width:20px;height:19px;margin-top:22px}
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

<!-- 1 · APERTURA — titolo e sottotitolo [M]. Il titolo poggia su «Mezzi propri operativi su tutto il territorio nazionale» [B]. -->
<section class="phero">
  <div class="phero__bg" aria-hidden="true">
    <div class="harr harr--1" data-p data-tau="520" style="--k:1;--i:2"><div class="harr__c" style="--pos:62% 50%"><img src="{{ asset('img/piazzale.webp') }}" alt="" width="1600" height="896"></div></div>
    <div class="harr harr--2" data-p data-tau="760" style="--k:.5;--i:1"><div class="harr__c" style="--pos:36% 62%"><img src="{{ asset('img/ribalta.webp') }}" alt="" width="1200" height="995"></div></div>
    <div class="harr harr--3" data-p data-tau="980" style="--k:.22;--i:0"><div class="harr__c" style="--pos:50% 60%"><img src="{{ asset('img/rotatoria.webp') }}" alt="" width="1400" height="1796"></div></div>
    <div class="htex"></div>
  </div>
  <div class="wrap g12 phero__copy">
    <h1 class="disp" data-in style="--i:0">{!! __('parco-mezzi.hero.title') !!}</h1>
    <div class="phero__side">
      <p data-in style="--i:1">{{ __('parco-mezzi.hero.text') }}</p>
    </div>
  </div>
</section>

<!-- 2 · I MEZZI — le sei tipologie sono un'ipotesi [M]: l'azienda non ha ancora fornito l'elenco. Nomi, righe d'uso e
     valori sono miei; misure e portate sono valori tipici di categoria e vanno sostituiti con quelli dei libretti.
     «Casse mobili» per l'intermodale viene dal vecchio sito [V]. L'isotermico è l'ipotesi più incerta: la brochure dice
     solo «mezzi idonei al trasporto HACCP». I disegni sono generati dallo script a partire dalle misure in centimetri:
     cambiando i numeri nello script, profilo, pianta e quote si ridisegnano. -->
<section class="bp" id="mezzi">
  <div class="wrap">
    <div class="bp__in">
      <div class="vx">
      <div class="vx__it on">
        <h2 class="vx__t"><button class="vx__h" id="t0" aria-expanded="true" aria-controls="v0"><span>{!! __('parco-mezzi.vehicles.rigid_2.title') !!}</span><svg class="vx__mini" aria-hidden="true"></svg></button></h2>
        <div class="vx__b" id="v0" role="region" aria-labelledby="t0"><div class="vx__bi">
          <figure class="bp__fig"><div class="bp__draw"><svg viewBox="0 0 1960 812" role="img" aria-label="{{ __('parco-mezzi.fleet.aria', ['name' => __('parco-mezzi.vehicles.rigid_2.name')]) }}"></svg></div></figure>
          <div class="bp__it"><p class="bp__n">{{ __('parco-mezzi.vehicles.rigid_2.text') }}</p><dl class="bp__d"><div><dt>{{ __('parco-mezzi.fleet.length') }}</dt><dd>{{ __('parco-mezzi.vehicles.rigid_2.size') }}</dd></div><div><dt>{{ __('parco-mezzi.fleet.pallets') }}</dt><dd>18</dd></div><div><dt>{{ __('parco-mezzi.fleet.payload') }}</dt><dd>{!! __('parco-mezzi.vehicles.rigid_2.payload') !!}</dd></div></dl></div>
        </div></div>
      </div>
      <div class="vx__it">
        <h2 class="vx__t"><button class="vx__h" id="t1" aria-expanded="false" aria-controls="v1"><span>{!! __('parco-mezzi.vehicles.rigid_3.title') !!}</span><svg class="vx__mini" aria-hidden="true"></svg></button></h2>
        <div class="vx__b" id="v1" role="region" aria-labelledby="t1"><div class="vx__bi">
          <figure class="bp__fig"><div class="bp__draw"><svg viewBox="0 0 1960 812" role="img" aria-label="{{ __('parco-mezzi.fleet.aria', ['name' => __('parco-mezzi.vehicles.rigid_3.name')]) }}"></svg></div></figure>
          <div class="bp__it"><p class="bp__n">{{ __('parco-mezzi.vehicles.rigid_3.text') }}</p><dl class="bp__d"><div><dt>{{ __('parco-mezzi.fleet.length') }}</dt><dd>{{ __('parco-mezzi.vehicles.rigid_3.size') }}</dd></div><div><dt>{{ __('parco-mezzi.fleet.pallets') }}</dt><dd>24</dd></div><div><dt>{{ __('parco-mezzi.fleet.payload') }}</dt><dd>{!! __('parco-mezzi.vehicles.rigid_3.payload') !!}</dd></div></dl></div>
        </div></div>
      </div>
      <div class="vx__it">
        <h2 class="vx__t"><button class="vx__h" id="t2" aria-expanded="false" aria-controls="v2"><span>{!! __('parco-mezzi.vehicles.artic_curtain.title') !!}</span><svg class="vx__mini" aria-hidden="true"></svg></button></h2>
        <div class="vx__b" id="v2" role="region" aria-labelledby="t2"><div class="vx__bi">
          <figure class="bp__fig"><div class="bp__draw"><svg viewBox="0 0 1960 812" role="img" aria-label="{{ __('parco-mezzi.fleet.aria', ['name' => __('parco-mezzi.vehicles.artic_curtain.name')]) }}"></svg></div></figure>
          <div class="bp__it"><p class="bp__n">{{ __('parco-mezzi.vehicles.artic_curtain.text') }}</p><dl class="bp__d"><div><dt>{{ __('parco-mezzi.fleet.length') }}</dt><dd>{{ __('parco-mezzi.vehicles.artic_curtain.size') }}</dd></div><div><dt>{{ __('parco-mezzi.fleet.pallets') }}</dt><dd>33</dd></div><div><dt>{{ __('parco-mezzi.fleet.payload') }}</dt><dd>{!! __('parco-mezzi.vehicles.artic_curtain.payload') !!}</dd></div></dl></div>
        </div></div>
      </div>
      <div class="vx__it">
        <h2 class="vx__t"><button class="vx__h" id="t3" aria-expanded="false" aria-controls="v3"><span>{!! __('parco-mezzi.vehicles.artic_box.title') !!}</span><svg class="vx__mini" aria-hidden="true"></svg></button></h2>
        <div class="vx__b" id="v3" role="region" aria-labelledby="t3"><div class="vx__bi">
          <figure class="bp__fig"><div class="bp__draw"><svg viewBox="0 0 1960 812" role="img" aria-label="{{ __('parco-mezzi.fleet.aria', ['name' => __('parco-mezzi.vehicles.artic_box.name')]) }}"></svg></div></figure>
          <div class="bp__it"><p class="bp__n">{{ __('parco-mezzi.vehicles.artic_box.text') }}</p><dl class="bp__d"><div><dt>{{ __('parco-mezzi.fleet.length') }}</dt><dd>{{ __('parco-mezzi.vehicles.artic_box.size') }}</dd></div><div><dt>{{ __('parco-mezzi.fleet.pallets') }}</dt><dd>33</dd></div><div><dt>{{ __('parco-mezzi.fleet.payload') }}</dt><dd>{!! __('parco-mezzi.vehicles.artic_box.payload') !!}</dd></div></dl></div>
        </div></div>
      </div>
      <div class="vx__it">
        <h2 class="vx__t"><button class="vx__h" id="t4" aria-expanded="false" aria-controls="v4"><span>{!! __('parco-mezzi.vehicles.road_train.title') !!}</span><svg class="vx__mini" aria-hidden="true"></svg></button></h2>
        <div class="vx__b" id="v4" role="region" aria-labelledby="t4"><div class="vx__bi">
          <figure class="bp__fig"><div class="bp__draw"><svg viewBox="0 0 1960 812" role="img" aria-label="{{ __('parco-mezzi.fleet.aria', ['name' => __('parco-mezzi.vehicles.road_train.name')]) }}"></svg></div></figure>
          <div class="bp__it"><p class="bp__n">{{ __('parco-mezzi.vehicles.road_train.text') }}</p><dl class="bp__d"><div><dt>{{ __('parco-mezzi.fleet.length') }}</dt><dd>{{ __('parco-mezzi.vehicles.road_train.size') }}</dd></div><div><dt>{{ __('parco-mezzi.fleet.pallets') }}</dt><dd>38</dd></div><div><dt>{{ __('parco-mezzi.fleet.payload') }}</dt><dd>{!! __('parco-mezzi.vehicles.road_train.payload') !!}</dd></div></dl></div>
        </div></div>
      </div>
      <div class="vx__it">
        <h2 class="vx__t"><button class="vx__h" id="t5" aria-expanded="false" aria-controls="v5"><span>{!! __('parco-mezzi.vehicles.container.title') !!}</span><svg class="vx__mini" aria-hidden="true"></svg></button></h2>
        <div class="vx__b" id="v5" role="region" aria-labelledby="t5"><div class="vx__bi">
          <figure class="bp__fig"><div class="bp__draw"><svg viewBox="0 0 1960 812" role="img" aria-label="{{ __('parco-mezzi.fleet.aria', ['name' => __('parco-mezzi.vehicles.container.name')]) }}"></svg></div></figure>
          <div class="bp__it"><p class="bp__n">{{ __('parco-mezzi.vehicles.container.text') }}</p><dl class="bp__d"><div><dt>{{ __('parco-mezzi.fleet.units') }}</dt><dd>{{ __('parco-mezzi.vehicles.container.size') }}</dd></div><div><dt>{{ __('parco-mezzi.fleet.pallets') }}</dt><dd>25</dd></div><div><dt>{{ __('parco-mezzi.fleet.payload') }}</dt><dd>{!! __('parco-mezzi.vehicles.container.payload') !!}</dd></div></dl></div>
        </div></div>
      </div>
      </div>
      <p class="bp__note">{{ __('parco-mezzi.fleet.note') }}</p>
    </div>
  </div>
</section>

<!-- il carico, in barra fissa: la mostra e la nasconde lo script, secondo la posizione della sezione dei mezzi -->
<div class="load" id="load" role="group" aria-label="{{ __('parco-mezzi.load.aria') }}" inert>
  <div class="wrap load__in">
    <div class="load__q">
      <label for="pl"><span class="lg">{{ __('parco-mezzi.load.question') }}</span><span class="sm" aria-hidden="true">{{ __('parco-mezzi.load.question_short') }}</span></label>
      <p class="load__n"><output id="plOut" for="pl">12</output><span id="plCap">{{ __('parco-mezzi.load.cap', ['n' => 18]) }}</span></p>
    </div>
    <div class="load__r">
      <input id="pl" type="range" min="1" max="38" step="1" value="12">
      <div class="load__m" id="plMarks" aria-hidden="true"></div>
    </div>
    <a class="btn load__go" id="plGo" href="{{ site_url('home') }}#contatti"><span class="lg">{{ __('parco-mezzi.load.quote') }}</span><span class="sm">{{ __('parco-mezzi.load.quote_short') }}</span> <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
  </div>
</div>

<!-- 3 · PRIMA DI OGNI PARTENZA — titolo [M]. «Controlli periodici» e «Autisti qualificati»: la frase della brochure
     divisa in due [B]. «Merci pericolose»: frase del vecchio sito [V]. «Merce alimentare»: voce della brochure [B],
     il rimando al magazzino è mio. Da chiedere all'azienda: officina, classe Euro, età media dei mezzi, localizzazione
     satellitare, numero di mezzi e di autisti, e che cosa rende i mezzi idonei all'alimentare. -->
<section class="go" id="partenza">
  <figure class="go__ph" data-p>
    <img loading="lazy" src="{{ asset('img/motrici.webp') }}" alt="{{ __('parco-mezzi.checks.img_alt') }}" width="1700" height="956">
    <figcaption class="wrap go__t"><h2 class="disp">{!! __('parco-mezzi.checks.title') !!}</h2></figcaption>
  </figure>
  <div class="wrap">
    <ul class="modes">
      <li class="rv"><h3>{{ __('parco-mezzi.checks.inspections.title') }}</h3><p>{{ __('parco-mezzi.checks.inspections.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
      <li class="rv" style="--d:.08s"><h3>{{ __('parco-mezzi.checks.drivers.title') }}</h3><p>{{ __('parco-mezzi.checks.drivers.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
      <li class="rv" style="--d:.16s"><h3>{{ __('parco-mezzi.checks.adr.title') }}</h3><p>{{ __('parco-mezzi.checks.adr.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
      <li class="rv" style="--d:.24s"><h3>{{ __('parco-mezzi.checks.food.title') }}</h3><p>{!! __('parco-mezzi.checks.food.text', ['link' => '<a class="inl" href="'.site_url('home').'#struttura">'.e(__('parco-mezzi.checks.food.link')).'</a>']) !!}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
    </ul>
  </div>
</section>

<!-- 4 · CHIUSURA — stesso blocco delle pagine Azienda e Servizi -->
<section class="sec contact" id="contatti">
  <svg class="contact__red" viewBox="0 0 147.8 145.2" aria-hidden="true"><polygon points="100,0 147.8,145.2 0,90.9 86.8,82.3"/></svg>
  <div class="wrap g12">
    <div class="contact__l rv">
      <h2 class="disp">{{ __('parco-mezzi.contact.title') }}</h2>
      <p class="lead">{{ __('parco-mezzi.contact.lead') }}</p>
    </div>
    <div class="cta">
      <a class="tool rv" href="{{ site_url('home') }}#contatti">
        <h3>{{ __('parco-mezzi.contact.quote.title') }}</h3>
        <p>{{ __('parco-mezzi.contact.quote.text') }}</p>
        <span class="tlink"><span>{{ __('parco-mezzi.contact.quote.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
      <a class="tool tool--dark rv" style="--d:.08s" href="{{ site_url('servizi') }}">
        <h3>{{ __('parco-mezzi.contact.services.title') }}</h3>
        <p>{{ __('parco-mezzi.contact.services.text') }}</p>
        <span class="tlink"><span>{{ __('parco-mezzi.contact.services.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
    </div>
  </div>
</section>
@endsection

@section('scripts')
@php
  // testi dello script: il contatore dei posti e, per ogni mezzo, il nome e le quote del disegno
  $js = [
    'cap' => __('parco-mezzi.load.cap'),
    'vehicles' => array_map(fn ($v) => ['name' => $v['name'], 'dims' => $v['dims']], __('parco-mezzi.vehicles')),
  ];
@endphp
<script>
(() => {
  const T = @json($js), V = T.vehicles;
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp01 = v => Math.min(1, Math.max(0, v));

  const hdr = $('#hdr');

  // frecce dei divisori e foto: seguono lo scroll con inerzia (--k nel markup dà il passo)
  const rules = $$('.rule, [data-p]').map(el => ({ el, cur: 0, tau: +el.dataset.tau || 320, hero: el.classList.contains('harr') }));
  const heroEl = $('.phero');
  const easeIO = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
  let raf = 0, last = 0;
  const target = r => {
    if (r.hero) return easeIO(clamp01(scrollY / (heroEl.offsetHeight || 1)));
    const b = r.el.getBoundingClientRect();
    return clamp01((innerHeight - b.top) / (innerHeight + b.height));
  };
  const tick = now => {
    const dt = Math.min(64, now - last); last = now;
    let moving = false;
    rules.forEach(r => {
      const d = target(r) - r.cur;
      if (Math.abs(d) < .0004) return;
      r.cur += d * (1 - Math.exp(-dt / r.tau)); moving = true;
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

  /* ───────── la tavola dei mezzi ─────────
     Tutte le misure sono in centimetri. Il muso del mezzo sta a x = 0 e il mezzo si sviluppa verso sinistra
     (x negative); le altezze si misurano da terra. Y() le porta nelle coordinate del disegno.
     Sopra c'è il profilo, sotto la pianta del piano di carico con gli europallet, allineata al profilo. */
  const G = 480, P0 = 548, VH = 812;
  const Y = h => G - h;
  const r1 = v => Math.round(v * 10) / 10;
  const rect = (c, x, h, w, hh, rx) => `<rect class="${c}" x="${r1(x)}" y="${r1(Y(h + hh))}" width="${r1(w)}" height="${r1(hh)}"${rx ? ` rx="${rx}"` : ''}/>`;
  const line = (c, x1, h1, x2, h2) => `<path class="${c}" d="M${r1(x1)},${r1(Y(h1))}L${r1(x2)},${r1(Y(h2))}"/>`;
  const poly = (c, pts, open) => `<path class="${c}" d="M${pts.map(p => r1(p[0]) + ',' + r1(Y(p[1]))).join('L')}${open ? '' : 'Z'}"/>`;

  const wheel = x => {
    const cy = Y(52);
    let s = `<circle class="w" cx="${x}" cy="${cy}" r="52"/><circle class="t" cx="${x}" cy="${cy}" r="31"/><circle class="t" cx="${x}" cy="${cy}" r="11"/>`;
    for (let i = 0; i < 8; i++) { const a = i * Math.PI / 4 + .39; s += `<circle class="d" cx="${r1(x + 20.5 * Math.cos(a))}" cy="${r1(cy + 20.5 * Math.sin(a))}" r="2.3"/>`; }
    return `<g class="wh">${s}</g>`;
  };
  const guard = x => `<path class="l" d="M${x - 57},${Y(74)}A61,61 0 0 1 ${x + 57},${Y(74)}"/>`;
  const axles = xs => xs.map(guard).join('') + xs.map(wheel).join('');

  // cabina: len = lunghezza, roof = altezza del tetto, top = altezza del carico (per lo spoiler), fair = carenature laterali
  function cab(len, roof, top, fair) {
    const wt = Math.min(322, roof - 40), dx = len - 140;
    const back = dx < 64 ? 52 + Math.sqrt(68 * 68 - dx * dx) : 75;
    let d = `M${-len},${r1(Y(back))}L${-len},${Y(roof - 12)}Q${-len},${Y(roof)} ${-len + 12},${Y(roof)}L-78,${Y(roof - 5)}Q-38,${Y(roof - 8)} -26,${Y(wt + 18)}`
          + `L-7,${Y(214)}L-3,${Y(204)}L-3,${Y(122)}L0,${Y(118)}L0,${Y(50)}Q0,${Y(38)} -12,${Y(38)}L-70,${Y(38)}L-76,${Y(75)}A68,68 0 0 0 `;
    d += dx < 64 ? `${-len},${r1(Y(back))}Z` : `-204,${Y(75)}L${-len},${Y(75)}Z`;
    let s = '';
    if (fair) s += rect('b', -len - 20, 114, 22, roof - 122, 4);
    if (top > roof + 4) {
      const a = roof < 360 ? 74 : 62;
      s += `<path class="b" d="M${-len + a},${Y(roof - 2)}Q${-len + a * .62},${Y(top - 3)} ${-len + 6},${Y(top)}L${-len + 1},${Y(top)}L${-len + 1},${Y(roof - 2)}Z"/>`;
    }
    s += `<path class="b" d="${d}"/>`;
    s += poly('t', [[-160, 124], [-160, wt + 9], [-36, wt + 9], [-13, 216], [-9, 124]]);            // porta
    s += poly('g', [[-150, wt], [-45, wt], [-27, 232], [-150, 232]]);                               // finestrino
    s += rect('b', -43, 242, 13, wt - 250, 5) + line('t', -37, wt - 8, -30, wt + 2);                // specchio
    s += line('l', -154, 206, -139, 206);                                                           // maniglia
    s += line('t', -104, 120, -3, 120) + line('t', -64, 64, -16, 64) + line('t', -64, 91, -16, 91); // paraurti e gradini
    s += rect('t', -13, 68, 11, 27, 3);                                                             // faro
    s += poly('b', [[-27, wt + 20], [-13, wt + 16], [-14, wt + 9], [-25, wt + 10]]);                  // parasole
    if (roof - wt > 50) s += line('u', -len, wt + 26, -31, wt + 26);
    if (len > 215) s += line('u', -174, 124, -174, wt + 26);
    return s;
  }

  // carrozzerie: x0 = coda, x1 = testata, h0 = piano di carico, h1 = tetto
  function curtain(x0, x1, h0, h1) {
    let s = rect('b', x0, h0, x1 - x0, h1 - h0);
    s += line('t', x1 - 10, h0, x1 - 10, h1) + line('t', x0 + 10, h0, x0 + 10, h1) + line('t', x0 + 10, h1 - 12, x1 - 10, h1 - 12) + line('t', x0 + 10, h0 + 12, x1 - 10, h0 + 12);
    const n = Math.round((x1 - x0 - 20) / 60);
    for (let i = 1; i < n; i++) { const x = x0 + 10 + (x1 - x0 - 20) * i / n; s += line('u', x, h0 + 12, x, h1 - 12) + rect('t', x - 2.5, h0 + 16, 5, 12); }
    return s;
  }
  function box(x0, x1, h0, h1, iso) {
    let s = rect('b', x0, h0, x1 - x0, h1 - h0);
    s += line('t', x0, h0 + 12, x1, h0 + 12) + line('t', x0, h1 - 9, x1, h1 - 9) + line('t', x0 + 12, h0 + 12, x0 + 12, h1 - 9);
    const n = Math.round((x1 - x0) / 245);
    for (let i = 1; i < n; i++) { const x = x0 + (x1 - x0) * i / n; s += line('u', x, h0 + 12, x, h1 - 9); }
    if (iso) {                                                                                      // gruppo frigo in testata
      s += rect('b', x1, 248, 34, 144, 8);
      for (const h of [272, 296, 320, 344, 368]) s += line('u', x1 + 6, h, x1 + 28, h);
    }
    return s;
  }
  function container(x0, x1, h0, h1) {
    let s = rect('b', x0, h0, x1 - x0, h1 - h0);
    s += line('t', x0, h0 + 12, x1, h0 + 12) + line('t', x0, h1 - 12, x1, h1 - 12) + line('t', x0 + 13, h0 + 12, x0 + 13, h1 - 12) + line('t', x1 - 13, h0 + 12, x1 - 13, h1 - 12);
    const n = Math.round((x1 - x0 - 26) / 27);
    for (let i = 1; i < n; i++) { const x = x0 + 13 + (x1 - x0 - 26) * i / n; s += line('u', x, h0 + 14, x, h1 - 14); }
    for (const x of [x0, x1 - 18]) s += rect('w', x, h0, 18, 12) + rect('w', x, h1 - 12, 18, 12);    // blocchi d'angolo
    return s;
  }
  const BODY = { cur: curtain, box, iso: (a, b, c, d) => box(a, b, c, d, true) };

  // motrice: b0 = coda della carrozzeria, ax = assi posteriori, tail = sponda idraulica
  function rigid({ b0, ax, kind, tail }) {
    const b1 = -212;
    let s = rect('b', b0 + 8, 84, -150 - (b0 + 8), 20) + rect('b', b0, 104, b1 - b0, 14);
    s += rect('b', -372, 40, 128, 58, 10);                                                         // serbatoio
    const ra = ax[0] + 72, rb = -392;                                                               // barre paraincastro laterali
    s += line('l', ra, 52, rb, 52) + line('l', ra, 74, rb, 74);
    for (const x of [ra + 14, (ra + rb) / 2, rb - 14]) s += line('t', x, 46, x, 84);
    s += BODY[kind](b0, b1, 118, 395);
    if (tail) s += line('l', b0 + 74, 84, b0 - 6, 66) + rect('b', b0 - 15, 44, 36, 12, 2) + rect('b', b0 - 15, 60, 13, 198, 3);
    else s += rect('b', b0 + 6, 56, 10, 48) + rect('b', b0, 42, 24, 14, 2);
    s += cab(200, 345, 395, false);
    s += axles([...ax, -140]);
    return s;
  }
  function tractor() {
    let s = rect('b', -592, 80, 372, 18) + rect('b', -438, 40, 128, 54, 10) + rect('b', -296, 44, 60, 50, 5);
    s += poly('b', [[-498, 98], [-422, 98], [-432, 108], [-488, 108]]) + rect('t', -597, 68, 6, 26);
    s += cab(226, 384, 400, true) + guard(-510) + wheel(-510) + wheel(-140);
    return s;
  }
  // semirimorchio agganciato alla motrice: kind = 'cur' centinato, 'iso' furgonato/isotermico, 'con' portacontainer
  function artic(kind) {
    const xf = -290, xr = -1650;
    let s = tractor();
    s += poly('b', [[xf - 20, 122], [xf - 20, 108], [-630, 108], [-662, 86], [xr + 24, 86], [xr + 24, 122]]);   // telaio
    s += rect('b', -692, 30, 14, 58) + line('l', -706, 28, -664, 28) + line('t', -680, 62, -640, 88);         // gambe d'appoggio
    s += line('l', -1026, 52, -720, 52) + line('l', -1026, 74, -720, 74);
    for (const x of [-1010, -873, -736]) s += line('t', x, 46, x, 86);
    s += rect('b', xr + 8, 56, 10, 66) + rect('b', xr + 2, 42, 24, 14, 2);                                     // paraincastro posteriore
    if (kind === 'con') {
      for (const x of [-1638, -1040, -437]) s += rect('t', x, 116, 14, 8);
      s += container(-1640, -421, 124, 383);
    } else s += BODY[kind](xr, xf, 122, 400);
    s += axles([-1351, -1220, -1089]);
    return s;
  }
  function roadTrain() {
    let s = rigid({ b0: -994, ax: [-680, -815], kind: 'box', tail: false });
    s += poly('b', [[-996, 60], [-996, 72], [-1150, 98], [-1150, 86]]) + `<circle class="w" cx="-998" cy="${Y(66)}" r="6"/>`;   // timone
    s += rect('b', -1843, 86, 772, 20) + rect('b', -1847, 104, 778, 14);
    s += rect('b', -1130, 30, 10, 56) + line('l', -1140, 28, -1110, 28);
    s += line('l', -1322, 52, -1160, 52) + line('l', -1322, 74, -1160, 74);
    for (const x of [-1308, -1174]) s += line('t', x, 46, x, 86);
    s += rect('b', -1841, 56, 10, 48) + rect('b', -1847, 42, 24, 14, 2);
    s += box(-1847, -1069, 118, 395);
    s += axles([-1526, -1390]);
    return s;
  }

  /* I sei mezzi, nello stesso ordine delle linguette. L = lunghezza totale; units = unità di carico per la pianta
     (rows = file da tre pallet, mix = due file finali da due pallet girati, con = container da 40 piedi);
     dims = quote; seq = entra nella scelta automatica quando si muove il cursore dei pallet.
     Le lunghezze totali stanno nei limiti di legge: 12 m la motrice, 16,50 m l'autoarticolato, 18,75 m l'autotreno. */
  const fleet = [
    { name: V.rigid_2.name, cap: 18, L: 960, seq: true, cabLen: 200, make: () => rigid({ b0: -944, ax: [-690], kind: 'box', tail: true }),
      units: [{ x0: -944, x1: -212, rows: 6 }], dims: [[-938, -218, V.rigid_2.dims[0]]] },
    { name: V.rigid_3.name, cap: 24, L: 1199, seq: true, cabLen: 200, make: () => rigid({ b0: -1184, ax: [-760, -895], kind: 'cur', tail: true }),
      units: [{ x0: -1184, x1: -212, rows: 8 }], dims: [[-1178, -218, V.rigid_3.dims[0]]] },
    { name: V.artic_curtain.name, cap: 33, L: 1650, seq: true, cabLen: 226, make: () => artic('cur'),
      units: [{ x0: -1650, x1: -290, rows: 11 }], dims: [[-1644, -296, V.artic_curtain.dims[0]]] },
    { name: V.artic_box.name, cap: 33, L: 1650, cabLen: 226, make: () => artic('iso'),
      units: [{ x0: -1650, x1: -290, rows: 11 }], dims: [[-1644, -296, V.artic_box.dims[0]]] },
    { name: V.road_train.name, cap: 38, L: 1847, seq: true, cabLen: 200, make: roadTrain,
      units: [{ x0: -994, x1: -212, rows: 5, mix: true }, { x0: -1847, x1: -1069, rows: 5, mix: true }], dims: [[-988, -218, V.road_train.dims[0]], [-1841, -1075, V.road_train.dims[1]]] },
    { name: V.container.name, cap: 25, L: 1650, cabLen: 226, make: () => artic('con'),
      units: [{ x0: -1640, x1: -421, con: true }], dims: [[-1640, -421, V.container.dims[0]]], top: 383 }
  ];

  // posti pallet di un'unità di carico, ordinati dalla testata verso la coda
  function slots(u) {
    const out = [], xi = u.x1 - (u.con ? 8 : 6);
    if (u.con) {
      const ya = P0 + 27.5;
      for (let i = 0; i < 10; i++) out.push([xi - (i + 1) * 120, ya, 120, 80]);
      for (let i = 0; i < 15; i++) out.push([xi - (i + 1) * 80, ya + 80, 80, 120]);
      out.sort((a, b) => (b[0] + b[2]) - (a[0] + a[2]) || a[1] - b[1]);
    } else {
      const y0 = P0 + 7.5;
      for (let r = 0; r < u.rows; r++) for (let j = 0; j < 3; j++) out.push([xi - (r + 1) * 120, y0 + j * 80, 120, 80]);
      if (u.mix) for (let r = 0; r < 2; r++) for (let j = 0; j < 2; j++) out.push([xi - u.rows * 120 - (r + 1) * 80, y0 + j * 120, 80, 120]);
    }
    return out;
  }
  function plan(v) {
    let s = `<rect class="t" x="${-v.cabLen}" y="${P0 + 5}" width="${v.cabLen}" height="245" rx="16"/><path class="u" d="M-24,${P0 + 14}L-24,${P0 + 241}"/>`;
    let i = 0;
    v.units.forEach(u => {
      s += `<rect class="b" x="${u.x0}" y="${P0}" width="${u.x1 - u.x0}" height="255"/>`;
      slots(u).forEach(p => { s += `<rect class="p" data-i="${i++}" x="${p[0] + 4}" y="${p[1] + 4}" width="${p[2] - 8}" height="${p[3] - 8}"/>`; });
    });
    return s;
  }
  function dims(v) {
    const top = Y(v.top || 400);
    return v.dims.map(([a, b, t]) =>
      `<path class="dm" d="M${a},${top - 8}L${a},40M${b},${top - 8}L${b},40M${a},50L${b},50M${a - 6},56L${a + 6},44M${b - 6},56L${b + 6},44"/>`
      + `<text class="dt" x="${(a + b) / 2}" y="36" text-anchor="middle">${t}</text>`).join('');
  }

  const sec = $('#mezzi'), bar = $('#load');
  const range = $('#pl'), out = $('#plOut'), capEl = $('#plCap'), go = $('#plGo'), marks = $('#plMarks');
  const items = $$('.vx__it', sec).map((el, i) => ({ el, v: fleet[i], h: $('.vx__h', el), bi: $('.vx__bi', el), fig: $('.bp__fig', el), draw: $('.bp__draw', el), svg: $('.bp__draw svg', el), mini: $('.vx__mini', el) }));
  const seq = fleet.map((v, i) => ({ v, i })).filter(o => o.v.seq);
  let cur = -1, n = +range.value;

  // inquadratura: su schermi larghi tutti i mezzi hanno la stessa scala; su quelli stretti si inquadra il singolo mezzo
  function frame(it) {
    const v = it.v, r = it.fig.getBoundingClientRect();
    if (!r.width || !r.height) return;
    const vh = Math.max(VH, (v.L + 60) * r.height / r.width), vw = vh * r.width / r.height;
    const y = VH / 2 - vh / 2;
    it.svg.setAttribute('viewBox', `${r1(-v.L / 2 - vw / 2)} ${r1(y)} ${r1(vw)} ${r1(vh)}`);
    it.svg.style.setProperty('--k', (r.width / vw).toFixed(4));
    it.fig.style.setProperty('--gy', ((G - y) / vh * 100).toFixed(3) + '%');
  }
  // i sei disegni si tracciano una volta sola; nelle fasce chiuse c'è il solo profilo, in piccolo
  items.forEach(it => {
    const v = it.v, body = v.make();
    it.svg.innerHTML = body + dims(v) + plan(v);
    it.mini.setAttribute('viewBox', `${-v.L - 16} 70 ${v.L + 22} 416`);
    it.mini.style.aspectRatio = `${v.L + 22} / 416`;
    it.mini.innerHTML = body;
    new ResizeObserver(() => frame(it)).observe(it.fig);
  });

  function paint() {
    const it = items[cur];
    $$('.p', it.svg).forEach(p => p.classList.toggle('on', +p.dataset.i < n));
    out.textContent = n;
    capEl.textContent = T.cap.replace(':n', it.v.cap);
    range.value = n;
    range.style.setProperty('--f', `calc(17px + (100% - 34px) * ${(n - 1) / 37})`);
    $$('span', marks).forEach(m => m.classList.toggle('on', +m.dataset.c === it.v.cap));
    go.href = `{{ site_url('home') }}?pallet=${n}&mezzo=${encodeURIComponent(it.v.name)}#contatti`;
  }
  function show(i, animate) {
    if (i !== cur) {
      cur = i;
      n = Math.min(n, fleet[i].cap);
      items.forEach((it, j) => { it.el.classList.toggle('on', j === i); it.h.setAttribute('aria-expanded', j === i); });
      if (animate && !reduce) {
        const d = items[i].draw;
        d.classList.remove('wipe'); void d.offsetWidth; d.classList.add('wipe');
      }
    }
    paint();
  }

  items.forEach((it, i) => {
    it.h.addEventListener('click', () => show(i, true));
    it.h.addEventListener('keydown', e => {
      const d = e.key === 'ArrowDown' ? 1 : e.key === 'ArrowUp' ? -1 : 0;
      if (!d) return;
      e.preventDefault();
      const j = (i + d + items.length) % items.length;
      items[j].h.focus(); show(j, true);
    });
  });
  // il cursore sceglie il mezzo più piccolo che basta; furgonato e portacontainer restano finché il carico ci sta
  range.addEventListener('input', () => {
    n = +range.value;
    const keep = !fleet[cur].seq && n <= fleet[cur].cap;
    show(keep ? cur : (seq.find(o => o.v.cap >= n) || seq[seq.length - 1]).i, true);
  });
  seq.forEach(o => {
    const m = document.createElement('span');
    m.textContent = o.v.cap; m.dataset.c = o.v.cap;
    m.style.setProperty('--at', (o.v.cap - 1) / 37);
    marks.appendChild(m);
  });

  // la barra del carico sale quando la sezione dei mezzi occupa lo schermo e riscende quando la si lascia
  const barOn = () => {
    const b = sec.getBoundingClientRect();
    const on = b.top < innerHeight * .6 && b.bottom > innerHeight * .55 && !document.body.classList.contains('menu-open');
    bar.classList.toggle('on', on);
    bar.inert = !on;
  };
  addEventListener('scroll', barOn, { passive: true });
  addEventListener('resize', barOn);
  $('#menuBtn').addEventListener('click', barOn); // dopo il listener del menu (partials/chrome-script), che cambia la classe menu-open
  setTimeout(barOn, 700);

  const q = new URLSearchParams(location.search);

  // mezzo iniziale dall'indirizzo (?m=1…6): serve per i rimandi diretti a un mezzo
  const m0 = parseInt(q.get('m'), 10);
  if (m0 >= 1 && m0 <= fleet.length) { n = fleet[m0 - 1].cap; show(m0 - 1, false); } else show(0, false);

  // entrata dei blocchi e delle linee con freccia, una volta sola
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return;
    e.target.classList.add('in'); io.unobserve(e.target);
  }), { threshold: .12, rootMargin: '0px 0px -8% 0px' });
  $$('.rv, .rule').forEach(el => io.observe(el));

  $('#yr').textContent = new Date().getFullYear();
})();
</script>
@endsection
