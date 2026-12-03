@extends('site.layout')

@section('head')
<title>{{ __('home.meta.title') }}</title>
<meta name="description" content="{{ __('home.meta.description') }}">
<meta property="og:title" content="{{ __('home.meta.og_title') }}">
<meta property="og:description" content="{{ __('home.meta.og_description') }}">
@endsection

@section('styles')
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

/* ── base ── */
.wrap{width:100%;max-width:calc(var(--max) + var(--pad) * 2);margin-inline:auto;padding-inline:var(--pad)}
.g12{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:24px}
.sec{padding-block:clamp(72px,9.5vw,148px)}
.sec--surface{background:var(--surface)}
.disp{font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;line-height:1.07;color:var(--navy);text-wrap:balance;overflow-wrap:break-word}
h1.disp{font-size:clamp(29px,5.1vw,78px)}
h2.disp{font-size:clamp(24px,3.3vw,50px)}
h3{font-size:clamp(21px,1.9vw,27px);font-weight:600;line-height:1.15;letter-spacing:-.012em;color:var(--navy)}
.statement{font-size:clamp(20px,2vw,29px);line-height:1.32;letter-spacing:-.012em;color:var(--navy);text-wrap:pretty}
.lead{font-size:clamp(17px,1.35vw,20px);line-height:1.5}
.sub{font-size:17px;font-weight:600;color:var(--navy);margin-bottom:12px}
.ar{flex:none;width:17px;height:16px;fill:currentColor}

