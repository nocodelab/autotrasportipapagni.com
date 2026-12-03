{{--
  Blocco CSS «base» delle pagine del sito (header, menu, footer, pulsanti, griglia), uguale a quello
  scritto in testa agli stili di ogni pagina. Lo usano le pagine senza stili propri completi: 404, privacy, cookie.
  Se cambia la base nelle pagine, va aggiornato anche qui.
--}}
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

