@extends('site.layout')

@section('head')
<title>{{ __('servizi.meta.title') }}</title>
<meta name="description" content="{{ __('servizi.meta.description') }}">
<meta property="og:title" content="{{ __('servizi.meta.og_title') }}">
<meta property="og:description" content="{{ __('servizi.meta.og_description') }}">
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

/* ════════ pagina Servizi ════════ */

/* 1 · apertura: come quella della pagina Azienda; sotto la foto, al posto dei numeri della home, le tre ancore */
.phero{position:relative;padding-top:var(--hdr);background:#fff}
.phero__copy{position:relative;z-index:2;align-items:end;padding-top:clamp(28px,5.5vw,84px)}
.phero__copy h1{grid-column:1/8}
.phero__side{grid-column:8/13;padding-bottom:8px}
.phero__side p{font-size:clamp(17px,1.3vw,19px);line-height:1.5;color:var(--ink);max-width:44ch}
.phero__photo{position:relative;z-index:1;margin-top:calc(-1 * clamp(8px,2vw,30px));height:clamp(300px,46vw,720px);overflow:hidden}
.phero__photo img{width:100%;height:100%;object-fit:cover;object-position:50% 64%;
  -webkit-mask-image:linear-gradient(to bottom,transparent 0,rgba(0,0,0,.16) 12%,rgba(0,0,0,.72) 28%,#000 40%);mask-image:linear-gradient(to bottom,transparent 0,rgba(0,0,0,.16) 12%,rgba(0,0,0,.72) 28%,#000 40%)}
.jump{position:relative;z-index:3;margin-top:calc(-1 * clamp(34px,4.6vw,66px));background:#fff;display:grid;grid-template-columns:repeat(3,1fr)}
.jump a{display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:clamp(72px,7.6vw,116px);padding:14px clamp(16px,2.2vw,34px);border-left:1px solid var(--line);
  font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(15px,1.55vw,24px);line-height:1.15;color:var(--navy)}
.jump a:first-child{border-left:0}
.jump .ar{width:15px;height:14px;transform:rotate(90deg);transition:transform .45s var(--ease),color .3s}
.jump a:hover .ar{color:var(--red);transform:translateY(5px) rotate(90deg)}

/* 2 · voci di servizio, fila di schede: foto a colori sopra, nome e testo su bianco sotto. Se ne vedono due e
   mezza: la fila supera il bordo destro del container e arriva al bordo della finestra (--out è la distanza
   tra i due). Si scorre con le due frecce, trascinando o col dito. Scelta dal cliente al posto della
   fisarmonica di foto (30/11/2026); vale anche per «Supporto operativo». */
.area h2{margin-bottom:clamp(26px,3.6vw,54px)}
.area__head{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;margin-bottom:clamp(26px,3.6vw,54px)}
.area .area__head h2{margin-bottom:0}
.row{container-type:inline-size;--gap:24px;--out:max(var(--pad),(100vw - var(--max)) / 2)}
.row__nav{display:flex;gap:8px}
.row__nav button{display:grid;place-items:center;width:54px;height:54px;box-shadow:inset 0 0 0 1px var(--navy);color:var(--navy);transition:background .3s,color .3s,opacity .3s}
.row__nav button:first-child .ar{transform:scaleX(-1)}
.row__nav button:hover{background:var(--navy);color:#fff}
.row__nav button:disabled{opacity:.25;pointer-events:none}
.row--fit .row__nav{display:none}
.row__track{display:flex;gap:var(--gap);margin-right:calc(-1 * var(--out));padding-right:var(--out);overflow-x:auto;scroll-snap-type:x proximity;scrollbar-width:none;overscroll-behavior-x:contain;cursor:grab}
.row__track::-webkit-scrollbar{display:none}
.row--fit .row__track{cursor:auto}
.row__track.free{scroll-snap-type:none}
.row__track.drag{cursor:grabbing;user-select:none}
.card{flex:none;width:calc((100cqw + var(--out) - var(--gap) * 2) / 2.5);scroll-snap-align:start}
.card .ph{aspect-ratio:4/3}
.card img{-webkit-user-drag:none;user-select:none}
.card h3{margin-top:clamp(16px,1.7vw,26px);font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;line-height:1.1;font-size:clamp(20px,2vw,30px)}
.card p{margin-top:clamp(8px,.9vw,12px);max-width:40ch;text-wrap:pretty}

/* 3 · trasporti internazionali: foto da bordo a bordo con il titolo grande (come la sede nella pagina Azienda)
   e, a cavallo del bordo inferiore, la fascia blu con le quattro modalità. La foto si rimpicciolisce piano
   con lo scroll (--p viene dallo script). */
.intl{--lap:clamp(44px,8.4vw,124px);position:relative;z-index:1;padding-bottom:clamp(56px,7vw,104px)}
.intl__ph{position:relative;height:clamp(430px,52vw,790px);overflow:hidden;background:var(--navy)}
.intl__ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 76%;transform:scale(calc(1.1 - var(--p,0) * .1));will-change:transform}
.intl__ph::after{content:"";position:absolute;inset:0;background:linear-gradient(to top right,rgba(25,26,70,.92) 0,rgba(25,26,70,.5) 34%,rgba(25,26,70,0) 64%)}
.intl__t{position:absolute;inset:auto 0 0 0;z-index:1;padding-bottom:calc(var(--lap) + clamp(22px,3vw,48px))}
.intl__t h2{color:#fff;font-size:clamp(25px,6vw,96px);line-height:1;text-wrap:initial}
.modes{position:relative;z-index:2;margin-top:calc(-1 * var(--lap));display:grid;grid-template-columns:repeat(4,minmax(0,1fr));background:var(--navy);color:rgba(255,255,255,.86)}
.modes li{display:flex;flex-direction:column;min-height:clamp(220px,21vw,310px);padding:clamp(22px,2.6vw,38px);border-left:1px solid rgba(255,255,255,.2)}
.modes li:first-child{border-left:0}
.modes h3{font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(18px,1.75vw,26px);line-height:1.12;color:#fff}
.modes p{margin-top:clamp(10px,1.2vw,16px);max-width:28ch}
.modes .ar{width:26px;height:25px;margin-top:auto;color:var(--navy-l);transition:color .5s,transform .8s var(--ease)}
.modes li:last-child .ar{color:var(--red)}
.modes li:hover .ar{color:var(--red);transform:translateX(7px)}
.intl__more{display:flex;justify-content:flex-end;margin-top:clamp(14px,1.8vw,24px)}

/* 5 · merce alimentare e ADR: solo i rimandi alla home */
.inl{color:var(--navy);font-weight:500;background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:2px;transition:color .2s}
.inl:hover{color:var(--red)}
.why__l p{max-width:46ch}
.links li{padding:0}
.links a{flex:1;display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:62px;font-size:clamp(17px,1.4vw,20px);color:var(--navy);font-weight:500}
.links a .ar{transform:none;transition:transform .35s var(--ease),color .25s}
.links a:hover .ar{color:var(--red);transform:translateX(5px)}

/* 6 · chiusura: stesso fondo dei contatti della home, due riquadri al posto del modulo */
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
  .modes{grid-template-columns:1fr 1fr}
  .modes li{min-height:clamp(170px,26vw,240px)}
  .modes li:nth-child(odd){border-left:0}
  .modes li:nth-child(n+3){border-top:1px solid rgba(255,255,255,.2)}
  .why__l,.why__r,.contact__l,.cta{grid-column:1/-1}
  .cta{grid-template-columns:1fr 1fr}
  .contact__l{padding-bottom:0}
  .contact{padding-bottom:260px}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
  .card{width:calc((100cqw + var(--out) - var(--gap)) / 1.5)}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .hdr__act .btn{display:none}
  .jump{grid-template-columns:1fr;margin-top:-28px}
  .jump a{min-height:58px;border-left:0;border-top:1px solid var(--line);padding-inline:18px}
  .jump a:first-child{border-top:0}
  .row{--gap:14px}
  .row__nav{display:none}
  .card{width:78cqw}
  .modes{grid-template-columns:1fr}
  .modes li{min-height:0;border-left:0}
  .modes li:nth-child(n+2){border-top:1px solid rgba(255,255,255,.2)}
  .modes .ar{width:20px;height:19px;margin-top:22px}
  .intl__more{justify-content:flex-start}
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

<!-- 1 · APERTURA — titolo e sottotitolo [M]; il sottotitolo riprende un concetto del vecchio sito («il minor numero di movimentazioni») -->
<section class="phero">
  <div class="wrap g12 phero__copy">
    <h1 class="disp" data-in style="--i:0">{!! __('servizi.hero.title') !!}</h1>
    <div class="phero__side">
      <p data-in style="--i:1">{{ __('servizi.hero.lead') }}</p>
    </div>
  </div>
  <div class="phero__photo">
    <img src="{{ asset('img/bilico-ribalte.webp') }}" srcset="{{ asset('img/bilico-ribalte-900.webp') }} 900w, {{ asset('img/bilico-ribalte.webp') }} 1800w" sizes="100vw" alt="{{ __('site.photos.bilico_ribalte') }}" width="1800" height="1350" style="object-position:50% 60%" fetchpriority="high">
  </div>
  <div class="wrap">
    <nav class="jump" aria-label="{{ __('servizi.hero.jump_label') }}" data-in style="--i:2">
      <a href="#nazionale">{{ __('servizi.hero.jump_national') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      <a href="#internazionali">{{ __('servizi.hero.jump_international') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      <a href="#supporto">{{ __('servizi.hero.jump_support') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
    </nav>
  </div>
</section>

<!-- 2 · DISTRIBUZIONE NAZIONALE — titolo dell'area [B]; nomi e testi delle voci [V]; titolo e testo del
     servizio espresso dettati dall'azienda il 30/11/2026 («Consegna entro 48 ore sul territorio nazionale»).
     Da confermare:
     manca il testo di «GDO e servizi dedicati» (la brochure dà solo il titolo). -->
<section class="sec area" id="nazionale">
  <div class="wrap">
    <div class="row">
      <div class="area__head rv">
        <h2 class="disp">{{ __('servizi.national.title') }}</h2>
        <div class="row__nav"><button type="button" aria-label="{{ __('servizi.row.prev') }}" disabled><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button><button type="button" aria-label="{{ __('servizi.row.next') }}"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button></div>
      </div>
      <ul class="row__track rv" style="--d:.08s">
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/ribalta.webp') }}" alt="{{ __('servizi.national.standard.alt') }}" width="1200" height="995" style="--pos:46% 50%" draggable="false"></div><h3>{{ __('servizi.national.standard.title') }}</h3><p>{{ __('servizi.national.standard.text') }}</p></li>
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/transit.webp') }}" alt="{{ __('servizi.national.express.alt') }}" width="1600" height="902" style="--pos:44% 50%" draggable="false"></div><h3>{{ __('servizi.national.express.title') }}</h3><p>{{ __('servizi.national.express.text') }}</p></li>
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/nel-rimorchio.webp') }}" alt="{{ __('servizi.national.groupage.alt') }}" width="1500" height="999" draggable="false"></div><h3>{{ __('servizi.national.groupage.title') }}</h3><p>{{ __('servizi.national.groupage.text') }}</p></li>
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/scaffali.webp') }}" alt="{{ __('servizi.national.pallets.alt') }}" width="1500" height="831" draggable="false"></div><h3>{{ __('servizi.national.pallets.title') }}</h3><p>{{ __('servizi.national.pallets.text') }}</p></li>
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/motrici.webp') }}" alt="{{ __('servizi.national.retail.alt') }}" width="1700" height="956" style="--pos:30% 50%" draggable="false"></div><h3>{{ __('servizi.national.retail.title') }}</h3></li>
      </ul>
    </div>
  </div>
</section>

<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--navy" style="--x:6%;--k:.5"><use href="#ar"/></svg><svg class="ar ar--red" style="--x:19%;--k:1"><use href="#ar"/></svg></div>

<!-- 3 · TRASPORTI INTERNAZIONALI — titolo dell'area e «Europa su strada» [B]; «Bancali espresso in Europa» e
     «Marittimo» [V]; «Aereo» [V, riscritto da me]. Da confermare con l'azienda: marittimo e aereo non compaiono
     nella brochure. Le città stanno solo sulla mappa della home. -->
<section class="intl" id="internazionali">
  <figure class="intl__ph" data-p>
    <img loading="lazy" src="{{ asset('img/rotatoria.webp') }}" alt="{{ __('servizi.international.photo_alt') }}" width="1400" height="1796">
    <figcaption class="wrap intl__t"><h2 class="disp">{!! __('servizi.international.title') !!}</h2></figcaption>
  </figure>
  <div class="wrap">
    <ul class="modes">
      <li class="rv"><h3>{!! __('servizi.international.road.title') !!}</h3><p>{{ __('servizi.international.road.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
      <li class="rv" style="--d:.08s"><h3>{!! __('servizi.international.pallets.title') !!}</h3><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
      <li class="rv" style="--d:.16s"><h3>{{ __('servizi.international.sea.title') }}</h3><p>{{ __('servizi.international.sea.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
      <li class="rv" style="--d:.24s"><h3>{{ __('servizi.international.air.title') }}</h3><p>{{ __('servizi.international.air.text') }}</p><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></li>
    </ul>
    <p class="intl__more"><a class="tlink" href="{{ site_url('home') }}#europa"><span>{{ __('servizi.international.map_link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a></p>
  </div>
</section>

<!-- 4 · SUPPORTO OPERATIVO — titolo dell'area, nomi delle voci e testo del customer service [B];
     «Picking e movimentazione…» [B + V]; la riga sul deposito è solo un rimando alla home [M]. -->
<section class="sec sec--surface area" id="supporto">
  <div class="wrap">
    <div class="row">
      <div class="area__head rv">
        <h2 class="disp">{{ __('servizi.support.title') }}</h2>
        <div class="row__nav"><button type="button" aria-label="{{ __('servizi.row.prev') }}" disabled><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button><button type="button" aria-label="{{ __('servizi.row.next') }}"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button></div>
      </div>
      <ul class="row__track rv" style="--d:.08s">
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/corsia.webp') }}" alt="{{ __('servizi.support.storage.alt') }}" width="1500" height="998" draggable="false"></div><h3>{{ __('servizi.support.storage.title') }}</h3><p>{!! __('servizi.support.storage.text', ['link' => '<a class="inl" href="'.site_url('home').'#struttura">'.e(__('servizi.support.storage.link')).'</a>']) !!}</p></li>
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/carico.webp') }}" alt="{{ __('servizi.support.picking.alt') }}" width="1500" height="999" style="--pos:56% 50%" draggable="false"></div><h3>{{ __('servizi.support.picking.title') }}</h3><p>{{ __('servizi.support.picking.text') }}</p></li>
        <li class="card"><div class="ph"><img loading="lazy" src="{{ asset('img/operativo-pc.webp') }}" alt="{{ __('servizi.support.customer.alt') }}" width="1400" height="934" style="--pos:42% 50%" draggable="false"></div><h3>{{ __('servizi.support.customer.title') }}</h3><p>{{ __('servizi.support.customer.text') }}</p></li>
      </ul>
    </div>
  </div>
</section>

<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--navy" style="--x:9%"><use href="#ar"/></svg></div>

<!-- 5 · MERCE ALIMENTARE E ADR — solo rimandi: abilitazioni e area alimentare sono già sulla home. Titolo e riga [M]. -->
<section class="sec why" id="merci">
  <div class="wrap g12 why__grid">
    <div class="why__l rv">
      <h2 class="disp">{!! __('servizi.goods.title') !!}</h2>
      <p>{{ __('servizi.goods.text') }}</p>
    </div>
    <ul class="alist links why__r rv" style="--d:.1s">
      <li><a href="{{ site_url('parco-mezzi') }}#partenza">{{ __('servizi.goods.fleet') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a></li>
      <li><a href="{{ site_url('home') }}#struttura">{{ __('servizi.goods.facilities') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a></li>
    </ul>
  </div>
</section>

<!-- 6 · CHIUSURA — stesso blocco della pagina Azienda; il testo del tracking è quello della home -->
<section class="sec contact" id="contatti">
  <svg class="contact__red" viewBox="0 0 147.8 145.2" aria-hidden="true"><polygon points="100,0 147.8,145.2 0,90.9 86.8,82.3"/></svg>
  <div class="wrap g12">
    <div class="contact__l rv">
      <h2 class="disp">{{ __('servizi.contact.title') }}</h2>
      <p class="lead">{{ __('servizi.contact.lead') }}</p>
    </div>
    <div class="cta">
      <a class="tool rv" href="{{ site_url('home') }}#contatti">
        <h3>{{ __('servizi.contact.quote.title') }}</h3>
        <p>{{ __('servizi.contact.quote.text') }}</p>
        <span class="tlink"><span>{{ __('servizi.contact.quote.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
      <a class="tool tool--dark rv" style="--d:.08s" href="https://coral.acoinformatica.it/Papagni/" target="_blank" rel="noopener">
        <h3>{{ __('servizi.contact.tracking.title') }}</h3>
        <p>{{ __('servizi.contact.tracking.text') }}</p>
        <span class="tlink"><span>{{ __('servizi.contact.tracking.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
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

  // frecce dei divisori e foto dei trasporti internazionali: seguono lo scroll con inerzia (--k nel markup dà il passo)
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

  // voci di servizio (fila di schede): frecce, trascinamento col mouse, scorrimento lento con accelerazione e frenata
  $$('.row').forEach(row => {
    const tr = $('.row__track', row), [prev, next] = $$('.row__nav button', row);
    const max = () => tr.scrollWidth - tr.clientWidth;
    const sync = () => {
      row.classList.toggle('row--fit', max() < 4);
      prev.disabled = tr.scrollLeft < 4; next.disabled = tr.scrollLeft > max() - 4;
    };
    let anim = 0;
    const glide = dir => {
      const c = $('.card', tr), step = c.getBoundingClientRect().width + parseFloat(getComputedStyle(tr).columnGap);
      const from = tr.scrollLeft, to = Math.max(0, Math.min(max(), Math.round((from + dir * step) / step) * step));
      if (reduce) { tr.scrollLeft = to; return; }
      cancelAnimationFrame(anim); tr.classList.add('free');
      const t0 = performance.now(), T = 950;
      const frame = now => {
        const t = clamp01((now - t0) / T), e = t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        tr.scrollLeft = from + (to - from) * e;
        if (t < 1) anim = requestAnimationFrame(frame); else tr.classList.remove('free');
      };
      anim = requestAnimationFrame(frame);
    };
    prev.addEventListener('click', () => glide(-1));
    next.addEventListener('click', () => glide(1));
    tr.addEventListener('scroll', sync, { passive: true });
    new ResizeObserver(sync).observe(tr);
    let down = null, moved = false;
    tr.addEventListener('pointerdown', e => {
      if (e.pointerType !== 'mouse' || e.button || max() < 4) return;
      cancelAnimationFrame(anim); down = { x: e.clientX, s: tr.scrollLeft }; moved = false;
    });
    addEventListener('pointermove', e => {
      if (!down) return;
      const dx = e.clientX - down.x;
      if (!moved && Math.abs(dx) > 4) { moved = true; tr.classList.add('free', 'drag'); }
      if (moved) tr.scrollLeft = down.s - dx;
    });
    addEventListener('pointerup', () => { if (down) { down = null; tr.classList.remove('free', 'drag'); } });
    tr.addEventListener('click', e => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    sync();
  });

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