/* ── bottoni e link: un solo sistema ── */
.btn{display:inline-flex;align-items:center;justify-content:space-between;gap:16px;min-height:54px;padding:0 22px 0 24px;background:var(--navy);color:#fff;font-size:16px;font-weight:500;white-space:nowrap;transition:background .25s,color .25s,box-shadow .25s}
.btn .ar{color:var(--red);transition:transform .35s var(--ease),color .25s}
.btn:hover{background:var(--navy-d)}
.btn:hover .ar{transform:translateX(5px)}
.btn--line{background:transparent;color:var(--navy);box-shadow:inset 0 0 0 1px var(--navy)}
.btn--line .ar{color:var(--navy)}
.btn--line:hover{background:var(--navy);color:#fff}
.btn--line:hover .ar{color:var(--red)}
.btn--sm{min-height:46px;padding:0 16px 0 18px;font-size:15px;gap:12px}
.btn--sm .ar{width:14px;height:13px}
.tlink{display:inline-flex;align-items:center;gap:11px;min-height:44px;font-weight:500;color:var(--navy)}
.tlink span{background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:3px}
.tlink .ar{width:13px;height:12px;transition:transform .35s var(--ease),color .25s}
.tlink:hover .ar{transform:translateX(5px);color:var(--red)}

/* ── lista con la freccia del marchio ── */
.alist li{display:flex;align-items:baseline;gap:14px;padding:13px 0;border-top:1px solid var(--line);color:var(--ink);line-height:1.4}
.alist li:last-child{border-bottom:1px solid var(--line)}
.alist .ar{width:12px;height:11px;color:var(--navy);transform:translateY(1px)}
.alist--2{display:grid;grid-template-columns:1fr 1fr;column-gap:32px}
.alist--2 li:last-child{border-bottom:0}

/* ── foto ── */
.ph{position:relative;overflow:hidden;background:var(--surface)}
.ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:var(--pos,50% 50%);transition:transform 1.4s var(--ease)}
.ph:hover img{transform:scale(1.035)}

/* ── la linea con freccia della brochure ── */
.rule{position:relative;height:var(--ah);pointer-events:none}
.rule i{position:absolute;left:0;right:0;top:50%;height:1px;background:var(--navy);transform-origin:0 50%}
.rule .ar{position:absolute;top:0;left:var(--x);width:calc(var(--ah) * 1.047);height:var(--ah);transform:translateX(calc(var(--p,0) * var(--k,1) * var(--run,22vw)));will-change:transform}
.ar--navy{color:var(--navy)}
.ar--red{color:var(--red)}
.rule--edge{margin-block:calc(var(--ah) / -2);z-index:2}

/* ── header ── */
.hdr{position:fixed;inset:0 0 auto 0;z-index:60;height:var(--hdr);background:rgba(255,255,255,.94);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:box-shadow .3s}
.hdr.is-stuck{box-shadow:0 1px 0 var(--line)}
.hdr__in{height:100%;display:flex;align-items:center;gap:clamp(18px,2.6vw,44px)}
.hdr__logo img{height:50px;width:auto}
.hdr__nav{display:flex;gap:clamp(14px,1.9vw,30px);margin-left:auto}
.hdr__nav a{font-size:13px;font-stretch:125%;font-weight:550;text-transform:uppercase;letter-spacing:.04em;color:var(--navy);padding:10px 0;white-space:nowrap;background:linear-gradient(var(--red),var(--red)) 0 calc(100% - 4px)/0 1.5px no-repeat;transition:background-size .35s var(--ease)}
.hdr__nav a:hover{background-size:100% 1.5px}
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

/* ── 1 · hero ── */
.hero{position:relative;padding-top:var(--hdr);background:#fff}
.hero__copy{position:relative;z-index:2;align-items:end;padding-top:clamp(28px,5.5vw,84px)}
.hero__copy h1{grid-column:1/8}
.hero__side{grid-column:8/13;padding-bottom:8px}
.hero__side p{font-size:clamp(17px,1.3vw,19px);line-height:1.5;color:var(--ink);max-width:46ch}
.hero__cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:clamp(20px,2vw,28px)}
.hero__photo{--px:.5;position:relative;z-index:1;margin-top:calc(-1 * clamp(36px,9vw,150px));height:clamp(380px,56.25vw,880px);container-type:size;overflow:hidden}
/* la sfumatura in alto sta sul contenitore di foto e video, non sui singoli livelli: così i livelli restano pieni
   e la foto sotto non traspare dal video (né un video dall'altro durante la dissolvenza) */
.hero__media{position:absolute;inset:0;
  -webkit-mask-image:linear-gradient(to bottom,transparent 0,rgba(0,0,0,.16) 12%,rgba(0,0,0,.72) 28%,#000 40%);mask-image:linear-gradient(to bottom,transparent 0,rgba(0,0,0,.16) 12%,rgba(0,0,0,.72) 28%,#000 40%)}
.hero__media :is(img,video){width:100%;height:100%;object-fit:cover;object-position:calc(var(--px) * 100%) 50%}
/* video in successione sopra la foto (che resta come prima immagine e come ripiego): entrano in dissolvenza */
.hero__video video{position:absolute;inset:0;opacity:0;transition:opacity 1.2s ease}
.hero__video video.on{opacity:1}
/* il video che entra sta sopra; quello che esce resta sotto e si spegne a dissolvenza finita */
.hero__video video.top{z-index:1}
.hero__video video:not(.on){transition:none}
/* la linea del cavalcavia ha senso solo sul video del ponte: sugli altri sparisce */
.hero__rule{transition:opacity .8s ease}
.hero__photo.is-alt .hero__rule{opacity:0}
/* la linea segue il cavalcavia, le frecce precedono i due autoarticolati (come nell'apertura della brochure) */
.hero__rule{position:absolute;left:0;right:0;top:49.4%;height:0;pointer-events:none}
.hero__rule i{position:absolute;left:0;right:0;top:0;height:1px;background:var(--navy);transform-origin:0 50%}
.hero__rule .ar{position:absolute;top:0;width:clamp(34px,4.3cqw,64px);height:auto;aspect-ratio:33.4/31.9;margin:0;
  left:calc(var(--px) * 100cqw + (var(--fx) - var(--px)) * max(100cqw,177.78cqh));translate:calc(-50% + var(--p,0) * var(--k,1) * 9cqw) -50%;will-change:translate}
.stats{position:relative;z-index:3;margin-top:calc(-1 * clamp(40px,6vw,92px));background:#fff;display:grid;grid-template-columns:repeat(4,1fr)}
.stats>div{display:flex;flex-direction:column-reverse;justify-content:flex-end;gap:10px;padding:clamp(20px,2.6vw,38px) clamp(16px,2.2vw,34px) clamp(4px,1vw,12px);border-left:1px solid var(--line)}
.stats>div:first-child{border-left:0}
.stats dd{font-stretch:125%;font-weight:300;font-size:clamp(25px,3vw,46px);line-height:1;color:var(--navy);white-space:nowrap}
.stats dd small{font-stretch:100%;font-weight:400;font-size:.4em;color:var(--text);margin-inline:.15em}
.stats dt{font-size:15px;line-height:1.35}

/* ── 2 · chi siamo ── */
.about__grid{align-items:start;row-gap:44px}
.about__txt{grid-column:1/7}
.about__txt h2{margin-bottom:clamp(22px,3vw,44px)}
.cols2{display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:clamp(22px,2.8vw,40px)}
.about__ph{grid-column:8/13;display:grid;grid-template-columns:1fr 1fr}
.about__ph .ph:first-child{grid-column:1/-1;aspect-ratio:16/10}
.about__ph .ph{aspect-ratio:1}

/* ── 3 · distribuzione ── */
.dist{padding-bottom:0}
.dist>.wrap{padding-bottom:clamp(56px,7vw,104px)}
.dist h2{margin-bottom:clamp(26px,4vw,60px)}
.dist__grid{row-gap:36px}
.dist__txt{grid-column:1/7}
.dist__txt p+p{margin-top:20px;max-width:58ch}
.dist__offer{grid-column:8/13}
.spread{position:relative}
.spread__row{display:flex;height:clamp(170px,27vw,440px)}
.spread__row .ph{flex:var(--f,1)}
.spread .rule{position:absolute;left:0;right:0;top:50%;margin-top:calc(var(--ah) / -2);z-index:2}

/* ── 4 · servizi ── */
.svc h2{margin-bottom:clamp(28px,4vw,60px)}
.svc__row{align-items:start;row-gap:20px;padding-block:clamp(26px,3.2vw,46px);border-top:1px solid var(--line)}
.svc__row:first-of-type{border-top-color:var(--navy)}
.svc__row h3{grid-column:1/4;padding-top:10px}
.svc__row .alist{grid-column:4/10}
.svc__row .alist li:nth-child(-n+2){border-top:0}
.svc__row .alist li:last-child{border-bottom:0}
.svc__row .ph{grid-column:10/13;aspect-ratio:4/3}

/* ── 4b · europa: mappa con le frecce verso le destinazioni ── */
.eu{padding-block:clamp(64px,7vw,112px);overflow-x:clip}
.eu__grid{align-items:start;grid-template-rows:auto 1fr}
.eu h2{grid-column:1/9;grid-row:1;position:relative;z-index:1;margin-bottom:clamp(26px,4vw,56px)}
.eu__txt{grid-column:1/5;grid-row:2;position:relative;z-index:1}
.eu__txt p+p{margin-top:18px}
.eu__txt .sub{margin-top:clamp(24px,3vw,40px)}
.eu__list button{display:flex;align-items:baseline;gap:12px;width:100%;padding:11px 0;border-top:1px solid var(--line);text-align:left;color:var(--ink);transition:color .25s}
.eu__list li:nth-child(-n+2) button{border-top-color:var(--navy)}
.eu__list .ar{width:12px;height:11px;color:var(--navy);transition:transform .35s var(--ease),color .25s}
.eu__list button:is(:hover,:focus-visible,.hot){color:var(--red)}
.eu__list button:is(:hover,:focus-visible,.hot) .ar{color:var(--red);transform:translateX(4px)}
/* la mappa parte dalla quarta colonna e supera il bordo destro del container (e un po' quello della finestra) */
.eu__map{--u:1;grid-column:4/13;grid-row:1/3;position:relative;margin:0 0 -4%;aspect-ratio:1000/767;
  width:min(1240px,calc(100% + max(var(--pad),(100vw - var(--max)) / 2) + 4vw));max-width:none}
.eu__map img,.eu__map svg{position:absolute;inset:0;width:100%;height:100%}
.eu__map img{-webkit-mask-image:linear-gradient(to right,transparent 0,#000 12%,#000 84%,transparent 100%),linear-gradient(to bottom,transparent 0,#000 13%,#000 82%,transparent 100%);-webkit-mask-composite:source-in;
  mask-image:linear-gradient(to right,transparent 0,#000 12%,#000 84%,transparent 100%),linear-gradient(to bottom,transparent 0,#000 13%,#000 82%,transparent 100%);mask-composite:intersect}
.eu__map svg{overflow:visible}
.eu-route{fill:none;stroke:var(--navy);stroke-width:calc(1.3px * var(--u));opacity:.42;transition:stroke .3s,opacity .3s,stroke-width .3s}
.eu-dot{fill:#fff;stroke:var(--navy);stroke-width:1.6;transform-box:fill-box;transform-origin:center;transform:scale(var(--u));transition:fill .3s,stroke .3s,opacity .5s;cursor:pointer}
.eu-lab{font-size:calc(13px * var(--u));font-weight:500;fill:var(--navy);paint-order:stroke;stroke:#fff;stroke-width:calc(4px * var(--u));stroke-linejoin:round;transform:translate(calc(var(--dx) * var(--u) * 1px),calc(var(--dy) * var(--u) * 1px));transition:fill .3s,opacity .5s;cursor:pointer}
.eu-go{fill:var(--navy);transform:scale(var(--u));transition:fill .3s}
.eu-r.hot .eu-route{stroke:var(--red);opacity:1;stroke-width:calc(2px * var(--u))}
.eu-r.hot .eu-dot{fill:var(--red);stroke:var(--red)}
.eu-r.hot :is(.eu-go,.eu-lab){fill:var(--red)}
.eu-home circle{fill:var(--red);transform-box:fill-box;transform-origin:center;transform:scale(var(--u))}
.eu-home .eu-pulse{fill:none;stroke:var(--red);stroke-width:1.5;vector-effect:non-scaling-stroke;animation:eu-pulse 2.8s ease-out infinite}
@keyframes eu-pulse{from{transform:scale(calc(var(--u) * .5));opacity:.8}to{transform:scale(calc(var(--u) * 3.4));opacity:0}}
.eu-home .eu-lab{font-weight:700;cursor:default}
.js .eu-route{stroke-dasharray:1;stroke-dashoffset:1}
.js .eu-dot,.js .eu-lab{opacity:0}
.js .eu__map.in .eu-route{stroke-dashoffset:0;transition:stroke-dashoffset 1.4s var(--ease) calc(var(--i) * .1s + .2s),stroke .3s,opacity .3s,stroke-width .3s}
.js .eu__map.in :is(.eu-dot,.eu-lab){opacity:1;transition:opacity .5s calc(var(--i) * .1s + 1.1s),fill .3s,stroke .3s}
.js .eu__map.in .eu-home :is(.eu-dot,.eu-lab){transition:opacity .5s}

/* ── 5 · magazzini e infrastrutture (fascia blu) ── */
.band{background:var(--navy);color:rgba(255,255,255,.8)}
.band .disp{color:#fff}
.head{align-items:start;row-gap:18px;margin-bottom:clamp(30px,4.4vw,64px)}
.head h2{grid-column:1/9}
.head .lead{grid-column:9/13}
.infra{row-gap:28px}
.infra .ph{grid-column:1/9;aspect-ratio:16/9;background:var(--navy-l)}
.facts{grid-column:9/13;display:flex;flex-direction:column}
.facts>div{flex:1;display:flex;flex-direction:column-reverse;justify-content:center;gap:8px;padding-block:14px;border-top:1px solid rgba(255,255,255,.22)}
.facts>div:last-child{border-bottom:1px solid rgba(255,255,255,.22)}
.facts dd{font-stretch:125%;font-weight:300;font-size:clamp(26px,2.7vw,42px);line-height:1;color:#fff;white-space:nowrap}
.facts dd small{font-stretch:100%;font-weight:400;font-size:.42em;margin-inline:.15em;color:rgba(255,255,255,.8)}
.facts dt{font-size:15px;line-height:1.35}
.band__note{margin-top:clamp(26px,3.4vw,48px);max-width:64ch}

/* ── 6 · parco mezzi ── */
.strip{display:flex;height:clamp(210px,36vw,560px)}
.strip .ph{flex:var(--f,1)}
.fleet{padding-top:clamp(56px,7.5vw,112px)}
.fleet__grid{align-items:start;row-gap:36px}
.fleet__l{grid-column:1/7}
.fleet__l h2{margin-bottom:clamp(22px,3vw,44px)}
.fleet__r{grid-column:8/13}
.fleet__r p{margin-top:22px}

/* ── 7 · tecnologia e controllo ── */
.tech__grid{align-items:center;row-gap:36px}
.tech__txt{grid-column:1/7}
.tech__txt h2{margin-bottom:clamp(20px,2.6vw,36px)}
.tech__txt .lead{max-width:44ch;margin-bottom:clamp(20px,2.4vw,32px)}
.tech__grid .ph{grid-column:8/13;aspect-ratio:4/3}
.tools{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:clamp(40px,5vw,72px)}
.tool{display:flex;flex-direction:column;gap:10px;min-height:230px;padding:clamp(24px,2.8vw,40px);background:#fff}
.tool p{max-width:42ch}
.tool .tlink{margin-top:auto;padding-top:20px}
.tool:hover .ar{transform:translateX(5px);color:var(--red)}
.tool--navy{background:var(--navy);color:rgba(255,255,255,.8)}
.tool--navy h3,.tool--navy .tlink{color:#fff}

/* ── 8 · perché sceglierci ── */
.why__grid{align-items:start;row-gap:36px}
.why__l{grid-column:1/7}
.why__l h2{margin-bottom:clamp(22px,3vw,44px)}
.why__l p+p{margin-top:20px;max-width:52ch}
.why__l .btn{margin-top:clamp(26px,3vw,40px)}
.why__r{grid-column:8/13}
.why .alist li{padding-block:17px;font-size:clamp(17px,1.4vw,20px)}

/* ── 9 · contatti: il pattern di frecce dell'ultima pagina della brochure ── */
.contact{position:relative;background:var(--navy);color:rgba(255,255,255,.82);overflow:hidden}
.contact::before{content:"";position:absolute;inset:0;background:var(--navy-l);
  -webkit-mask:url(/img/pattern.svg) left bottom/3840px 1800px no-repeat;mask:url(/img/pattern.svg) left bottom/3840px 1800px no-repeat}
.contact__red{position:absolute;left:88px;bottom:64px;width:147.8px;height:145.2px;max-width:none;fill:var(--red)}
.contact>.wrap{position:relative;align-items:start;row-gap:36px}
.contact__l{grid-column:1/6;padding-bottom:clamp(150px,15vw,210px)}
.contact__l .disp{color:#fff;margin-bottom:clamp(18px,2.4vw,30px)}
.contact__l .lead{max-width:38ch}
.where{margin-top:clamp(28px,3.4vw,48px);border-top:1px solid rgba(255,255,255,.24)}
.where>div{display:grid;grid-template-columns:110px 1fr;gap:16px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,.24)}
.where dt{font-size:15px}
.where dd{color:#fff;line-height:1.45}
.where a{background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:2px}
.where a:hover{color:#fff;background-image:linear-gradient(var(--red),var(--red))}
.form{grid-column:7/13;background:#fff;color:var(--text);padding:clamp(22px,3vw,44px);display:grid;grid-template-columns:1fr 1fr;gap:18px 20px}
.fld{display:flex;flex-direction:column;gap:7px}
.fld--full{grid-column:1/-1}
.fld label{font-size:14px;font-weight:500;color:var(--ink)}
.fld input,.fld select,.fld textarea{width:100%;min-height:52px;padding:12px 14px;border:1px solid var(--line);border-radius:0;background:#fff;font-size:16px;color:var(--ink);transition:border-color .2s,box-shadow .2s;appearance:none;-webkit-appearance:none}
.fld select{background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%2324265D' stroke-width='1.6'><path d='M1 1.5l5 5 5-5'/></svg>");background-repeat:no-repeat;background-position:right 14px center;padding-right:38px}
.fld textarea{min-height:120px;resize:vertical}
.fld input:hover,.fld select:hover,.fld textarea:hover{border-color:#B9BCCD}
.fld input:focus,.fld select:focus,.fld textarea:focus{outline:0;border-color:var(--navy);box-shadow:0 0 0 3px rgba(36,38,93,.14)}
.fld .err{display:none;font-size:14px;color:#B4101A}
.fld.bad input,.fld.bad textarea{border-color:#B4101A}
.fld.bad .err{display:block}
.form__end{grid-column:1/-1;display:flex;align-items:center;gap:18px 22px;flex-wrap:wrap;margin-top:4px}
.form__note{font-size:15px}

/* ── footer ── */
.ftr{padding-block:clamp(48px,6vw,84px) 26px}
.ftr__top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:32px 24px}
.ftr__brand img{height:58px;width:auto}
.ftr__brand p{margin-top:20px;font-size:16px;max-width:32ch}
.ftr h4{font-size:15px;font-weight:600;color:var(--navy);margin-bottom:8px}
.ftr li a{display:inline-flex;align-items:center;min-height:40px;font-size:16px;color:var(--text);transition:color .2s}
.ftr li a:hover{color:var(--red)}
.ftr__legal{margin-top:clamp(36px,5vw,64px);padding-top:20px;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:12px 24px;flex-wrap:wrap;font-size:14px}
.ftr__legal a:hover{color:var(--red)}

/* ── movimento ── */
.js .hero [data-in]{opacity:0;transform:translateY(20px);animation:in 1s var(--ease) forwards;animation-delay:calc(var(--i,0) * .11s + .08s)}
@keyframes in{to{opacity:1;transform:none}}
.js .hero__photo img{opacity:0;animation:fade 1.4s ease .25s forwards}
@keyframes fade{to{opacity:1}}
.js .hero__rule i{transform:scaleX(0);animation:draw 1.9s var(--ease) .7s forwards}
@keyframes draw{to{transform:none}}
.js .hero__rule .ar{opacity:0;transform:translateX(-34cqw);animation:drive 1.9s var(--ease) forwards;animation-delay:calc(var(--i,0) * .22s + .8s)}
@keyframes drive{12%{opacity:1}to{opacity:1;transform:none}}
/* divisori: la linea si traccia una volta, le frecce avanzano in proporzione allo scroll (--p viene dallo script) */
.js .rule i{transform:scaleX(0);transition:transform 1.6s var(--ease)}
.js .rule.in i{transform:none}
.js .rv{opacity:0;transform:translateY(22px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0s)}
.js .rv.in{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation:none!important;transition:none!important}
  .js .hero [data-in],.js .hero__photo img,.js .hero__rule .ar,.js .rv{opacity:1;transform:none}
  .js .hero__rule i,.js .rule i{transform:none}
  .js .eu-route{stroke-dashoffset:0}
  .js .eu-dot,.js .eu-lab{opacity:1}
}

/* ── responsive ── */
@media (max-width:1280px){
  .cols2{grid-template-columns:1fr;gap:16px}
}
@media (max-width:1180px){
  .hdr__nav{display:none}
  .hdr__act{margin-left:auto}
  .menu-btn{display:inline-flex;align-items:center}
}
@media (max-width:960px){
  :root{--ah:38px}
  .hero__copy h1,.hero__side{grid-column:1/-1}
  .hero__side{margin-top:20px;padding-bottom:0}
  .hero__side p{max-width:52ch}
  .stats{grid-template-columns:1fr 1fr}
  .stats>div:nth-child(odd){border-left:0}
  .stats>div:nth-child(n+3){border-top:1px solid var(--line)}
  .about__txt,.about__ph,.dist__txt,.dist__offer,.fleet__l,.fleet__r,.tech__txt,.why__l,.why__r,.contact__l,.form,.eu__txt,.eu__map{grid-column:1/-1}
  .eu__grid{grid-template-rows:none;row-gap:32px}
  .eu h2{grid-column:1/-1;grid-row:auto;margin-bottom:0}
  .eu__map{order:2;grid-row:auto;width:auto;margin:0}
  .eu__txt{display:contents}
  .eu__txt>*{grid-column:1/-1}
  .eu__txt>.sub,.eu__txt>.eu__list{order:3}
  .eu__txt>.sub{margin-top:0;margin-bottom:0}
  .eu__txt>.eu__list{margin-top:-18px}
  .head h2,.head .lead{grid-column:1/-1}
  .svc__row h3{grid-column:1/-1;padding-top:0}
  .svc__row .alist{grid-column:1/8}
  .svc__row .ph{grid-column:8/13}
  .infra .ph,.facts{grid-column:1/-1}
  .facts{display:grid;grid-template-columns:1fr 1fr;column-gap:24px}
  .facts>div:nth-last-child(2){border-bottom:1px solid rgba(255,255,255,.22)}
  .tech__grid .ph{grid-column:1/-1;aspect-ratio:16/9}
  .contact__l{padding-bottom:0}
  .contact{padding-bottom:260px}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .eu-lab{font-size:calc(10.5px * var(--u))}
  .eu-r[data-r="barcellona"] .eu-lab{text-anchor:middle;--dx:0!important;--dy:-9!important}
  .eu-r[data-r="berlino"] .eu-lab{--dx:5!important;--dy:-7!important}
  .eu__list.alist--2{grid-template-columns:1fr 1fr}
  .eu__list li:nth-child(-n+2) button{border-top-color:var(--navy)}
  .hdr__act .btn{display:none}
  .hero__cta .btn{width:100%}
  .hero__photo{--px:.62}
  .stats dt{font-size:14px}
  .cols2{grid-template-columns:1fr;gap:16px}
  .alist--2{grid-template-columns:1fr}
  .svc__row .alist,.svc__row .ph{grid-column:1/-1}
  .svc__row .alist li:nth-child(2){border-top:1px solid var(--line)}
  .svc__row .ph{aspect-ratio:16/9}
  .spread__row{height:clamp(150px,44vw,260px)}
  .spread__row .ph:nth-child(2){display:none}
  .strip{height:auto;flex-direction:column}
  .strip .ph{flex:none;aspect-ratio:16/10}
  .strip .ph:nth-child(2){display:none}
  .facts{grid-template-columns:1fr}
  .facts>div:nth-last-child(2){border-bottom:0}
  .tools{grid-template-columns:1fr}
  .tool{min-height:0}
  .where>div{grid-template-columns:1fr;gap:2px}
  .form{grid-template-columns:1fr}
  .form__end .btn{width:100%}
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

<!-- 1 · HERO -->
<section class="hero">
  <div class="wrap g12 hero__copy">
    <h1 class="disp" data-in style="--i:0">{!! __('home.hero.title') !!}</h1>
    <div class="hero__side">
      <p data-in style="--i:1">{{ __('home.hero.lead') }}</p>
      <div class="hero__cta" data-in style="--i:2">
        <a class="btn" href="#contatti">{{ __('home.quote') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
        <a class="btn btn--line" href="https://coral.acoinformatica.it/Papagni/" target="_blank" rel="noopener">{{ __('home.hero.track') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      </div>
    </div>
  </div>
  <div class="hero__photo">
    <div class="hero__media">
      <img src="{{ asset('img/hero.webp') }}" srcset="{{ asset('img/hero-1200.webp') }} 1200w, {{ asset('img/hero.webp') }} 2400w" sizes="(max-width:700px) 180vw, 100vw" alt="{{ __('home.hero.photo_alt') }}" width="2400" height="1347" fetchpriority="high">
      {{-- video 01 (ponte) e 03 (mezzi in piazzale) in ciclo; partono solo con JavaScript, non con «riduci movimento» né con risparmio dati --}}
      <div class="hero__video" aria-hidden="true">
        <video muted playsinline preload="none" data-lg="{{ asset('video/hero-ponte-1080.mp4') }}" data-sm="{{ asset('video/hero-ponte-720.mp4') }}"></video>
        <video muted playsinline preload="none" data-lg="{{ asset('video/hero-mezzi-1080.mp4') }}" data-sm="{{ asset('video/hero-mezzi-720.mp4') }}"></video>
      </div>
    </div>
    <div class="hero__rule" aria-hidden="true">
      <i></i>
      <svg class="ar ar--navy" style="--fx:.303;--i:0;--k:.5"><use href="#ar"/></svg>
      <svg class="ar ar--red" style="--fx:.7;--i:1;--k:1"><use href="#ar"/></svg>
    </div>
  </div>
  <div class="wrap">
    <dl class="stats">
      <div><dt>{{ __('home.stats.founded') }}</dt><dd>1968</dd></div>
      <div><dt>{{ __('home.stats.area') }}</dt><dd><small>{{ __('home.stats.over') }}</small>{{ __('home.stats.area_value') }}<small>m²</small></dd></div>
      <div><dt>{{ __('home.stats.warehouse') }}</dt><dd>{{ __('home.stats.warehouse_value') }}<small>m²</small></dd></div>
      <div><dt>{{ __('home.stats.express') }}</dt><dd>48<small>{{ __('home.stats.hours') }}</small></dd></div>
    </dl>
  </div>
</section>

<!-- 2 · CHI SIAMO -->
<section class="sec about" id="chi-siamo">
  <div class="wrap g12 about__grid">
    <div class="about__txt rv">
      <h2 class="disp">{{ __('home.about.title') }}</h2>
      <p class="statement">{{ __('home.about.statement') }}</p>
      <div class="cols2">
        <p>{{ __('home.about.history') }}</p>
        <p>{{ __('home.about.today') }}</p>
      </div>
    </div>
    <div class="about__ph rv" style="--d:.1s">
      <figure class="ph"><img loading="lazy" src="{{ asset('img/sede.webp') }}" alt="{{ __('home.about.alt_building') }}" width="1600" height="916"></figure>
      <figure class="ph" style="--pos:45% 50%"><img loading="lazy" src="{{ asset('img/ufficio-direzione.webp') }}" alt="{{ __('home.about.alt_management') }}" width="1500" height="1000"></figure>
      <figure class="ph" style="--pos:60% 45%"><img loading="lazy" src="{{ asset('img/operativo-telefono.webp') }}" alt="{{ __('home.about.alt_phone') }}" width="1600" height="1067"></figure>
    </div>
  </div>
</section>

<!-- 2b · FASCIA DI FOTO (persone, sede, mezzi) -->
@include('site.partials.photo-band', ['label' => __('site.photos.band_home'), 'dir' => 1, 'photos' => [
  ['camion-rotatoria', 'site.photos.camion_rotatoria', 1.6, '50% 68%'],
  ['ufficio-confronto', 'site.photos.ufficio_confronto', 1.5, '45% 50%'],
  ['camion-strada', 'site.photos.camion_strada', 1.4, '50% 58%'],
  ['traffico-telefono', 'site.photos.traffico_telefono', 1.1, '60% 50%'],
  ['bilico-ribalte', 'site.photos.bilico_ribalte', 1.6, '60% 60%'],
  ['magazzino-alto', 'site.photos.magazzino_alto', 1.45, null],
  ['camion-curva', 'site.photos.camion_curva', 1.4, '50% 62%'],
  ['direzione-scrivania', 'site.photos.direzione_scrivania', 1.5, '50% 50%'],
]])

<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--navy" style="--x:9%"><use href="#ar"/></svg></div>

<!-- 3 · DISTRIBUZIONE -->
<section class="sec sec--surface dist" id="distribuzione">
  <div class="wrap">
    <h2 class="disp rv">{!! __('home.distribution.title') !!}</h2>
    <div class="g12 dist__grid">
      <div class="dist__txt rv">
        <p class="statement">{{ __('home.distribution.statement') }}</p>
        <p>{{ __('home.distribution.text') }}</p>
      </div>
      <div class="dist__offer rv" style="--d:.1s">
        <p class="sub">{{ __('home.distribution.offer_title') }}</p>
        <ul class="alist">
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.distribution.offer.capillary') }}</li>
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.distribution.offer.times') }}</li>
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.distribution.offer.costs') }}</li>
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.distribution.offer.standards') }}</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="spread">
    <div class="spread__row">
      <figure class="ph" style="--f:1.55"><img loading="lazy" src="{{ asset('img/corsia.webp') }}" alt="{{ __('home.distribution.alt_aisle') }}" width="1500" height="997"></figure>
      <figure class="ph" style="--f:1;--pos:60% 50%"><img loading="lazy" src="{{ asset('img/carico.webp') }}" alt="{{ __('home.distribution.alt_loading') }}" width="1500" height="998"></figure>
    </div>
    <div class="spread__row">
      <figure class="ph" style="--f:1"><img loading="lazy" src="{{ asset('img/scaffali.webp') }}" alt="{{ __('home.distribution.alt_racking') }}" width="1500" height="831"></figure>
      <figure class="ph" style="--f:1.7"><img loading="lazy" src="{{ asset('img/transit.webp') }}" alt="{{ __('home.distribution.alt_sorting') }}" width="1600" height="901"></figure>
    </div>
    <div class="rule" aria-hidden="true"><i></i><svg class="ar ar--red" style="--x:7%;--i:0;--k:.5"><use href="#ar"/></svg><svg class="ar ar--navy" style="--x:62%;--i:1;--k:1"><use href="#ar"/></svg></div>
  </div>
</section>

<!-- 4 · SERVIZI -->
<section class="sec svc" id="servizi">
  <div class="wrap">
    <h2 class="disp rv">{{ __('home.services.title') }}</h2>
    <article class="g12 svc__row rv">
      <h3>{{ __('home.services.national.title') }}</h3>
      <ul class="alist alist--2">
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.national.items.capillary') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.national.items.express') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.national.items.retail') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.national.items.groupage') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.national.items.own_fleet') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.national.items.intermodal') }}</li>
      </ul>
      <figure class="ph"><img loading="lazy" src="{{ asset('img/nel-rimorchio.webp') }}" alt="{{ __('home.services.national.alt') }}" width="1500" height="998"></figure>
    </article>
    <article class="g12 svc__row rv">
      <h3>{{ __('home.services.international.title') }}</h3>
      <ul class="alist alist--2">
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.international.items.europe') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.international.items.tir') }}</li>
      </ul>
      <figure class="ph" style="--pos:50% 64%"><img loading="lazy" src="{{ asset('img/rotatoria.webp') }}" alt="{{ __('home.services.international.alt') }}" width="1400" height="1796"></figure>
    </article>
    <article class="g12 svc__row rv">
      <h3>{{ __('home.services.support.title') }}</h3>
      <ul class="alist alist--2">
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.support.items.storage') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.support.items.orders') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.services.support.items.customer_service') }}</li>
      </ul>
      <figure class="ph" style="--pos:45% 45%"><img loading="lazy" src="{{ asset('img/amministrazione.webp') }}" srcset="{{ asset('img/amministrazione-900.webp') }} 900w, {{ asset('img/amministrazione.webp') }} 1800w" sizes="(max-width:900px) 100vw, 25vw" alt="{{ __('site.photos.amministrazione') }}" width="1800" height="1200"></figure>
    </article>
  </div>
</section>

<!-- 4b · EUROPA -->
<section class="sec sec--surface eu" id="europa">
  <div class="wrap">
    <div class="g12 eu__grid">
      <h2 class="disp rv">{{ __('home.europe.title') }}</h2>
      <div class="eu__txt rv">
        <p class="statement">{{ __('home.europe.statement') }}</p>
        <p>{{ __('home.europe.text') }}</p>
        <p class="sub">{{ __('home.europe.routes') }}</p>
        <ul class="alist--2 eu__list" id="euList">
          <li><button type="button" data-r="madrid"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.madrid') }}</button></li>
          <li><button type="button" data-r="barcellona"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.barcelona') }}</button></li>
          <li><button type="button" data-r="parigi"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.paris') }}</button></li>
          <li><button type="button" data-r="londra"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.london') }}</button></li>
          <li><button type="button" data-r="rotterdam"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.rotterdam') }}</button></li>
          <li><button type="button" data-r="monaco"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.munich') }}</button></li>
          <li><button type="button" data-r="amburgo"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.hamburg') }}</button></li>
          <li><button type="button" data-r="berlino"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.berlin') }}</button></li>
          <li><button type="button" data-r="vienna"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.vienna') }}</button></li>
          <li><button type="button" data-r="varsavia"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.warsaw') }}</button></li>
          <li><button type="button" data-r="bucarest"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.bucharest') }}</button></li>
          <li><button type="button" data-r="atene"><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.europe.cities.athens') }}</button></li>
        </ul>
      </div>
      <figure class="eu__map rv" id="euMap" style="--d:.1s">
        <img loading="lazy" src="{{ asset('img/europa.svg') }}" alt="" width="1000" height="767">
        <!-- EU-MAP:START -->
        <svg viewBox="0 0 1000 767" role="img" aria-label="{{ __('home.europe.map_label') }}">
        <g class="eu-r" data-r="madrid" style="--i:0"><path id="eup0" class="eu-route" pathLength="1" d="M671.3,577.1 Q433.4,659.1 194.8,579.1"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum0" dur="13.3s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup0"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="13.3s" begin="eum0.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="194.8" cy="579.1" r="3.6"/><text class="eu-lab" x="194.8" y="579.1" text-anchor="end" style="--dx:-9;--dy:4.5">{{ __('home.europe.cities.madrid') }}</text></g>
        <g class="eu-r" data-r="barcellona" style="--i:1"><path id="eup1" class="eu-route" pathLength="1" d="M671.3,577.1 Q505.6,485.5 335.4,568.5"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum1" dur="9.4s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup1"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="9.4s" begin="eum1.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="335.4" cy="568.5" r="3.6"/><text class="eu-lab" x="335.4" y="568.5" text-anchor="end" style="--dx:-9;--dy:4.5">{{ __('home.europe.cities.barcelona') }}</text></g>
        <g class="eu-r" data-r="parigi" style="--i:2"><path id="eup2" class="eu-route" pathLength="1" d="M671.3,577.1 Q569.2,390.3 362.5,339.4"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum2" dur="10.9s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup2"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="10.9s" begin="eum2.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="362.5" cy="339.4" r="3.6"/><text class="eu-lab" x="362.5" y="339.4" text-anchor="end" style="--dx:-9;--dy:4.5">{{ __('home.europe.cities.paris') }}</text></g>
        <g class="eu-r" data-r="londra" style="--i:3"><path id="eup3" class="eu-route" pathLength="1" d="M671.3,577.1 Q568.7,338.3 323.3,252.6"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum3" dur="13.3s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup3"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="13.3s" begin="eum3.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="323.3" cy="252.6" r="3.6"/><text class="eu-lab" x="323.3" y="252.6" text-anchor="end" style="--dx:-9;--dy:4.5">{{ __('home.europe.cities.london') }}</text></g>
        <g class="eu-r" data-r="rotterdam" style="--i:4"><path id="eup4" class="eu-route" pathLength="1" d="M671.3,577.1 Q614.0,356.1 412.3,249.0"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum4" dur="11.7s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup4"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="11.7s" begin="eum4.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="412.3" cy="249.0" r="3.6"/><text class="eu-lab" x="412.3" y="249.0" text-anchor="middle" style="--dx:0;--dy:-10">{{ __('home.europe.cities.rotterdam') }}</text></g>
        <g class="eu-r" data-r="monaco" style="--i:5"><path id="eup5" class="eu-route" pathLength="1" d="M671.3,577.1 Q656.4,446.3 549.8,369.0"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum5" dur="6.7s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup5"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="6.7s" begin="eum5.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="549.8" cy="369.0" r="3.6"/><text class="eu-lab" x="549.8" y="369.0" text-anchor="end" style="--dx:-9;--dy:4.5">{{ __('home.europe.cities.munich') }}</text></g>
        <g class="eu-r" data-r="amburgo" style="--i:6"><path id="eup6" class="eu-route" pathLength="1" d="M671.3,577.1 Q676.7,355.8 517.2,202.4"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum6" dur="11.3s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup6"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="11.3s" begin="eum6.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="517.2" cy="202.4" r="3.6"/><text class="eu-lab" x="517.2" y="202.4" text-anchor="middle" style="--dx:0;--dy:-10">{{ __('home.europe.cities.hamburg') }}</text></g>
        <g class="eu-r" data-r="berlino" style="--i:7"><path id="eup7" class="eu-route" pathLength="1" d="M671.3,577.1 Q702.0,385.1 581.3,232.8"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum7" dur="9.9s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup7"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="9.9s" begin="eum7.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="581.3" cy="232.8" r="3.6"/><text class="eu-lab" x="581.3" y="232.8" text-anchor="start" style="--dx:9;--dy:4.5">{{ __('home.europe.cities.berlin') }}</text></g>
        <g class="eu-r" data-r="vienna" style="--i:8"><path id="eup8" class="eu-route" pathLength="1" d="M671.3,577.1 Q707.0,464.3 648.0,361.7"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum8" dur="6.0s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup8"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="6.0s" begin="eum8.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="648.0" cy="361.7" r="3.6"/><text class="eu-lab" x="648.0" y="361.7" text-anchor="start" style="--dx:9;--dy:4.5">{{ __('home.europe.cities.vienna') }}</text></g>
        <g class="eu-r" data-r="varsavia" style="--i:9"><path id="eup9" class="eu-route" pathLength="1" d="M671.3,577.1 Q774.9,414.5 725.0,228.3"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum9" dur="9.8s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup9"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="9.8s" begin="eum9.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="725.0" cy="228.3" r="3.6"/><text class="eu-lab" x="725.0" y="228.3" text-anchor="start" style="--dx:9;--dy:4.5">{{ __('home.europe.cities.warsaw') }}</text></g>
        <g class="eu-r" data-r="bucarest" style="--i:10"><path id="eup10" class="eu-route" pathLength="1" d="M671.3,577.1 Q799.2,555.5 869.8,446.7"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum10" dur="6.6s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup10"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="6.6s" begin="eum10.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="869.8" cy="446.7" r="3.6"/><text class="eu-lab" x="869.8" y="446.7" text-anchor="start" style="--dx:9;--dy:4.5">{{ __('home.europe.cities.bucharest') }}</text></g>
        <g class="eu-r" data-r="atene" style="--i:11"><path id="eup11" class="eu-route" pathLength="1" d="M671.3,577.1 Q745.8,655.7 854.1,653.8"/><g class="eu-fly" opacity="0"><path class="eu-go" d="M-16.2-7.7-10.3.1-16.5 8.1 0 0z"/><animateMotion id="eum11" dur="5.5s" begin="indefinite" repeatCount="indefinite" rotate="auto" calcMode="spline" keyPoints="0;1;1" keyTimes="0;.78;1" keySplines=".4 0 .3 1;0 0 1 1"><mpath href="#eup11"/></animateMotion><animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.12;.66;.78;1" dur="5.5s" begin="eum11.begin" repeatCount="indefinite"/></g><circle class="eu-dot" cx="854.1" cy="653.8" r="3.6"/><text class="eu-lab" x="854.1" y="653.8" text-anchor="start" style="--dx:9;--dy:4.5">{{ __('home.europe.cities.athens') }}</text></g>
        <g class="eu-home"><circle class="eu-pulse" cx="671.3" cy="577.1" r="5"/><circle class="eu-dot" cx="671.3" cy="577.1" r="5"/><text class="eu-lab" x="671.3" y="577.1" text-anchor="middle" style="--dx:0;--dy:21">Molfetta</text></g>
        </svg>
        <!-- EU-MAP:END -->
      </figure>
    </div>
  </div>
</section>

<!-- 5 · MAGAZZINI E INFRASTRUTTURE -->
<section class="sec band" id="struttura">
  <div class="wrap">
    <div class="g12 head rv">
      <h2 class="disp">{!! __('home.facilities.title') !!}</h2>
      <p class="lead">{{ __('home.facilities.lead') }}</p>
    </div>
    <div class="g12 infra rv">
      <figure class="ph" style="--pos:50% 58%"><img loading="lazy" src="{{ asset('img/sede-drone.webp') }}" srcset="{{ asset('img/sede-drone-900.webp') }} 900w, {{ asset('img/sede-drone.webp') }} 1800w" sizes="(max-width:900px) 100vw, 66vw" alt="{{ __('site.photos.sede_drone') }}" width="1800" height="1350"></figure>
      <dl class="facts">
        <div><dt>{{ __('home.stats.area') }}</dt><dd><small>{{ __('home.stats.over') }}</small>{{ __('home.stats.area_value') }}<small>m²</small></dd></div>
        <div><dt>{{ __('home.stats.warehouse') }}</dt><dd>{{ __('home.stats.warehouse_value') }}<small>m²</small></dd></div>
        <div><dt>{{ __('home.facilities.offices') }}</dt><dd>700<small>m²</small></dd></div>
        <div><dt>{{ __('home.facilities.food') }}</dt><dd>HACCP</dd></div>
      </dl>
    </div>
    <p class="band__note rv">{{ __('home.facilities.note') }}</p>
  </div>
</section>

<!-- 6 · PARCO MEZZI -->
<div class="strip" id="parco-mezzi">
  <figure class="ph" style="--f:1.5;--pos:22% 50%"><img loading="lazy" src="{{ asset('img/motrici.webp') }}" alt="{{ __('home.fleet.alt_rigid') }}" width="1700" height="956"></figure>
  <figure class="ph" style="--f:.85;--pos:70% 50%"><img loading="lazy" src="{{ asset('img/ribalta.webp') }}" alt="{{ __('home.fleet.alt_dock') }}" width="1200" height="994"></figure>
  <figure class="ph" style="--f:1.5"><img loading="lazy" src="{{ asset('img/piazzale.webp') }}" alt="{{ __('home.fleet.alt_yard') }}" width="1600" height="896"></figure>
</div>
<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--navy" style="--x:6%;--i:0;--k:.5"><use href="#ar"/></svg><svg class="ar ar--red" style="--x:19%;--i:1;--k:1"><use href="#ar"/></svg></div>
<section class="sec fleet">
  <div class="wrap g12 fleet__grid">
    <div class="fleet__l rv">
      <h2 class="disp">{{ __('home.fleet.title') }}</h2>
      <p class="statement">{{ __('home.fleet.statement') }}</p>
    </div>
    <div class="fleet__r rv" style="--d:.1s">
      <ul class="alist">
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.fleet.items.trucks') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.fleet.items.trailers') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.fleet.items.adr') }}</li>
        <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.fleet.items.haccp') }}</li>
      </ul>
      <p>{{ __('home.fleet.text') }}</p>
      <p><a class="tlink" href="{{ site_url('parco-mezzi') }}"><span>{{ __('home.fleet.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a></p>
    </div>
  </div>
</section>

<!-- 7 · TECNOLOGIA E CONTROLLO -->
<section class="sec sec--surface tech" id="tecnologia">
  <div class="wrap">
    <div class="g12 tech__grid">
      <div class="tech__txt rv">
        <h2 class="disp">{{ __('home.tech.title') }}</h2>
        <p class="lead">{{ __('home.tech.lead') }}</p>
        <ul class="alist alist--2">
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.tech.items.tracking') }}</li>
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.tech.items.monitoring') }}</li>
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.tech.items.paperwork') }}</li>
          <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.tech.items.support') }}</li>
        </ul>
      </div>
      <figure class="ph rv" style="--d:.1s"><img loading="lazy" src="{{ asset('img/gestionale.webp') }}" srcset="{{ asset('img/gestionale-900.webp') }} 900w, {{ asset('img/gestionale.webp') }} 1800w" sizes="(max-width:900px) 100vw, 40vw" alt="{{ __('site.photos.gestionale') }}" width="1800" height="1200"></figure>
    </div>
    <div class="tools">
      <a class="tool tool--navy rv" href="https://coral.acoinformatica.it/Papagni/" target="_blank" rel="noopener">
        <h3>{{ __('home.tech.tracking.title') }}</h3>
        <p>{{ __('home.tech.tracking.text') }}</p>
        <span class="tlink"><span>{{ __('home.tech.tracking.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
      <a class="tool rv" style="--d:.08s" href="{{ site_url('fuel-surcharge') }}">
        <h3>{{ __('home.tech.fuel.title') }}</h3>
        <p>{{ __('home.tech.fuel.text') }}</p>
        <span class="tlink"><span>{{ __('home.tech.fuel.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></span>
      </a>
    </div>
  </div>
</section>

<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--red" style="--x:7%;--i:0;--k:.5"><use href="#ar"/></svg><svg class="ar ar--navy" style="--x:20%;--i:1;--k:1"><use href="#ar"/></svg></div>

<!-- 8 · PERCHÉ SCEGLIERCI -->
<section class="sec why" id="perche">
  <div class="wrap g12 why__grid">
    <div class="why__l rv">
      <h2 class="disp">{{ __('home.why.title') }}</h2>
      <p class="statement">{{ __('home.why.statement') }}</p>
      <p>{{ __('home.why.text') }}</p>
      <a class="btn" href="#contatti">{{ __('home.quote') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
    </div>
    <ul class="alist why__r rv" style="--d:.1s">
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.why.items.experience') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.why.items.specialisation') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.why.items.pallets') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.why.items.fleet') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.why.items.facilities') }}</li>
      <li><svg class="ar" aria-hidden="true"><use href="#ar"/></svg>{{ __('home.why.items.reliability') }}</li>
    </ul>
  </div>
</section>

<!-- 9 · CONTATTI -->
<section class="sec contact" id="contatti">
  <svg class="contact__red" viewBox="0 0 147.8 145.2" aria-hidden="true"><polygon points="100,0 147.8,145.2 0,90.9 86.8,82.3"/></svg>
  <div class="wrap g12">
    <div class="contact__l rv">
      <h2 class="disp">{{ __('home.quote') }}</h2>
      <p class="lead">{{ __('home.contact.lead') }}</p>
      <dl class="where">
        <div><dt>{{ __('home.contact.headquarters') }}</dt><dd>Via dei Calafati, 1-1/A<br>70056 Molfetta (BA)<br><a href="https://www.google.com/maps/search/?api=1&query=Via+dei+Calafati+1+Molfetta" target="_blank" rel="noopener">{{ __('home.contact.directions') }}</a></dd></div>
        <div><dt>{{ __('home.contact.web') }}</dt><dd><a href="https://www.autotrasportipapagni.com" target="_blank" rel="noopener">www.autotrasportipapagni.com</a></dd></div>
        <div><dt>{{ __('home.contact.shipments') }}</dt><dd><a href="https://coral.acoinformatica.it/Papagni/" target="_blank" rel="noopener">{{ __('home.contact.tracking') }}</a></dd></div>
      </dl>
    </div>
    <form class="form rv" id="form" style="--d:.1s" method="post" action="{{ route('contact.store') }}" data-contact="contatto" novalidate>
      @csrf
      <input type="hidden" name="locale" value="{{ site_locale() }}">
      <input type="hidden" name="form" value="contatto">
      <div class="fld{{ $errors->has('nome') ? ' bad' : '' }}"><label for="f-nome">{{ __('site.form.name') }}</label><input id="f-nome" name="nome" type="text" autocomplete="name" value="{{ old('nome') }}" required><p class="err">{{ $errors->first('nome') ?: __('site.form.errors.name') }}</p></div>
      <div class="fld{{ $errors->has('azienda') ? ' bad' : '' }}"><label for="f-az">{{ __('site.form.company') }}</label><input id="f-az" name="azienda" type="text" autocomplete="organization" value="{{ old('azienda') }}">@error('azienda')<p class="err">{{ $message }}</p>@enderror</div>
      <div class="fld{{ $errors->has('email') ? ' bad' : '' }}"><label for="f-mail">{{ __('site.form.email') }}</label><input id="f-mail" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required><p class="err">{{ $errors->first('email') ?: __('site.form.errors.email') }}</p></div>
      <div class="fld{{ $errors->has('telefono') ? ' bad' : '' }}"><label for="f-tel">{{ __('site.form.phone') }}</label><input id="f-tel" name="telefono" type="tel" autocomplete="tel" value="{{ old('telefono') }}">@error('telefono')<p class="err">{{ $message }}</p>@enderror</div>
      <div class="fld fld--full{{ $errors->has('servizio') ? ' bad' : '' }}"><label for="f-srv">{{ __('site.form.service') }}</label>
        <select id="f-srv" name="servizio">@foreach (\App\Models\ContactRequest::serviceOptions() as $value => $label)<option value="{{ $value }}" @selected(old('servizio') === $value)>{{ $label }}</option>@endforeach</select>@error('servizio')<p class="err">{{ $message }}</p>@enderror
      </div>
      <div class="fld fld--full{{ $errors->has('messaggio') ? ' bad' : '' }}"><label for="f-msg">{{ __('site.form.message') }}</label><textarea id="f-msg" name="messaggio" required>{{ old('messaggio') }}</textarea><p class="err">{{ $errors->first('messaggio') ?: __('site.form.errors.message') }}</p></div>
      <div class="form__end">
        <button class="btn" type="submit">{{ __('site.form.submit') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button>
        <p class="form__note" id="formNote" role="status">{{ session('contact_status') ?? $errors->first('g-recaptcha-response') }}</p>
      </div>
      <p class="form__legal">{!! __('site.form.privacy_note', ['link' => '<a href="'.e(site_url('privacy')).'" target="_blank">'.e(__('site.form.privacy_link')).'</a>']) !!}</p>
      @include('site.partials.recaptcha-note')
    </form>
  </div>
</section>
@endsection

@section('scripts')
<script>
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const root = document.documentElement;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp01 = v => Math.min(1, Math.max(0, v));

  // header
  const hdr = $('#hdr');

  // frecce dei divisori e dell'hero: seguono lo scroll con inerzia (easing) e ognuna ha il suo passo (--k nel markup)
  const rules = $$('.rule, .hero__rule').map(el => ({ el, hero: el.classList.contains('hero__rule'), cur: 0 }));
  let raf = 0, last = 0;
  const target = r => {
    const b = r.el.getBoundingClientRect();
    return r.hero ? clamp01(scrollY / Math.max(1, b.top + scrollY)) : clamp01((innerHeight - b.top) / (innerHeight + b.height));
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
  }), { threshold: .12, rootMargin: '0px 0px -8% 0px' });
  $$('.rv, .rule').forEach(el => io.observe(el));

  // mappa: etichette e frecce a misura costante, frecce in viaggio, una direttrice in rosso alla volta
  const map = $('#euMap'), routes = $$('.eu-r', map), listBtns = $$('#euList button');
  const fit = () => map.style.setProperty('--u', (1000 / map.clientWidth).toFixed(3));
  fit(); new ResizeObserver(fit).observe(map);
  let hot = -1, held = false, timer = null;
  const setHot = i => {
    hot = i;
    routes.forEach((g, j) => g.classList.toggle('hot', j === i));
    listBtns.forEach(b => b.classList.toggle('hot', i > -1 && b.dataset.r === routes[i].dataset.r));
  };
  const idx = name => routes.findIndex(g => g.dataset.r === name);
  const hold = name => { held = true; setHot(idx(name)); };
  const release = () => { held = false; };
  listBtns.forEach(b => {
    b.addEventListener('mouseenter', () => hold(b.dataset.r));
    b.addEventListener('focus', () => hold(b.dataset.r));
    b.addEventListener('click', () => hold(b.dataset.r));
    b.addEventListener('mouseleave', release);
    b.addEventListener('blur', release);
  });
  routes.forEach(g => {
    g.addEventListener('mouseenter', () => hold(g.dataset.r));
    g.addEventListener('mouseleave', release);
  });
  const startMap = () => {
    if (reduce) {
      // senza movimento: una freccia ferma a due terzi di ogni direttrice
      routes.forEach(g => {
        const p = $('.eu-route', g), L = p.getTotalLength(), a = p.getPointAtLength(L * .66), b = p.getPointAtLength(L * .66 + 1);
        const fly = $('.eu-fly', g);
        fly.setAttribute('transform', `translate(${a.x.toFixed(1)},${a.y.toFixed(1)}) rotate(${(Math.atan2(b.y - a.y, b.x - a.x) * 180 / Math.PI).toFixed(1)})`);
        fly.setAttribute('opacity', 1);
      });
      return;
    }
    $$('animateMotion', map).forEach((m, i) => setTimeout(() => m.beginElement(), 700 + i * 560));
    timer = setInterval(() => { if (!held) setHot((hot + 1) % routes.length); }, 3600);
    setTimeout(() => { if (!held) setHot(0); }, 1500);
  };
  new IntersectionObserver((es, o) => es.forEach(e => { if (e.isIntersecting) { o.disconnect(); startMap(); } }), { threshold: .2 }).observe(map);


  // modulo: chi arriva dalla pagina Parco mezzi porta con sé il numero di pallet e il mezzo indicato
  // (convalida e invio: site.partials.contact-form)
  const t = @json(__('home.js'));
  const q = new URLSearchParams(location.search), np = parseInt(q.get('pallet'), 10);
  if (np > 0 && np < 100 && !$('#f-msg').value) $('#f-msg').value = (np === 1 ? t.pallet : t.pallets).replace(':n', np) + (q.get('mezzo') ? ' ' + t.vehicle.replace(':vehicle', () => q.get('mezzo').slice(0, 40)) + '.' : '.');

  $('#yr').textContent = new Date().getFullYear();
})();

// hero: i video si alternano in ciclo con una dissolvenza; il primo parte quando è pronto e copre la foto,
// il secondo si scarica solo dopo. Si fermano quando l'hero esce dallo schermo.
(() => {
  const box = document.querySelector('.hero__video');
  if (!box || matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) return;
  const photo = box.closest('.hero__photo');
  const vids = [...box.querySelectorAll('video')];
  const small = matchMedia('(max-width:900px)').matches;
  const FADE = 1.2; // secondi, come la transizione nel CSS
  let cur = 0, switching = false, inView = true;

  // il video i entra sopra quello corrente; il precedente si spegne a dissolvenza finita
  const show = i => {
    vids.forEach((v, k) => v.classList.toggle('top', k === i));
    vids[i].classList.add('on');
    photo.classList.toggle('is-alt', i !== 0);
  };
  const next = () => {
    const n = (cur + 1) % vids.length, nv = vids[n], old = vids[cur];
    switching = true;
    nv.currentTime = 0;
    nv.play().then(() => {
      show(n); cur = n;
      setTimeout(() => { old.classList.remove('on'); old.pause(); switching = false; }, FADE * 1000);
    }).catch(() => { switching = false; old.currentTime = 0; old.play().catch(() => {}); });
  };

  vids.forEach((v, i) => {
    v.muted = true;
    v.src = small ? v.dataset.sm : v.dataset.lg;
    v.addEventListener('timeupdate', () => {
      if (i === cur && !switching && v.duration && v.duration - v.currentTime < FADE) next();
    });
    v.addEventListener('ended', () => { if (i === cur && !switching) next(); });
  });
  vids[0].preload = 'auto';
  vids[0].addEventListener('playing', () => {
    show(0);
    vids.slice(1).forEach(v => { v.preload = 'auto'; v.load(); });
  }, { once: true });

  new IntersectionObserver(([e]) => {
    inView = e.isIntersecting;
    if (inView) vids[cur].play().catch(() => {}); else vids.forEach(v => v.pause());
  }).observe(photo);
})();
</script>
@include('site.partials.contact-form')
@endsection
