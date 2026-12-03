@extends('site.layout')

@section('head')
<title>{{ __('contatti.meta.title') }}</title>
<meta name="description" content="{{ __('contatti.meta.description') }}">
<meta property="og:title" content="{{ __('contatti.meta.og_title') }}">
<meta property="og:description" content="{{ __('contatti.meta.og_description') }}">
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

/* ════════ pagina Contatti ════════ */
.vh{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
/* dato che l'azienda deve ancora fornire: resta riconoscibile a colpo d'occhio e si trova cercando «todo» */
.todo{opacity:.62;border-bottom:1px dashed currentColor}

.inl{color:var(--navy);font-weight:500;background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:2px;transition:color .2s}
.inl:hover{color:var(--red)}

/* 1 · apertura: titolo e testo a sinistra; la foto occupa lo spazio alla loro destra ed esce dal bordo destro
   della pagina. La fascia blu dei quattro uffici chiude l'apertura coprendo il piede della foto (--lap).
   Scelta dall'utente tra tre varianti: la prima versione, con la foto a tutta larghezza sotto il titolo,
   lasciava troppo spazio vuoto e mandava gli uffici sotto la prima schermata. */
.phero{--lap:clamp(44px,8.4vw,124px);position:relative;padding-top:var(--hdr);padding-bottom:clamp(56px,7vw,104px);background:#fff}
.phero__top{position:relative}
.phero__copy{position:relative;z-index:2;align-items:start;align-content:center;row-gap:clamp(16px,2vw,28px);min-height:clamp(320px,30vw,480px);padding-block:clamp(24px,3vw,44px)}
.phero__copy h1{grid-column:1/7}
.phero__side{grid-column:1/6}
.phero__side p{font-size:clamp(17px,1.3vw,19px);line-height:1.5;color:var(--ink);max-width:44ch}
.phero__photo{position:absolute;z-index:1;top:clamp(16px,2vw,28px);bottom:calc(-1 * var(--lap));left:calc(50% + 12px);right:0;overflow:hidden}
.phero__photo img{width:100%;height:100%;object-fit:cover;object-position:62% 40%}
.b2{display:none}

/* 2 · con chi parlare: quattro colonne blu con i recapiti sempre visibili. Al passaggio del mouse la colonna
   diventa bianca con il testo blu, senza foto di sfondo: il bianco sale dal basso come una tendina e torna giù
   quando il mouse esce (scelto dall'utente tra dissolvenza, dal basso, verso destra e dal puntatore).
   La versione bianca è una copia della colonna (.desk__w, creata dallo script, invisibile a tastiera e lettori
   di schermo) stesa sopra quella blu: così il testo cambia colore esattamente dove passa il bianco. */
.desks{position:relative;z-index:3;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));background:var(--navy)}
.desk{position:relative;display:flex;flex-direction:column;min-height:clamp(340px,30vw,440px);padding:clamp(22px,2.6vw,38px);border-left:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.84)}
.desk:first-child{border-left:0}
.desk h3{font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(18px,1.75vw,26px);line-height:1.12;color:#fff}
.desk__who{margin-top:clamp(8px,1vw,12px)}
.desk dl{margin-top:auto;padding-top:28px}
.desk dl>div{padding:11px 0;border-top:1px solid rgba(255,255,255,.24)}
.desk dt{font-size:14px}
.desk dd{color:#fff;font-size:clamp(16px,1.25vw,18px);line-height:1.4;overflow-wrap:anywhere}
.desk dd a{background:linear-gradient(currentColor,currentColor) 0 100%/100% 1px no-repeat;padding-bottom:2px}
.desk dd a:hover{background-image:linear-gradient(var(--red),var(--red))}
.desk .tlink{align-self:flex-start;margin-top:8px;color:#fff}
/* la copia bianca; il filo blu interno tiene il bordo quando sotto c'è il bianco della pagina */
.desk__w{position:absolute;inset:0;display:flex;flex-direction:column;padding:inherit;background:#fff;color:var(--text);box-shadow:inset 0 0 0 1px var(--navy);pointer-events:none}
.desk__w :is(h3,.tlink){color:var(--navy)}
.desk__w dd{color:var(--ink)}
.desk__w dl>div{border-top-color:var(--line)}
.desk__w .tlink .ar{color:var(--red)}
.desk:hover .desk__w .tlink .ar{transform:translateX(5px)}
.desk:has(:focus-visible) .desk__w{display:none}
@media (hover:none){.desk__w{display:none}}

.desk__w{clip-path:inset(100% 0 0 0);transition:clip-path .8s var(--ease)}
.desk:hover .desk__w{clip-path:inset(0)}

/* 3 · preventivo: titolo e foto restano fermi a sinistra mentre scorre il modulo; campi come quelli della home */
.quote__grid{align-items:start;row-gap:36px}
.quote__l{grid-column:1/5;position:sticky;top:calc(var(--hdr) + 36px)}
.quote__l h2{margin-bottom:clamp(18px,2.4vw,30px)}
.quote__l .lead{max-width:30ch;color:var(--ink)}
.quote__ph{margin-top:clamp(28px,3.4vw,48px);aspect-ratio:4/3}
.form{grid-column:6/13;background:var(--surface);--line:#D3D6E3;padding:clamp(22px,3vw,44px);display:flex;flex-direction:column;gap:clamp(30px,3.4vw,46px)}
.grp{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:18px 20px}
.grp h3{grid-column:1/-1;padding-bottom:14px;border-bottom:1px solid var(--navy);font-stretch:125%;font-weight:300;text-transform:uppercase;letter-spacing:.004em;font-size:clamp(17px,1.5vw,22px)}
.fld{grid-column:span 3;display:flex;flex-direction:column;gap:7px;min-width:0}
.fld--full{grid-column:1/-1}
.fld--third{grid-column:span 2}
.fld label,.fld__l{font-size:14px;font-weight:500;color:var(--ink)}
.fld :is(input,select,textarea){width:100%;min-height:52px;padding:12px 14px;border:1px solid var(--line);border-radius:0;background:#fff;font-size:16px;color:var(--ink);transition:border-color .2s,box-shadow .2s;appearance:none;-webkit-appearance:none}
.fld select{background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%2324265D' stroke-width='1.6'><path d='M1 1.5l5 5 5-5'/></svg>");background-repeat:no-repeat;background-position:right 14px center;padding-right:38px}
.fld textarea{min-height:120px;resize:vertical}
.fld :is(input,select,textarea):hover{border-color:#B9BCCD}
.fld :is(input,select,textarea):focus{outline:0;border-color:var(--navy);box-shadow:0 0 0 3px rgba(36,38,93,.14)}
.err{display:none;font-size:14px;color:#B4101A}
.bad :is(input,textarea){border-color:#B4101A}
.bad .err{display:block}
/* scelta a due vie e caselle: squadrate come i campi */
.seg{display:grid;grid-template-columns:1fr 1fr}
.seg label{position:relative;cursor:pointer}
.seg input,.chk input{position:absolute;opacity:0;width:1px;height:1px}
.seg span{display:flex;align-items:center;justify-content:center;min-height:52px;padding:8px 12px;border:1px solid var(--line);background:#fff;font-size:16px;font-weight:400;color:var(--ink);text-align:center;transition:background .25s,color .25s,border-color .25s}
.seg label+label span{border-left:0}
.seg input:checked+span{background:var(--navy);border-color:var(--navy);color:#fff}
.seg input:focus-visible+span,.chk input:focus-visible+i{outline:2px solid var(--red);outline-offset:3px}
.chks{grid-column:1/-1;display:flex;flex-wrap:wrap;gap:12px 32px}
.chk{position:relative;display:flex;align-items:flex-start;gap:12px;min-height:32px;color:var(--ink);cursor:pointer;line-height:1.45}
.chk i{flex:none;position:relative;width:24px;height:24px;border:1px solid #B9BCCD;background:#fff;transition:background .2s,border-color .2s}
.chk i::after{content:"";position:absolute;left:8px;top:3px;width:7px;height:13px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg) scale(.4);opacity:0;transition:opacity .2s,transform .3s var(--ease)}
.chk input:checked+i{background:var(--navy);border-color:var(--navy)}
.chk input:checked+i::after{opacity:1;transform:rotate(45deg)}
.chk.bad i{border-color:#B4101A}
.ok{display:flex;flex-direction:column;gap:8px}
.form__end{display:flex;align-items:center;gap:18px 22px;flex-wrap:wrap}
.form__note{font-size:15px}

/* 4 · sede: stessa costruzione della sede nella pagina Azienda, con la mappa al posto della foto.
   La mappa (OpenStreetMap) è resa in negativo e velata di blu perché stia nella palette; non cattura lo scroll.
   Il riquadro della mappa sporge di 60 px per lato: così i suoi pulsanti di zoom, qui inattivi, restano fuori campo. */
.sede{position:relative;z-index:2;margin-bottom:clamp(72px,7vw,104px)}
.mp{position:relative;height:clamp(460px,56vw,820px);overflow:hidden;background:var(--navy);isolation:isolate}
.mp iframe{position:absolute;left:-60px;top:-60px;width:calc(100% + 120px);height:calc(100% + 120px);max-width:none;border:0;pointer-events:none;filter:grayscale(1) brightness(.6) contrast(5) invert(1);opacity:0;transition:opacity 1.6s ease}
.mp.on iframe{opacity:1}
.mp::before{content:"";position:absolute;inset:0;z-index:1;background:var(--navy);mix-blend-mode:screen;pointer-events:none}
.mp::after{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(to top right,rgba(25,26,70,.94) 0,rgba(25,26,70,.5) 36%,rgba(25,26,70,0) 62%);pointer-events:none}
.mp__pin{position:absolute;left:50%;top:50%;z-index:2;width:16px;height:16px;margin:-8px 0 0 -8px;border-radius:50%;background:var(--red)}
.mp__pin::after{content:"";position:absolute;inset:0;border-radius:50%;border:1.5px solid var(--red);animation:pin 3.2s ease-out infinite}
@keyframes pin{from{transform:scale(1);opacity:.8}to{transform:scale(4.6);opacity:0}}
.mp__t{position:absolute;inset:auto 0 0 0;z-index:2;padding-bottom:clamp(26px,4.2vw,68px);pointer-events:none}
.mp__t h2{max-width:calc(100% - clamp(300px,32vw,420px) - 32px);color:#fff;font-size:clamp(30px,6vw,96px);line-height:1;text-wrap:initial}
.mp__att{position:absolute;left:var(--pad);top:14px;z-index:2;padding:3px 9px;background:rgba(25,26,70,.82);font-size:12px;color:rgba(255,255,255,.8)}
.mp__att:hover{color:#fff}
.ss__c{position:absolute;left:0;right:0;bottom:-64px;z-index:2;display:flex;justify-content:flex-end;pointer-events:none}
.ss__card{pointer-events:auto;width:clamp(300px,32vw,420px);background:var(--navy-d);color:rgba(255,255,255,.84);padding:clamp(22px,2.6vw,36px)}
.ss__card strong{display:block;font-weight:600;color:#fff}
.ss__card dl{margin-top:clamp(16px,1.8vw,24px);border-top:1px solid rgba(255,255,255,.24)}
.ss__card dl>div{display:grid;grid-template-columns:104px 1fr;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.24)}
.ss__card dt{font-size:15px}
.ss__card dd{color:#fff}
.ss__card .tlink{color:#fff;margin-top:clamp(10px,1.2vw,16px)}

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
  .desks{grid-template-columns:1fr 1fr}
  .desk{min-height:clamp(280px,34vw,360px)}
  .desk:nth-child(odd){border-left:0}
  .desk:nth-child(n+3){border-top:1px solid rgba(255,255,255,.2)}
  .quote__l{grid-column:1/6}
  .form{grid-column:6/13}
}
@media (max-width:960px){
  :root{--ah:38px}
  .phero__copy h1,.phero__side{grid-column:1/-1}
  .phero__copy{min-height:0;row-gap:0;padding-bottom:24px}
  .phero__side{margin-top:20px}
  .phero__photo{position:relative;inset:auto;height:clamp(240px,52vw,460px)}
  .desks{margin-top:calc(-1 * var(--lap))}
  .b2{display:inline}
  .b3{display:none}
  .phero__side p{max-width:52ch}
  .quote__l,.form{grid-column:1/-1}
  .quote__l{position:static}
  .quote__l .lead{max-width:44ch}
  .quote__ph{display:none}
  .sede{margin-bottom:0}
  .ss__c{position:static;display:block;max-width:none;padding:0}
  .ss__card{width:auto;padding:28px var(--pad)}
  .mp__t h2{max-width:none}
  .ftr__top{grid-template-columns:1fr 1fr 1fr}
  .ftr__brand{grid-column:1/-1}
}
@media (max-width:640px){
  :root{--hdr:68px;--ah:32px}
  body{font-size:16px}
  .hdr__logo img{height:40px}
  .hdr__act .btn{display:none}
  .phero__photo img{object-position:64% 46%}
  .desks{grid-template-columns:1fr}
  .desk{min-height:0;border-left:0}
  .desk:nth-child(n+2){border-top:1px solid rgba(255,255,255,.2)}
  .desk dl{margin-top:22px;padding-top:0}
  .form{margin-inline:calc(-1 * var(--pad));padding:28px var(--pad)}
  .fld,.fld--third{grid-column:1/-1}
  .fld--half{grid-column:span 3}
  .form__end .btn{width:100%}
  .mp{height:clamp(420px,112vw,520px)}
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

<!-- 1 · APERTURA — titolo e sottotitolo [M] -->
<section class="phero">
  <div class="phero__top">
    <div class="wrap g12 phero__copy">
      <h1 class="disp" data-in style="--i:0">{!! __('contatti.hero.title') !!}</h1>
      <div class="phero__side">
        <p data-in style="--i:1">{{ __('contatti.hero.lead') }}</p>
      </div>
    </div>
    <div class="phero__photo">
      <img src="{{ asset('img/amministrazione-telefono.webp') }}" srcset="{{ asset('img/amministrazione-telefono-900.webp') }} 900w, {{ asset('img/amministrazione-telefono.webp') }} 1800w" sizes="(max-width:900px) 100vw, 50vw" alt="{{ __('site.photos.amministrazione_telefono') }}" width="1800" height="1200" style="object-position:32% 45%" fetchpriority="high">
    </div>
  </div>

  <!-- 2 · CON CHI PARLARE — nomi delle esigenze e degli uffici [M]: la divisione in quattro uffici è una mia
       ipotesi, da confermare. Telefoni ed e-mail degli uffici non sono né in brochure né sul vecchio sito:
       i segnaposto hanno la classe «todo». -->
  <div class="wrap">
    <h2 class="vh">{{ __('contatti.offices.heading') }}</h2>
    <ul class="desks" data-in style="--i:2">
      <li class="desk">
        <h3>{{ __('contatti.offices.sales.title') }}</h3>
        <p class="desk__who">{{ __('contatti.offices.sales.who') }}</p>
        <dl>
          <div><dt>{{ __('contatti.offices.phone') }}</dt><dd><span class="todo">{{ __('contatti.offices.todo') }}</span></dd></div>
          <div><dt>{{ __('contatti.offices.email') }}</dt><dd><span class="todo">{{ __('contatti.offices.todo') }}</span></dd></div>
        </dl>
        <a class="tlink" href="#preventivo"><span>{{ __('contatti.offices.sales.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      </li>
      <li class="desk">
        <h3>{!! __('contatti.offices.tracking.title') !!}</h3>
        <p class="desk__who">{{ __('contatti.offices.tracking.who') }}</p>
        <dl>
          <div><dt>{{ __('contatti.offices.phone') }}</dt><dd><span class="todo">{{ __('contatti.offices.todo') }}</span></dd></div>
          <div><dt>{{ __('contatti.offices.email') }}</dt><dd><span class="todo">{{ __('contatti.offices.todo') }}</span></dd></div>
        </dl>
        <a class="tlink" href="https://coral.acoinformatica.it/Papagni/" target="_blank" rel="noopener"><span>{{ __('contatti.offices.tracking.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      </li>
      <li class="desk">
        <h3>{!! __('contatti.offices.warehouse.title') !!}</h3>
        <p class="desk__who">{{ __('contatti.offices.warehouse.who') }}</p>
        <dl>
          <div><dt>{{ __('contatti.offices.phone') }}</dt><dd><span class="todo">{{ __('contatti.offices.todo') }}</span></dd></div>
          <div><dt>{{ __('contatti.offices.email') }}</dt><dd><span class="todo">{{ __('contatti.offices.todo') }}</span></dd></div>
        </dl>
        <a class="tlink" href="#sede"><span>{{ __('contatti.offices.warehouse.link') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
      </li>
      <li class="desk">
        <h3>{{ __('contatti.offices.accounts.title') }}</h3>
        <p class="desk__who">{{ __('contatti.offices.accounts.who') }}</p>
        <dl>
          <div><dt>{{ __('contatti.offices.email') }}</dt><dd><a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a></dd></div>
          <div><dt>{{ __('contatti.offices.sdi') }}</dt><dd>RWB54P8</dd></div>
        </dl>
      </li>
    </ul>
  </div>
</section>

<div class="rule rule--edge" aria-hidden="true"><i></i><svg class="ar ar--navy" style="--x:6%;--k:.5"><use href="#ar"/></svg><svg class="ar ar--red" style="--x:19%;--k:1"><use href="#ar"/></svg></div>

<!-- 3 · PREVENTIVO — titolo come il pulsante del menu [home]; riga introduttiva e nomi dei gruppi [M].
     I primi campi e l'elenco dei servizi sono quelli del modulo della home; il gruppo «La spedizione» c'è solo qui. -->
<section class="sec quote" id="preventivo">
  <div class="wrap g12 quote__grid">
    <div class="quote__l rv">
      <h2 class="disp">{{ __('contatti.quote.title') }}</h2>
      <p class="lead">{{ __('contatti.quote.lead') }}</p>
      <figure class="ph quote__ph" style="--pos:60% 45%"><img loading="lazy" src="{{ asset('img/traffico-telefono.webp') }}" srcset="{{ asset('img/traffico-telefono-900.webp') }} 900w, {{ asset('img/traffico-telefono.webp') }} 1800w" sizes="(max-width:900px) 100vw, 40vw" alt="{{ __('site.photos.traffico_telefono') }}" width="1800" height="1200"></figure>
    </div>
    <form class="form rv" id="form" style="--d:.1s" method="post" action="{{ route('contact.store') }}" data-contact="preventivo" novalidate>
      @csrf
      <input type="hidden" name="locale" value="{{ site_locale() }}">
      <input type="hidden" name="form" value="preventivo">
      <div class="grp" role="group" aria-labelledby="g-chi">
        <h3 id="g-chi">{{ __('site.form.group_you') }}</h3>
        <div class="fld{{ $errors->has('nome') ? ' bad' : '' }}"><label for="f-nome">{{ __('site.form.name') }}</label><input id="f-nome" name="nome" type="text" autocomplete="name" value="{{ old('nome') }}" required><p class="err">{{ $errors->first('nome') ?: __('site.form.errors.name') }}</p></div>
        <div class="fld{{ $errors->has('azienda') ? ' bad' : '' }}"><label for="f-az">{{ __('site.form.company') }}</label><input id="f-az" name="azienda" type="text" autocomplete="organization" value="{{ old('azienda') }}">@error('azienda')<p class="err">{{ $message }}</p>@enderror</div>
        <div class="fld{{ $errors->has('email') ? ' bad' : '' }}"><label for="f-mail">{{ __('site.form.email') }}</label><input id="f-mail" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required><p class="err">{{ $errors->first('email') ?: __('site.form.errors.email') }}</p></div>
        <div class="fld{{ $errors->has('telefono') ? ' bad' : '' }}"><label for="f-tel">{{ __('site.form.phone') }}</label><input id="f-tel" name="telefono" type="tel" autocomplete="tel" value="{{ old('telefono') }}">@error('telefono')<p class="err">{{ $message }}</p>@enderror</div>
      </div>

      <div class="grp" role="group" aria-labelledby="g-sped">
        <h3 id="g-sped">{{ __('site.form.group_shipment') }}</h3>
        <div class="fld fld--full{{ $errors->has('servizio') ? ' bad' : '' }}"><label for="f-srv">{{ __('site.form.service') }}</label>
          <select id="f-srv" name="servizio">@foreach (\App\Models\ContactRequest::serviceOptions() as $value => $label)<option value="{{ $value }}" @selected(old('servizio') === $value)>{{ $label }}</option>@endforeach</select>@error('servizio')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="fld{{ $errors->has('ritiro') ? ' bad' : '' }}"><label for="f-da">{{ __('site.form.pickup') }}</label><input id="f-da" name="ritiro" type="text" value="{{ old('ritiro') }}" required><p class="err">{{ $errors->first('ritiro') ?: __('site.form.errors.pickup') }}</p></div>
        <div class="fld{{ $errors->has('consegna') ? ' bad' : '' }}"><label for="f-a">{{ __('site.form.delivery') }}</label><input id="f-a" name="consegna" type="text" value="{{ old('consegna') }}" required><p class="err">{{ $errors->first('consegna') ?: __('site.form.errors.delivery') }}</p></div>
        <div class="fld fld--full{{ $errors->has('merce') ? ' bad' : '' }}"><label for="f-merce">{{ __('site.form.goods') }}</label><input id="f-merce" name="merce" type="text" value="{{ old('merce') }}">@error('merce')<p class="err">{{ $message }}</p>@enderror</div>
        <div class="fld fld--third fld--half{{ $errors->has('quantita') ? ' bad' : '' }}"><label for="f-qta">{{ __('site.form.quantity') }}</label><input id="f-qta" name="quantita" type="text" inputmode="numeric" value="{{ old('quantita') }}">@error('quantita')<p class="err">{{ $message }}</p>@enderror</div>
        <div class="fld fld--third fld--half{{ $errors->has('peso') ? ' bad' : '' }}"><label for="f-kg">{{ __('site.form.weight') }}</label><input id="f-kg" name="peso" type="text" inputmode="decimal" value="{{ old('peso') }}">@error('peso')<p class="err">{{ $message }}</p>@enderror</div>
        <div class="fld fld--third{{ $errors->has('data') ? ' bad' : '' }}"><label for="f-data">{{ __('site.form.date') }}</label><input id="f-data" name="data" type="date" value="{{ old('data') }}">@error('data')<p class="err">{{ $message }}</p>@enderror</div>
        <div class="fld fld--full"><span class="fld__l" id="l-freq">{{ __('site.form.frequency') }}</span>
          <div class="seg" role="radiogroup" aria-labelledby="l-freq">
            <label><input type="radio" name="frequenza" value="singola" @checked(old('frequenza', 'singola') === 'singola')><span>{{ __('site.form.single') }}</span></label>
            <label><input type="radio" name="frequenza" value="ricorrente" @checked(old('frequenza') === 'ricorrente')><span>{{ __('site.form.recurring') }}</span></label>
          </div>
        </div>
        <div class="chks">
          <label class="chk"><input type="checkbox" name="adr" value="1" @checked(old('adr'))><i></i><span>{{ __('site.form.adr') }}</span></label>
          <label class="chk"><input type="checkbox" name="haccp" value="1" @checked(old('haccp'))><i></i><span>{{ __('site.form.haccp') }}</span></label>
        </div>
        <div class="fld fld--full{{ $errors->has('messaggio') ? ' bad' : '' }}"><label for="f-msg">{{ __('site.form.notes') }}</label><textarea id="f-msg" name="messaggio">{{ old('messaggio') }}</textarea>@error('messaggio')<p class="err">{{ $message }}</p>@enderror</div>
      </div>

      <div class="ok{{ $errors->has('privacy') ? ' bad' : '' }}">
        <label class="chk"><input type="checkbox" name="privacy" value="1" @checked(old('privacy')) required><i></i><span>{!! __('site.form.privacy', ['link' => '<a class="inl" href="'.e(site_url('privacy')).'" target="_blank">'.e(__('site.form.privacy_link')).'</a>']) !!}</span></label>
        <p class="err">{{ $errors->first('privacy') ?: __('site.form.errors.privacy') }}</p>
      </div>
      <div class="form__end">
        <button class="btn" type="submit">{{ __('site.form.submit') }} <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button>
        <p class="form__note" id="formNote" role="status">{{ session('contact_status') ?? $errors->first('g-recaptcha-response') }}</p>
      </div>
      @include('site.partials.recaptcha-note')
    </form>
  </div>
</section>

<!-- 4 · SEDE — titolo [M]; indirizzo e coordinate dalla pagina Contatti del vecchio sito; orari da fornire.
     La mappa è l'incorporamento di OpenStreetMap: si carica solo quando la sezione si avvicina allo schermo. -->
<section class="sede" id="sede">
  <div class="mp" id="map" data-lat="41.1972885" data-lon="16.5599123">
    <iframe title="{{ __('contatti.map.iframe_title') }}" loading="lazy" tabindex="-1"></iframe>
    <span class="mp__pin" aria-hidden="true"></span>
    <div class="wrap mp__t"><h2 class="disp">{!! __('contatti.map.title') !!}</h2></div>
    <a class="mp__att" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">© OpenStreetMap</a>
  </div>
  <div class="wrap ss__c">
    <div class="ss__card">
      <p><strong>Autotrasporti Papagni Leonardo S.r.l.</strong>Via dei Calafati, 1-1/A<br>70056 Molfetta (BA)</p>
      <dl>
        <div><dt>{{ __('contatti.map.offices') }}</dt><dd><span class="todo">{{ __('contatti.map.hours_todo') }}</span></dd></div>
        <div><dt>{{ __('contatti.map.warehouse') }}</dt><dd><span class="todo">{{ __('contatti.map.hours_todo') }}</span></dd></div>
      </dl>
      <a class="tlink" href="https://www.google.com/maps/dir/?api=1&destination=41.1972885,16.5599123" target="_blank" rel="noopener"><span>{{ __('contatti.map.directions') }}</span><svg class="ar" aria-hidden="true"><use href="#ar"/></svg></a>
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

  // frecce dei divisori: seguono lo scroll con inerzia (--k nel markup dà il passo)
  const rules = $$('.rule').map(el => ({ el, cur: 0 }));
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
  }), { threshold: .12, rootMargin: '0px 0px -8% 0px' });
  $$('.rv, .rule').forEach(el => io.observe(el));

  // mappa: l'inquadratura è calcolata sulla misura del riquadro, così la sede resta al centro (sotto il
  // punto rosso) con lo stesso zoom su ogni schermo. Si carica quando la sezione si avvicina.
  const mp = $('#map');
  new IntersectionObserver((es, o) => {
    if (!es[0].isIntersecting) return;
    o.disconnect();
    const lat = +mp.dataset.lat, lon = +mp.dataset.lon, f = $('iframe', mp);
    const deg = 360 / (256 * 2 ** 15) * .86;
    const dx = f.clientWidth * deg / 2, dy = f.clientHeight * deg * Math.cos(lat * Math.PI / 180) / 2;
    f.addEventListener('load', () => mp.classList.add('on'), { once: true });
    f.src = 'https://www.openstreetmap.org/export/embed.html?layer=mapnik&bbox=' +
      [lon - dx, lat - dy, lon + dx, lat + dy].map(v => v.toFixed(5)).join(',');
  }, { rootMargin: '700px 0px' }).observe(mp);

  // modulo: convalida e invio in site.partials.contact-form

  // colonne degli uffici: la copia bianca di ogni colonna, stesa sopra quella blu. È solo visiva: non riceve
  // fuoco né clic (quelli vanno ai link veri, che stanno sotto nella stessa posizione).
  $$('.desk').forEach(d => {
    const w = document.createElement('div');
    w.className = 'desk__w'; w.inert = true; w.setAttribute('aria-hidden', 'true');
    [...d.children].forEach(c => w.append(c.cloneNode(true)));
    d.append(w);
  });

  $('#yr').textContent = new Date().getFullYear();
})();
</script>
@include('site.partials.contact-form')
@endsection
