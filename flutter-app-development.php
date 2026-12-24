<?php $canonical = 'https://raptormobileapps.com/flutter-app-development'; include 'include/header.php'; ?>

<!-- Page: /flutter-app-development. Styles are scoped to .fx -->
<style>
.fx{--blue:#2340d6;--night:#06122e;--sun:#ffc845;--paper:#f3f5ff;--mute:#49536f;color:var(--night);background:#fff;font-family:Roboto,sans-serif;overflow-x:clip}
.fx h1,.fx h2,.fx h3{font-family:Poppins,sans-serif;color:inherit;margin:0;text-transform:none;letter-spacing:-.025em}
.fx h2{font-size:clamp(32px,5vw,68px);font-weight:700;line-height:1.05}
.fx h3{font-size:22px;font-weight:600;line-height:1.3}
.fx p{font-family:inherit;font-weight:400;font-size:17px;line-height:1.7;margin:0;color:inherit;text-align:left}
.fx .sec{padding:110px 0}
.fx :focus-visible{outline:3px solid var(--sun);outline-offset:3px}
.fx .intro{max-width:56ch;margin-top:18px;color:var(--mute)}
.fx button{font-family:inherit;cursor:pointer}

.fx-hero{background:var(--blue);color:#fff;padding:150px 0 0;text-align:center}
.fx-hero h1{font-size:clamp(44px,9.4vw,136px);font-weight:800;line-height:.94;letter-spacing:-.05em}
.fx-hero .say{font:500 clamp(20px,2.4vw,30px)/1.4 Poppins,sans-serif;color:var(--sun);text-align:center;margin-top:22px}
.fx-hero .sub{max-width:58ch;margin:12px auto 28px;text-align:center}
.fx a.go{display:inline-block;background:var(--sun);color:var(--night);padding:16px 32px;border-radius:50px;font-weight:700;text-decoration:none}
.fx-line{display:flex;justify-content:center;align-items:flex-end;margin-top:60px;gap:0}
.fx-dev{background:#fff;border:8px solid var(--night);position:relative;flex:0 0 auto;display:flex;flex-direction:column;gap:8px;padding:12px;color:var(--night);text-align:left}
.fx-dev i{display:block;height:9px;border-radius:5px;background:#dfe4f7}
.fx-dev .c{background:var(--blue);border-radius:10px;flex:1;min-height:0}
.fx-dev .b{background:var(--sun);height:20px;border-radius:20px}
.fx-lap{width:470px;height:290px;border-radius:18px 18px 0 0;border-bottom:18px solid var(--night)}
.fx-tab{width:230px;height:300px;border-radius:24px 24px 0 0;border-bottom:0;margin-left:-70px;z-index:1;box-shadow:-12px 0 30px #0003}
.fx-pho{width:136px;height:250px;border-radius:30px 30px 0 0;border-bottom:0;margin-left:-40px;z-index:2;box-shadow:-12px 0 30px #0003}
.fx-wat{width:96px;height:112px;border-radius:30px;margin:0 0 30px 24px}

.fx .fx-build{background:var(--paper);overflow:visible!important}
.fx-stage{padding:0;margin:0;list-style:none}
.fx-stage li{min-height:70vh;display:flex;flex-direction:column;justify-content:center;opacity:.35;transition:opacity .3s}
.fx-stage li.on{opacity:1}
.fx-stage h3{font-size:clamp(34px,4vw,52px);margin-bottom:14px}
.fx-stage p{max-width:44ch}
.fx-stick{position:sticky;top:110px;display:flex;justify-content:center}
.fx-screen{width:290px;height:580px;border:10px solid var(--night);border-radius:48px;background:#fff;padding:44px 18px 18px;position:relative;overflow:hidden}
.fx-screen:before{content:"";position:absolute;top:10px;left:50%;width:80px;height:20px;margin-left:-40px;border-radius:20px;background:var(--night)}
.fx-view{position:absolute;inset:48px 18px 18px;display:flex;flex-direction:column;gap:12px;opacity:0;transform:translateY(14px);transition:.35s}
.fx-view.on{opacity:1;transform:none}
.fx-view b{font:600 18px Poppins,sans-serif}
.note{padding:14px;border-radius:6px;background:var(--sun);font-size:15px}
.note:nth-child(3){background:#dbe2ff;transform:rotate(-2deg)}.note:nth-child(4){transform:rotate(2deg)}
.wire{border:2px dashed #9aa3bf;border-radius:12px;min-height:54px;display:grid;place-items:center;color:#667089;font-size:13px}
.ui{border-radius:16px;padding:14px;background:var(--paper);display:flex;justify-content:space-between;font-size:14px}
.ui.top{background:var(--blue);color:#fff;min-height:120px;align-items:flex-end}
.ui.cta{background:var(--sun);justify-content:center;font-weight:700;margin-top:auto}
.ok:after{content:"Passed";color:#0a7a4b;font-weight:700}
.icon-l{width:88px;height:88px;border-radius:22px;background:var(--blue);margin:20px auto 0;color:#fff;display:grid;place-items:center;font:700 38px Poppins,sans-serif}

.fx-serv details{border-top:2px solid var(--night)}
.fx-serv details:last-child{border-bottom:2px solid var(--night)}
.fx-serv summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:30px 0;font:700 clamp(22px,3.6vw,46px)/1.15 Poppins,sans-serif;letter-spacing:-.03em}
.fx-serv summary::-webkit-details-marker{display:none}
.fx-serv summary:after{content:"+";flex:0 0 auto;width:52px;height:52px;border-radius:50%;background:var(--paper);display:grid;place-items:center;font-weight:400;font-size:30px}
.fx-serv details[open] summary{color:var(--blue)}
.fx-serv details[open] summary:after{content:"\2212";background:var(--sun);color:var(--night)}
.fx-serv details p{max-width:64ch;padding-bottom:32px}

.fx-vs{background:var(--night);color:#fff}
.fx-vs .intro{color:#b9c3e4}
.fx-switch{display:inline-flex;margin-top:30px;padding:5px;border-radius:50px;background:#18274c}
.fx-switch button{border:0;background:none;color:#fff;padding:12px 26px;border-radius:50px;font-weight:700}
.fx-switch button[aria-pressed=true]{background:var(--sun);color:var(--night)}
.fx-flow{display:grid;grid-template-columns:1fr 90px 1fr;align-items:center;margin-top:44px}
.fx-files,.fx-out{display:flex;flex-direction:column;gap:16px}
.fx-files div{border:2px solid var(--sun);border-radius:14px;padding:24px;font:600 22px Poppins,sans-serif}
.fx-files small,.fx-out small{display:block;font:400 14px Roboto,sans-serif;opacity:.75}
.fx-out div{background:#18274c;border-radius:14px;padding:18px 24px;font:600 18px Poppins,sans-serif}
.fx-mid{height:3px;background:var(--sun)}
.fx-facts{display:grid;grid-template-columns:repeat(3,1fr);gap:30px;margin-top:40px}
.fx-facts p{border-top:1px solid #33436b;padding-top:16px}
.fx-facts b{display:block;color:var(--sun)}

.fx-strips{display:flex;gap:10px;height:480px;margin-top:48px}
.fx-strips button{flex:1;min-width:0;border:0;border-radius:22px;position:relative;overflow:hidden;background:var(--bg) center/cover;color:#fff;text-align:left;transition:flex .45s;padding:0}
.fx-strips button[aria-expanded=true]{flex:5}
.fx-strips button:before{content:"";position:absolute;inset:0;background:linear-gradient(transparent 30%,#06122ef0)}
.fx-strips span{position:absolute;bottom:26px;left:26px;font:600 20px Poppins,sans-serif;writing-mode:vertical-rl;transform:rotate(180deg);white-space:nowrap}
.fx-strips [aria-expanded=true] span{writing-mode:horizontal-tb;transform:none;bottom:auto;top:auto;position:relative;left:0;display:block;font-size:30px;white-space:normal}
.fx-strips em{display:none;font:400 16px/1.6 Roboto,sans-serif;max-width:48ch;margin-top:8px}
.fx-strips .txt{position:absolute;left:0;right:0;bottom:0}
.fx-strips [aria-expanded=true] .txt{padding:28px}
.fx-strips [aria-expanded=true] em{display:block;position:relative}

.fx-caps{background:var(--sun)}
.fx-caps .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:36px;margin-top:52px}
.fx-caps .grid>div{border-top:3px solid var(--night);padding-top:22px}
.fx-caps .grid p{font-size:15px;margin-top:12px}

.fx-proof{display:flex;flex-wrap:wrap;gap:28px;justify-content:space-between;align-items:center;margin-top:44px}
.fx-proof img{max-height:66px;max-width:140px}

.fx-chat{background:var(--paper)}
.fx-qs button{display:block;width:100%;text-align:left;border:0;background:#fff;border-radius:14px;padding:15px 20px;margin-bottom:10px;color:var(--night)}
.fx-qs button[aria-pressed=true]{background:var(--blue);color:#fff}
.fx-thread{position:sticky;top:110px;background:#fff;border-radius:28px;padding:30px;min-height:360px}
.fx-thread .q{margin-left:auto;width:fit-content;max-width:85%;background:var(--blue);color:#fff;padding:14px 20px;border-radius:22px 22px 4px 22px}
.fx-thread .a{margin-top:18px;max-width:90%;background:var(--paper);padding:18px 22px;border-radius:22px 22px 22px 4px}
.fx-thread a{color:var(--blue);text-decoration:underline}

@media(max-width:991px){.fx .sec{padding:70px 0}.fx-stick{top:66px;z-index:2;background:var(--paper);height:330px;overflow:hidden;align-items:flex-start;padding-top:8px}.fx-screen{transform:scale(.54);transform-origin:top center;flex:0 0 auto}
.fx-stage li{min-height:45vh}.fx-build .row{display:block}.fx-build .order-lg-2{display:contents}.fx-facts{grid-template-columns:1fr}.fx-caps .grid{grid-template-columns:1fr 1fr}.fx-thread{position:static;min-height:0;margin-top:20px}}
@media(max-width:767px){.fx-lap{display:none}.fx-tab{margin-left:0;width:190px;height:250px}.fx-pho{width:120px;height:220px}.fx-wat{width:76px;height:92px;margin-left:10px}
.fx-strips{flex-direction:column;height:auto}.fx-strips button,.fx-strips button[aria-expanded=true]{flex:none;height:84px}.fx-strips button[aria-expanded=true]{height:340px}.fx-strips span{writing-mode:horizontal-tb;transform:none;white-space:normal}
.fx-flow{grid-template-columns:1fr}.fx-mid{width:3px;height:40px;margin:auto}.fx-caps .grid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.fx *{transition:none!important}}
/* Site theme: GothamPro, Raptor blue gradient, navy and light grey */
.fx{--blue:#365bed;--sky:#2897fc;--night:#172b43;--sun:#2897fc;--paper:#f5f6f8;--mute:#4b5563;--grad:linear-gradient(90deg,#2897fc 0,#365bed 100%);font-family:GothamPro,sans-serif}
.fx h1,.fx h2,.fx h3,.fx p,.fx button,.fx .fx-serv summary,.fx .fx-hero .say,.fx .fx-view b,.fx .fx-files div,.fx .fx-out div,.fx .fx-strips span,.fx .fx-strips em,.fx .fx-files small,.fx .fx-out small,.fx .icon-l{font-family:GothamPro,sans-serif}
.fx h1,.fx h2{font-weight:800;letter-spacing:-1px}
.fx h2{font-size:clamp(30px,4.2vw,55px);line-height:1.2}
.fx h3{font-weight:600;letter-spacing:0}
.fx .ac{color:#365bed;background:var(--grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.fx .fx-hero{background:#001b28}
.fx .fx-hero h1{font-size:clamp(40px,7vw,100px);line-height:1.05;letter-spacing:-2px}
.fx .fx-hero .say{color:#fff;font-weight:600}
.fx .fx-hero .sub{color:#d7dbe3}
.fx a.go,.fx .fx-switch button[aria-pressed=true],.fx .ui.cta{background:var(--grad);color:#fff}
.fx a.go{border-radius:6px;font-weight:600}
.fx-dev .c,.fx-dev .b,.fx .ui.top,.fx .icon-l{background:var(--grad)}
.fx .fx-vs{background:#0a1a29}
.fx .fx-caps{background:var(--paper)}
.fx .fx-caps .grid>div{border-top-color:#365bed}
.fx .note{background:#dbe7ff}.fx .note:nth-child(3){background:#eef1f8}
.fx .fx-serv details[open] summary:after{background:var(--grad);color:#fff}
.fx .fx-facts b{color:#2897fc}.fx .fx-files small,.fx .fx-out small{margin-top:8px;line-height:1.4}
/* Build story */
.fx .fx-build{background:linear-gradient(180deg,#f5f6f8 0,#eaf0ff 100%)}
.fx-stage{position:relative;margin-top:20px!important}
.fx-stage:before,.fx-stage:after{content:"";position:absolute;left:23px;top:8vh;bottom:8vh;width:4px;border-radius:4px;background:#d5def5}
.fx-stage:after{background:var(--grad);bottom:auto;height:calc((100% - 16vh) * var(--p,0));transition:height .4s}
.fx-stage>li{position:relative;padding-left:84px;min-height:72vh;opacity:1}
.fx-stage>li>*{opacity:.35;transition:opacity .3s}
.fx-stage>li.on>*{opacity:1}
.fx .fx-stage>li>.n{position:absolute;left:0;top:50%;margin-top:-25px;width:50px;height:50px;border-radius:50%;background:#fff;border:3px solid #d5def5;display:grid;place-items:center;font-weight:800;font-size:19px;color:#4b5563;opacity:1;z-index:1}
.fx .fx-stage>li.on>.n{background:var(--grad);border-color:#fff;color:#fff;box-shadow:0 8px 24px #365bed66}
.fx-stage ul{display:flex;flex-wrap:wrap;gap:10px;list-style:none;padding:0;margin:22px 0 0}
.fx-stage ul li{background:#fff;border:1px solid #d5def5;border-radius:8px;padding:9px 14px;font-size:14px;font-weight:600;color:#172b43}
.fx-stick{top:96px}
.fx-canvas{position:relative;width:100%;height:calc(100vh - 130px);min-height:600px;max-height:720px;border-radius:32px;overflow:hidden;display:grid;place-items:center;background:radial-gradient(circle at 50% 45%,#4f8dff 0,#365bed 45%,#14266f 100%);box-shadow:0 30px 60px -30px #14266fb0}
.fx-canvas:before,.fx-canvas:after{content:"";position:absolute;border:1px solid #ffffff2e;border-radius:50%;width:460px;height:460px}
.fx-canvas:after{width:640px;height:640px;border-color:#ffffff17}
.fx-canvas .fx-screen{z-index:1;width:280px;height:570px;box-shadow:0 30px 60px #00103a80;flex:0 0 auto}
.fx-canvas .fx-view{inset:52px 14px 14px;gap:9px}
.m-status{position:absolute;top:13px;left:24px;right:22px;display:flex;justify-content:space-between;font-size:12px;font-weight:600}
.m-status .bat{width:22px;height:11px;margin-top:3px;border-radius:3px;background:var(--night)}
.fx-float{position:absolute;inset:0;z-index:2;pointer-events:none;opacity:0;transition:opacity .35s}
.fx-float.on{opacity:1}
.fx-float>div{position:absolute;background:#fff;border-radius:14px;padding:12px 16px;box-shadow:0 18px 40px #00103a59;transition:transform .45s;transform:translateY(16px)}
.fx-float.on>div{transform:none}
.fx-float strong{display:block;font-size:14px;color:#172b43}.fx-float small{display:block;font-size:12px;color:#4b5563}
.fx-float .f0{left:8px;top:40%}.fx-float .f1{right:8px;bottom:14%}.fx-float>div{max-width:126px;padding:11px 10px}.fx .fx-stage ul li{min-height:0;display:block;opacity:1}.fx .m-row.ok:after{content:none}
.m-add{border:2px dashed #c4cffb;border-radius:10px;padding:13px;text-align:center;font-size:13px;color:#365bed}
.m-map{height:140px;flex:0 0 auto;border-radius:16px;overflow:hidden;background:#dbe7ff}.m-map svg{width:100%;height:100%;display:block}
.m-eta{font-size:12px;color:#4b5563}.m-eta strong{display:block;font-size:22px;color:#172b43}.m-eta u{display:block;height:6px;margin-top:6px;border-radius:6px;background:linear-gradient(90deg,#365bed 65%,#e3e9f8 65%)}
.m-row{display:flex;align-items:center;gap:10px;background:#f5f6f8;border-radius:12px;padding:8px 10px;font-size:13px}
.m-row i{width:28px;height:28px;border-radius:8px;background:#dbe7ff;flex:0 0 auto}.m-row em{margin-left:auto;font-style:normal;font-weight:600}
.m-row.ok i{background:#d9f3e7;position:relative}.m-row.ok i:after{content:"";position:absolute;left:11px;top:7px;width:6px;height:11px;border:solid #0a7a4b;border-width:0 2px 2px 0;transform:rotate(45deg)}.m-row.ok em{color:#0a7a4b}
.m-nav{display:flex;justify-content:space-around;margin-top:auto;padding-top:8px}.m-nav i{width:18px;height:18px;border-radius:6px;background:#d5def5}.m-nav i.a{background:#365bed}
.m-ring{width:110px;height:110px;flex:0 0 auto;margin:4px auto 8px;border-radius:50%;background:conic-gradient(#0a7a4b 0 100%);display:grid;place-items:center}
.m-ring span{width:86px;height:86px;border-radius:50%;background:#fff;display:grid;place-items:center;font-weight:800}
.m-center{text-align:center;font-size:13px;color:#4b5563}
.m-shots{display:flex;gap:8px}.m-shots i{flex:1;height:96px;border-radius:10px;background:linear-gradient(160deg,#dbe7ff,#b9cbff)}
.fx-canvas .icon-l{margin-top:0;flex:0 0 auto}
@media(min-width:992px) and (max-height:760px){.fx-canvas{min-height:0;height:calc(100vh - 120px)}.fx-canvas .fx-screen{transform:scale(.82)}}
@media(max-width:991px){.fx-stick{top:66px;height:340px;padding:0;background:#eef2fd}.fx-canvas{height:330px;min-height:0;border-radius:20px;align-items:start;justify-items:center}
.fx-canvas .fx-screen{transform:scale(.52);transform-origin:top center;margin-top:16px}.fx-float{display:none}
.fx-stage>li{min-height:44vh;padding-left:64px}.fx-stage:before,.fx-stage:after{left:18px}.fx .fx-stage>li>.n{width:40px;height:40px;margin-top:-20px;font-size:16px}}
/* Services bento */
.fx .bento{display:grid;grid-template-columns:repeat(12,1fr);gap:22px;margin-top:48px}
.fx .bento article{display:flex;flex-direction:column;border-radius:24px;overflow:hidden;background:var(--paper);border:1px solid #e3e9f6;transition:transform .3s,box-shadow .3s}
.fx .bento article:hover{transform:translateY(-4px);box-shadow:0 24px 44px -24px #14266f80}
.fx .bento .b1,.fx .bento .b4{grid-column:span 5}.fx .bento .b2,.fx .bento .b3{grid-column:span 7}.fx .bento .b5,.fx .bento .b6{grid-column:span 6}
.fx .bento .vis{height:230px;padding:26px 26px 0;display:flex;align-items:center;justify-content:center;overflow:hidden}
.fx .bento .body{padding:22px 30px 30px;margin-top:auto}.fx .bento .body p{font-size:15px;margin-top:10px;color:var(--mute)}
.fx .bento .b3{background:#0a1a29;border-color:#0a1a29;color:#fff}.fx .bento .b3 .body p{color:#c6d0e4}
.fx .bento .b5{background:linear-gradient(135deg,#2897fc,#365bed 55%,#2540b8);border:0;color:#fff}.fx .bento .b5 .body p{color:#eef3ff}
.v-chat{display:flex;flex-direction:column;gap:9px;width:100%;font-size:13px}
.v-chat span{align-self:flex-start;max-width:85%;background:#fff;border-radius:16px 16px 16px 4px;padding:9px 14px;box-shadow:0 6px 16px #14266f14}
.v-chat .me{align-self:flex-end;background:var(--grad);color:#fff;border-radius:16px 16px 4px 16px}
.v-ui{display:flex;gap:16px;align-items:flex-end;height:100%}
.v-ui .sw{display:flex;flex-direction:column;gap:9px;align-self:center}.v-ui .sw i{width:30px;height:30px;border-radius:50%;background:#365bed}.v-ui .sw i:nth-child(2){background:#2897fc}.v-ui .sw i:nth-child(3){background:#172b43}.v-ui .sw i:nth-child(4){background:#dbe7ff}.v-ui .sw b{font-size:24px}
.v-ui .scr{width:112px;height:185px;border:5px solid #172b43;border-bottom:0;border-radius:20px 20px 0 0;background:#fff;padding:12px 8px;display:flex;flex-direction:column;gap:8px}
.v-ui .scr:nth-child(3){height:204px}
.v-ui u{display:block;height:24px;border-radius:7px;background:#e8eefc;flex:0 0 auto}.v-ui u.c{height:70px;background:#c4d4ff}
.v-ui em{display:block;height:26px;border-radius:8px;background:var(--grad);margin-top:auto;flex:0 0 auto}.v-ui em.t{margin:0;height:58px}
.v-code{width:100%;background:#06223a;border:1px solid #1d3d5c;border-radius:14px;padding:18px 20px;font:13px/1.9 SFMono-Regular,Consolas,monospace;white-space:pre;overflow:hidden}
.fx .v-code p{font:inherit;color:#cfe3f5}.v-code b{color:#5cb4ff;font-weight:400}
.v-web{position:relative;width:100%;max-width:330px;height:100%}
.v-web .win{position:absolute;left:0;right:40px;top:14px;bottom:0;background:#fff;border-radius:14px 14px 0 0;box-shadow:0 10px 30px #14266f26;padding:0 14px}
.v-web .top{display:flex;gap:6px;padding:11px 0}.v-web .top i{width:9px;height:9px;border-radius:50%;background:#c4cffb}
.v-web u{display:block;height:66px;border-radius:10px;background:var(--grad)}
.v-web .win>div{display:flex;gap:10px;margin-top:10px}.v-web s{flex:1;height:70px;border-radius:9px;background:#e8eefc}
.v-web .mob{position:absolute;right:0;bottom:0;width:92px;height:160px;border:5px solid #172b43;border-bottom:0;border-radius:18px 18px 0 0;background:#fff;padding:10px 7px}
.v-web .mob u{height:52px}.v-web .mob s{display:block;height:28px;margin-top:8px}
.v-move{display:flex;align-items:center;width:100%;font-weight:600;text-align:center}
.v-move div{flex:1;padding:30px 14px;border:2px dashed #ffffff80;border-radius:16px;font-size:14px}
.v-move .to{border:0;background:#fff;color:#365bed;font-size:19px;box-shadow:0 16px 34px #00103a59}
.v-move span{width:56px;height:3px;background:#fff;position:relative;flex:0 0 auto;margin:0 6px}.v-move span:after{content:"";position:absolute;right:0;top:-5px;border:solid #fff;border-width:3px 3px 0 0;width:13px;height:13px;transform:rotate(45deg)}
.v-test{width:100%;display:flex;flex-direction:column;gap:7px;padding-bottom:4px}
.v-test div{display:flex;justify-content:space-between;align-items:center;background:#fff;border-radius:12px;padding:8px 16px;font-size:14px;font-weight:600}
.v-test i{width:24px;height:24px;border-radius:50%;background:#d9f3e7;position:relative}.v-test i:after{content:"";position:absolute;left:9px;top:5px;width:6px;height:11px;border:solid #0a7a4b;border-width:0 2px 2px 0;transform:rotate(45deg)}
@media(max-width:991px){.fx .bento{grid-template-columns:1fr}.fx .bento article{grid-column:auto!important}}
@media(max-width:575px){.fx .bento .vis{padding:18px 14px 0}.fx .bento .body{padding:20px}.v-ui{gap:8px}.v-ui .sw{display:none}.v-ui .scr{width:90px}.v-code{font-size:11px;padding:14px}}
/* Capabilities hub */
.fx .fx-caps{background:radial-gradient(60% 55% at 50% 60%,#163a7a 0,#001b28 70%),#001b28;color:#fff}
.fx .fx-caps h2{text-align:center;color:#fff}
.fx .hub{display:grid;grid-template-columns:1fr 290px 1fr;grid-template-rows:1fr 1fr;column-gap:90px;row-gap:28px;margin-top:56px}
.fx .hub article{position:relative;align-self:center;padding:26px 28px;border-radius:20px;border:1px solid #ffffff1f;background:#ffffff0a;transition:border-color .25s,background .25s}
.fx .hub article:hover{border-color:#4ea2ff;background:#ffffff14}
.fx .hub h3{color:#fff}.fx .hub p{font-size:14.5px;margin-top:12px;color:#c6d3e8}
.fx .hub .h1{grid-area:1/1}.fx .hub .h2{grid-area:1/3}.fx .hub .h3{grid-area:2/1}.fx .hub .h4{grid-area:2/3}
.fx .hub article:after{content:"";position:absolute;top:50%;width:90px;height:2px;background:linear-gradient(90deg,#4ea2ff,#4ea2ff33)}
.fx .hub article:before{content:"";position:absolute;top:calc(50% - 5px);width:12px;height:12px;border-radius:50%;background:#4ea2ff;box-shadow:0 0 0 6px #4ea2ff2e;z-index:1}
.fx .hub .h1:after,.fx .hub .h3:after{left:100%}.fx .hub .h1:before,.fx .hub .h3:before{right:-6px}
.fx .hub .h2:after,.fx .hub .h4:after{right:100%;transform:scaleX(-1)}.fx .hub .h2:before,.fx .hub .h4:before{left:-6px}
.fx .hubphone{grid-area:1/2/3/3;align-self:center;background:#f5f6f8;border:9px solid #0b0f14;outline:2px solid #2b4a6e;border-radius:44px;padding:30px 13px 18px;display:flex;flex-direction:column;gap:11px;color:#172b43;box-shadow:0 40px 80px -20px #000000b3}
.fx .hubphone .z{background:#fff;border-radius:18px;padding:12px;border:2px solid transparent;transition:border-color .25s,transform .25s}
.fx .hubphone small{display:block;font-weight:600;font-size:11.5px;margin-bottom:8px}
.fx .hub:has(.h1:hover) .z1,.fx .hub:has(.h2:hover) .z2,.fx .hub:has(.h3:hover) .z3,.fx .hub:has(.h4:hover) .z4{border-color:#365bed;transform:scale(1.07)}
.z-cam{height:74px;border-radius:12px;background:#172b43;display:flex;align-items:flex-end;justify-content:center;position:relative;padding-bottom:7px}
.z-cam i{position:absolute;top:10px;width:30px;height:30px;border:2px solid #fff;border-radius:50%}
.z-cam span{font-size:10.5px;color:#7ee2b8;font-weight:600}
.z-ai{display:flex;flex-direction:column;gap:6px;font-size:11.5px}.z-ai span{background:#e8eefc;border-radius:11px;padding:6px 10px;align-self:flex-start}.z-ai span+span{align-self:flex-end;background:var(--grad);color:#fff}
.z-off{font-size:11.5px}.z-off b{display:block;height:7px;border-radius:9px;margin-top:8px;background:linear-gradient(90deg,#365bed 62%,#e8eefc 62%)}
.z-web{display:flex;align-items:flex-end;gap:7px;height:56px}.z-web i{flex:1;border-radius:5px 5px 0 0;background:var(--grad)}
@media(max-width:991px){.fx .hub{display:flex;flex-direction:column;gap:18px;margin-top:36px}.fx .hubphone{order:-1;width:min(290px,100%);margin:0 auto 12px}.fx .hub article{align-self:stretch;padding:22px}.fx .hub article:before,.fx .hub article:after{display:none}}
/* Trust */
.fx .fx-trust ul{list-style:none;margin:0;padding:0}
.fx .trust-top{display:grid;grid-template-columns:5fr 7fr;gap:56px;align-items:center}
.fx .trust-top p{margin-top:18px;font-size:16px;color:var(--mute);max-width:420px}
.fx .trust-btn{display:inline-block;margin-top:26px;padding:13px 26px;border-radius:40px;background:var(--grad);color:#fff!important;font-weight:600;font-size:14px;text-decoration:none!important}
.fx .logos{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:#e1e7f3;border:1px solid #e1e7f3;border-radius:24px;overflow:hidden}
.fx .logos li{background:#fff;height:140px;display:flex;align-items:center;justify-content:center;padding:18px;transition:background .25s}
.fx .logos li:hover{background:#f3f6ff}
.fx .logos img{width:100%;max-width:190px;height:auto}
.fx .fx-trust .awards{display:grid;grid-template-columns:repeat(4,1fr);margin-top:56px;background:#001b28;color:#fff;border-radius:24px;padding:40px 12px}
.fx .awards li{display:flex;flex-direction:column;align-items:center;text-align:center;gap:16px;padding:0 18px;border-left:1px solid #ffffff1f}
.fx .awards li:first-child{border-left:0}
.fx .awards img{width:96px;height:96px;border-radius:50%;background:#fff;box-shadow:0 0 0 6px #ffffff14}
.fx .awards strong{display:block;font-weight:600;font-size:16px}.fx .awards span{display:block;font-size:13.5px;color:#b9c8de;margin-top:5px}
@media(max-width:991px){.fx .trust-top{grid-template-columns:1fr;gap:34px}.fx .awards{grid-template-columns:1fr 1fr;row-gap:32px}.fx .awards li:nth-child(3){border-left:0}}
@media(max-width:575px){.fx .logos{grid-template-columns:1fr 1fr}.fx .logos li{height:104px;padding:12px}.fx .awards li{padding:0 8px}}
/* Industry stage */
.fx .fx-ind{padding:56px 0!important;border-bottom:1px solid #ffffff24;background:radial-gradient(55% 60% at 72% 42%,#1d4bb0 0,#0a1a29 62%,#001b28 100%);color:#fff}
.fx .fx-ind h2{color:#fff;text-align:center}
.fx .fxi{margin-top:30px}
.fx .fxi .pane{display:grid;grid-template-columns:5fr 7fr;gap:30px;align-items:center;min-height:560px}
.fx .fxi .pane[hidden]{display:none}
.fx .fxi h3{font-size:clamp(34px,4.2vw,56px);font-weight:800;line-height:1.08;color:#fff;animation:up .5s both}
.fx .fxi .info p{font-size:17px;margin-top:22px;max-width:430px;color:#c6d3e8;animation:up .5s .08s both}
.fx .fxi .info a{display:inline-block;margin-top:30px;padding:14px 28px;border-radius:40px;background:var(--grad);color:#fff!important;font-weight:600;font-size:14px;text-decoration:none!important}
.fx .fxi .scene{position:relative;height:560px}
.fx .fxi .fxr{position:absolute;left:50%;top:50%;width:450px;height:450px;margin:-225px;border:1px solid #6fb0ff40;border-radius:50%}
.fx .fxi .fxr.r2{width:600px;height:600px;margin:-300px;border-style:dashed;border-color:#6fb0ff26;animation:spin 60s linear infinite}
.fx .fxi .dev{position:absolute;left:50%;top:12px;width:272px;height:536px;margin-left:-140px;background:#f5f6f8;border:9px solid #05080d;outline:2px solid #3a5f8f;border-radius:46px;padding:26px 13px 14px;display:flex;flex-direction:column;gap:10px;overflow:hidden;color:#172b43;box-shadow:0 50px 90px -30px #000;animation:dev .6s cubic-bezier(.2,.8,.2,1) both}
.fx .fxi .dev,.fx .fxi .dev *{font-family:GothamPro,sans-serif!important}
.fx .fxi .chip{position:absolute;z-index:2;background:#fff;color:#172b43;font-weight:600;font-size:13.5px;padding:13px 18px 13px 40px;border-radius:40px;box-shadow:0 18px 40px -10px #000a;white-space:nowrap;animation:up .5s both,bob 5s ease-in-out infinite}
.fx .fxi .chip:before{content:"";position:absolute;left:14px;top:50%;width:16px;height:16px;margin-top:-8px;border-radius:50%;background:var(--grad);box-shadow:inset 0 0 0 4px #dbe7ff}
.fx .fxi .c1{left:0;top:110px}.fx .fxi .c2{right:0;top:235px;animation-delay:.1s,-1.6s}.fx .fxi .c3{left:2%;bottom:80px;animation-delay:.2s,-3s}
.u-head{display:flex;justify-content:space-between;align-items:center;font-size:19px;font-weight:800;padding:0 3px}.u-head i{font-style:normal;font-size:11px;background:#365bed;color:#fff;border-radius:20px;padding:3px 9px}
.u-banner,.u-home,.u-call{border-radius:18px;background:center/cover;flex:0 0 auto;position:relative}.u-banner{height:112px}.u-home{height:190px}.u-call{height:178px}
.u-home span,.u-call span{position:absolute;left:9px;bottom:9px;background:#000000a6;color:#fff;border-radius:20px;padding:6px 11px;font-size:10.5px}
.u-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px}.u-grid div{background:#fff;border-radius:15px;padding:8px}.u-grid s{display:block;height:64px;border-radius:10px;background:linear-gradient(135deg,#dbe7ff,#bcd0ff)}.u-grid s{display:flex!important;align-items:center;justify-content:center}.u-grid svg{width:44px;height:44px}.u-grid b{display:block;font-size:11px;margin:7px 0}.u-grid u{display:block;text-decoration:none;text-align:center;font-size:10px;background:#365bed;color:#fff;border-radius:20px;padding:5px}
.u-card{background:#fff;border-radius:17px;padding:13px}.u-card>b{font-size:12.5px;display:block}.u-card svg{width:100%;height:50px;margin-top:6px}
.u-row{display:flex;justify-content:space-between;background:#fff;border-radius:13px;padding:12px;font-size:11.5px;font-weight:600}.u-row i{font-style:normal;color:#365bed}
.u-btn{margin-top:auto;text-align:center;background:var(--grad);color:#fff;border-radius:30px;padding:13px;font-size:12.5px;font-weight:600;flex:0 0 auto}
.u-money{background:linear-gradient(135deg,#2897fc,#365bed 55%,#1d2f8f);color:#fff;border-radius:20px;padding:18px}.u-money small{display:block;font-size:11px;opacity:.85}.u-money b{display:block;font-size:30px;margin:6px 0 16px}.u-money span{font-size:11px}
.u-acts{display:flex;gap:8px}.u-acts span{flex:1;text-align:center;background:#fff;border-radius:14px;padding:12px 2px;font-size:11px;font-weight:600}
.u-bars{display:flex;align-items:flex-end;gap:7px;height:86px;margin-top:10px}.u-bars i{flex:1;border-radius:6px;background:var(--grad)}
.u-map{background:#dfe8fb;border-radius:18px;flex:0 0 auto;overflow:hidden}.u-map svg{display:block;width:100%}
.u-steps{display:flex;gap:6px;margin-top:11px}.u-steps i{flex:1;height:7px;border-radius:7px;background:#365bed}.u-steps i:last-child{background:#e1e8f8}
.u-tags{display:flex;gap:6px;margin-top:10px}.u-tags span{font-size:10.5px;background:#e8eefc;border-radius:20px;padding:5px 10px}
.u-kpis{display:grid;grid-template-columns:1fr 1fr;gap:9px}.u-kpis div{background:#fff;border-radius:16px;padding:14px}.u-kpis b{display:block;font-size:28px;color:#365bed}.u-kpis small{font-size:10.5px}
.u-donut{display:flex;align-items:center;gap:14px}.u-donut em{width:74px;height:74px;border-radius:50%;background:radial-gradient(#fff 0 55%,transparent 57%),conic-gradient(#365bed 0 72%,#e1e8f8 0)}
.fx .fxi .dock{display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-top:18px}
.fx .fxi .dock button{position:relative;height:112px;border:2px solid #ffffff1f;border-radius:18px;background:var(--bg) center/cover;overflow:hidden;cursor:pointer;padding:0;transition:transform .25s,border-color .25s}
.fx .fxi .dock button:before{content:"";position:absolute;inset:0;background:linear-gradient(#001b2840,#001b28f0)}
.fx .fxi .dock span{position:absolute;left:12px;right:8px;bottom:14px;text-align:left;font-size:12.5px;font-weight:600;line-height:1.3;color:#fff}
.fx .fxi .dock [aria-selected=true]{transform:translateY(-8px);border-color:#4ea2ff}.fx .fxi .dock [aria-selected=true]:before{background:linear-gradient(transparent,#001b28e6)}
.fx .fxi .dock i{position:absolute;left:0;bottom:0;height:4px;width:0;background:#4ea2ff}
.fx .fxi.auto .dock [aria-selected=true] i{animation:fill 6s linear forwards}.fx .fxi.auto.hold .dock i{animation-play-state:paused!important}
@keyframes fill{to{width:100%}}@keyframes up{from{opacity:0;translate:0 18px}}@keyframes dev{from{opacity:0;transform:translateY(40px) rotate(4deg)}}@keyframes spin{to{transform:rotate(360deg)}}@keyframes bob{50%{transform:translateY(-10px)}}
@media(max-width:1199px){.fx .fxi .chip{font-size:12px;padding:10px 13px 10px 34px}}
@media(max-width:991px){.fx .fxi .pane{grid-template-columns:1fr;min-height:0;text-align:center}.fx .fxi .info p{margin-inline:auto}.fx .fxi .dock{display:flex;overflow-x:auto;padding:12px 2px 4px}.fx .fxi .dock button{flex:0 0 130px;height:96px}}
@media(max-width:575px){.fx .fxi .scene{height:auto;display:flex;flex-wrap:wrap;justify-content:center;gap:8px}.fx .fxi .fxr{display:none}.fx .fxi .dev{position:relative;left:auto;top:auto;margin:0 0 12px;text-align:left;flex:0 0 280px}.fx .fxi .chip{position:static;animation:none;font-size:12px}}
@media(prefers-reduced-motion:reduce){.fx .fxi *{animation:none!important}}
/* Industry stage, light */
.fx .fx-ind{background:#fff;color:#172b43;border-bottom:0}
.fx .fx-ind h2,.fx .fxi h3{color:#172b43}
.fx .fxi .info p{color:var(--mute)}
.fx .fxi .scene{background:radial-gradient(closest-side,#d5e3ff 0,#eaf1ff 55%,#fff0 100%)}
.fx .fxi .fxr{border-color:#365bed33}.fx .fxi .fxr.r2{border-color:#365bed26}
.fx .fxi .dev{box-shadow:0 40px 70px -30px #14266f80;outline-color:#c9d6f2}
.fx .fxi .chip{box-shadow:0 16px 34px -12px #14266f4d;border:1px solid #e3e9f6}
.fx .fxi .dock button{border-color:#e1e7f3}.fx .fxi .dock [aria-selected=true]{border-color:#365bed;box-shadow:0 16px 28px -14px #14266f99}
.fx .fxi .dock i{height:5px;background:#4ea2ff}
/* Widget layers */
.fx .wx{background:#fff}
.fx .wx-wrap{display:grid;grid-template-columns:6fr 6fr;gap:40px;align-items:center;margin-top:40px}
.fx .wx-wrap>div{min-width:0}
.fx .wx-code{background:#0a1a29;border-radius:22px;padding:0 10px 16px;box-shadow:0 30px 60px #14266f2e;overflow-x:auto}
.fx .wx-top{display:flex;align-items:center;gap:7px;padding:14px 10px}.fx .wx-top i{width:11px;height:11px;border-radius:50%;background:#2f4a66}.fx .wx-top i:first-child{background:#4ea2ff}.fx .wx-top span{margin-left:10px;font-size:12.5px;color:#8ea4c4}
.fx .wx-code button,.fx .wx-code p{display:block;width:100%;text-align:left;white-space:pre-wrap;font-family:Consolas,Menlo,monospace;font-size:13.5px;line-height:1.6;color:#c6d3e8;margin:0;padding:6px 12px;border:0;border-left:3px solid transparent;background:transparent}
.fx .wx-code button{cursor:pointer;border-radius:0 10px 10px 0;transition:background .2s}.fx .wx-code button:hover{background:#ffffff0d}
.fx .wx-code button[aria-pressed=true]{background:#17344f;border-left-color:#4ea2ff;color:#fff}
.fx .wx-code b{color:#6fc1ff}.fx .wx-code u{text-decoration:none;color:#9db8ff}.fx .wx-code em{font-style:normal;color:#8fe0b0}
.fx .wx-note{margin:18px 0 0;border-left:4px solid #365bed;padding:4px 0 4px 16px;font-size:15px;color:var(--mute)}.fx .wx-note b{display:block;color:#172b43;font-size:18px}
.fx .wx-toggle{margin-top:20px;border:0;border-radius:40px;background:var(--grad);color:#fff;font-weight:600;font-size:14px;padding:13px 26px;cursor:pointer}
.wx-stage{position:relative;height:660px;display:flex;align-items:center;justify-content:center;perspective:1800px;border-radius:30px;background:radial-gradient(#c3d2f5 1.5px,transparent 1.5px) 0 0/22px 22px,linear-gradient(#f6f8ff,#eaf0ff);overflow:hidden;cursor:grab;touch-action:pan-y;user-select:none}
.wx-stage:active{cursor:grabbing}
.wx-hint{position:absolute;bottom:16px;left:0;right:0;text-align:center;font-size:12.5px;font-weight:600;color:#7b879e}
.wx-phone{--rz:-34deg;position:relative;width:240px;height:452px;transform-style:preserve-3d;transition:transform .7s cubic-bezier(.2,.7,.2,1);color:#172b43}
.wx-l{position:absolute;inset:0;border-radius:30px;border:1px solid transparent;transform-style:preserve-3d;transition:transform .9s cubic-bezier(.2,.7,.2,1),border-color .3s,background-color .3s,box-shadow .3s}
.wx-l.l0{background-color:#fff;box-shadow:0 30px 60px #14266f40}
.wx-phone.apart{transform:translate(24px,60px) rotateX(55deg) rotateZ(var(--rz))}
.wx-phone.drag{transition:none}
.wx-phone.apart .wx-l{border-color:#365bed40}
.wx-phone.apart .l3{transform:translateZ(70px)}.wx-phone.apart .l4{transform:translateZ(140px)}.wx-phone.apart .l2{transform:translateZ(190px)}.wx-phone.apart .l1{transform:translateZ(280px)}
.wx-phone .wx-l.on{border:2px solid #365bed;background-color:#365bed14;box-shadow:0 0 34px #365bed59}
.wx-phone .wx-l.l0.on{background-color:#dbe7ff}
.wx-tag{position:absolute;right:100%;margin-right:12px;top:var(--ty);white-space:nowrap;background:#172b43;color:#fff;font:600 12px Consolas,Menlo,monospace;border-radius:8px;padding:5px 10px;opacity:0;transform-origin:right center;transform:rotateZ(calc(var(--rz) * -1)) rotateX(-55deg);transition:opacity .3s}
.wx-tag:after{content:"";position:absolute;left:100%;top:50%;width:12px;height:2px;background:#172b43}
.wx-phone.apart .wx-tag{opacity:1}.wx-phone .wx-l.on .wx-tag{background:#365bed}.wx-phone .wx-l.on .wx-tag:after{background:#365bed}
.l0{--ty:86%}.l1{--ty:28px}.l2{--ty:118px}.l3{--ty:250px}.l4{--ty:calc(100% - 58px)}
.wx-l .bar{display:flex;align-items:center;gap:10px;margin:14px 12px 0;height:46px;padding:0 14px;border-radius:16px;background:#fff;font-size:14px;box-shadow:0 8px 18px #14266f26}.wx-l .bar i{width:16px;height:10px;border-top:2px solid;border-bottom:2px solid}.wx-l .bar em{margin-left:auto;width:24px;height:24px;border-radius:50%;background:var(--grad)}
.wx-l .card{position:absolute;left:12px;right:12px;top:72px;height:112px;border-radius:20px;background:var(--grad);color:#fff;padding:16px 18px;box-shadow:0 14px 28px #365bed55}.wx-l .card small{display:block;font-size:11px}.wx-l .card b{display:block;font-size:20px}.wx-l .card u{display:inline-block;text-decoration:none;background:#fff;color:#365bed;border-radius:20px;font-size:11px;font-weight:600;padding:5px 12px;margin-top:8px}
.wx-l .list{position:absolute;left:12px;right:12px;top:198px}.wx-l .list p{display:flex;gap:12px;align-items:center;background:#fff;border-radius:16px;padding:10px;margin:0 0 9px;box-shadow:0 8px 18px #14266f26}.wx-l .list i{width:42px;height:42px;border-radius:12px;background:#dbe7ff}.wx-l .list b{display:block;font-size:13px}.wx-l .list small{font-size:11px;color:#7b879e}
.wx-l .fab{position:absolute;right:16px;bottom:16px;width:54px;height:54px;border-radius:18px;background:#001b28;color:#fff;font-size:28px;display:flex;align-items:center;justify-content:center;box-shadow:0 12px 24px #0004}
/* One app, every screen */
.fx .rz{background:#f5f6f8}
.fx .rz-ctl{display:flex;flex-wrap:wrap;align-items:center;gap:22px;margin:34px 0 26px}
.fx .rz-presets{display:flex;background:#fff;border-radius:40px;padding:5px}.fx .rz-presets button{border:0;background:transparent;border-radius:30px;padding:10px 22px;font-weight:600;font-size:14px;color:#172b43;cursor:pointer}.fx .rz-presets button[aria-pressed=true]{background:var(--grad);color:#fff}
.fx .rz-slider{flex:1;min-width:200px;height:28px;position:relative;cursor:pointer;touch-action:none}.fx .rz-slider:before{content:"";position:absolute;left:0;right:0;top:11px;height:6px;border-radius:6px;background:linear-gradient(90deg,#365bed var(--p,3%),#dbe3f4 var(--p,3%))}.fx .rz-slider i{position:absolute;top:2px;left:var(--p,3%);width:24px;height:24px;margin-left:-12px;border-radius:50%;background:#fff;border:6px solid #365bed;box-shadow:0 4px 12px #14266f40}.fx .rz-ctl{padding-right:4px}.fx .rz-ctl output{font-weight:800;color:#365bed;min-width:74px}
.rz-stage{position:relative;overflow:hidden;height:540px}
.rz-frame{position:absolute;top:0;left:50%;width:340px;height:540px;transform-origin:top left;border:9px solid #001b28;border-radius:30px;background:#fff;overflow:hidden;container-type:inline-size;color:#172b43;text-align:left}
.rz-app{display:flex;flex-direction:column-reverse;height:100%}
.rz-app nav{display:flex;justify-content:space-around;border-top:1px solid #e6ebf5;padding:10px 6px;font-size:11px;font-weight:600;color:#7b879e}.rz-app nav strong{display:none}
.rz-app nav span{display:flex;flex-direction:column;align-items:center;gap:5px}.rz-app nav i{width:20px;height:20px;border-radius:7px;background:#d5ddee}.rz-app nav .on{color:#365bed}.rz-app nav .on i{background:var(--grad)}
.rz-app main{flex:1;min-width:0;min-height:0;padding:20px;overflow:hidden;background:#f7f9ff}.rz-app header{font-size:24px;font-weight:800;margin-bottom:14px}
.rz-tiles{display:grid;grid-template-columns:1fr 1fr;gap:10px}.rz-tiles div{background:#fff;border-radius:16px;padding:12px 14px}.rz-tiles div:first-child{grid-column:1/-1;background:var(--grad);color:#fff}.rz-tiles small{display:block;font-size:11px}.rz-tiles b{font-size:22px}
.rz-cols{display:grid;gap:12px;margin-top:12px}.rz-cols ul{list-style:none;margin:0;padding:0}.rz-cols li{display:flex;align-items:center;gap:10px;background:#fff;border-radius:14px;padding:10px 12px;margin-bottom:8px}.rz-cols li i{flex:0 0 32px;height:32px;border-radius:10px;background:#dbe7ff}.rz-cols li b{display:block;font-size:13px}.rz-cols li small{font-size:11px;color:#7b879e}.rz-cols li em{margin-left:auto;font-style:normal;font-size:11px;font-weight:600;background:#eef3ff;color:#365bed;border-radius:20px;padding:4px 10px}
.rz-chart{display:none;background:#fff;border-radius:16px;padding:16px}.rz-chart small{font-size:12px;font-weight:600}.rz-chart div{display:flex;align-items:flex-end;gap:10px;height:200px;margin-top:12px}.rz-chart i{flex:1;border-radius:7px 7px 0 0;background:var(--grad)}
@container (min-width:520px){.rz-app{flex-direction:row}.rz-app nav{flex-direction:column;justify-content:flex-start;gap:22px;border:0;border-right:1px solid #e6ebf5;padding:24px 14px}.rz-tiles{grid-template-columns:repeat(3,1fr)}.rz-tiles div:first-child{grid-column:auto}}
@container (min-width:800px){.rz-app nav{width:210px;gap:8px}.rz-app nav strong{display:block;font-size:19px;color:#172b43;margin-bottom:16px}.rz-app nav strong span{display:inline;color:#365bed}.rz-app nav>span{flex-direction:row;gap:12px;font-size:14px;padding:10px 12px;border-radius:12px}.rz-app nav>span.on{background:#eef3ff}.rz-cols{grid-template-columns:1fr 1fr}.rz-chart{display:block}}
.fx .rz-body{display:grid;grid-template-columns:4fr 8fr;gap:34px;align-items:center;margin-top:8px}.fx .rz-body>div{min-width:0}
.fx .rz-pane h3{font-size:clamp(22px,2.3vw,28px);animation:rzin .5s}.fx .rz-pane p{font-size:16px;line-height:1.8;margin-top:14px;color:#3d4a63}
.fx .rz-pane ul{list-style:none;padding:0;margin:20px 0 0}.fx .rz-pane li{display:flex;align-items:center;gap:12px;background:#fff;border-radius:14px;padding:13px 16px;margin-bottom:9px;font-weight:600;font-size:14.5px;color:#172b43;box-shadow:0 8px 20px #14266f12;animation:rzin .5s backwards}.fx .rz-pane li:nth-child(2){animation-delay:.08s}.fx .rz-pane li:nth-child(3){animation-delay:.16s}
.fx .rz-pane li:before{content:"";flex:0 0 10px;height:10px;border-radius:3px;background:var(--grad)}
.fx .rz-foot{font-size:13.5px;color:var(--mute);margin-top:18px}.fx .rz-foot code{color:#365bed;background:#e8eeff;border-radius:5px;padding:1px 6px}
@keyframes rzin{from{opacity:0;transform:translateY(10px)}}
.fx .rz-show{border-radius:30px;padding:30px 24px 26px;background:radial-gradient(circle at 50% 45%,#2897fc55,transparent 62%),linear-gradient(#ffffff0d 1px,transparent 1px) 0 0/34px 34px,linear-gradient(90deg,#ffffff0d 1px,transparent 1px) 0 0/34px 34px,#0a1a29;overflow:hidden}
.rz-notch{position:absolute;z-index:2;left:50%;top:6px;width:86px;height:20px;margin-left:-43px;border-radius:20px;background:#001b28;transition:all .3s}
.rz-show.n1 .rz-notch{width:9px;height:9px;margin-left:-4px;top:5px}.rz-show.n2 .rz-notch{width:7px;height:7px;margin-left:-3px;top:4px}
.rz-show.n0 .rz-frame{border-radius:44px}.rz-show.n0 .rz-app main{padding-top:36px}
.rz-show.n2 .rz-frame{border-radius:18px 18px 0 0;border-width:14px}
.rz-base{display:none;height:16px;margin:0 auto;border-radius:3px 3px 18px 18px;background:linear-gradient(#dbe3f4,#8696b5);position:relative}.rz-base:before{content:"";position:absolute;left:50%;top:0;width:90px;height:6px;margin-left:-45px;border-radius:0 0 8px 8px;background:#6b7c9e}
.rz-show.n2 .rz-base{display:block}
.fx .rz-slider{margin-bottom:18px}.fx .rz-slider span{position:absolute;top:28px;font-size:11.5px;font-weight:600;color:#7b879e;padding-left:6px;border-left:2px solid #b9c6e4;line-height:1.3}
@media(max-width:991px){.fx .rz-body{grid-template-columns:1fr;margin-top:20px}.fx .rz-show{order:-1;padding:20px 14px}.fx .wx-wrap{grid-template-columns:1fr;gap:24px}.wx-stage{height:480px}.wx-phone{zoom:.66}.fx .wx-code button,.fx .wx-code p{font-size:12px}}
@media(prefers-reduced-motion:reduce){.wx-phone,.wx-l,.fx .rz-pane h3,.fx .rz-pane li{transition:none;animation:none}}
</style>
<div class="fx">
<div class="fx-hero"><div class="container">
  <h1>Flutter <span class="ac">app development company</span></h1>
  <p class="say">One codebase. Every screen.</p>
  <p class="sub">Raptor Mobile Apps designs, builds and supports apps that run on iOS, Android, web and desktop.</p>
  <a class="go" href="#consult">Book a free consultation</a>
  <div class="fx-line"><div class="fx-dev fx-lap" aria-hidden="true"><i style="width:50%"></i><div class="c"></div><div class="b"></div></div><div class="fx-dev fx-tab" aria-hidden="true"><i style="width:50%"></i><div class="c"></div><div class="b"></div></div><div class="fx-dev fx-pho" aria-hidden="true"><i style="width:50%"></i><div class="c"></div><div class="b"></div></div><div class="fx-dev fx-wat" aria-hidden="true"><div class="c"></div><div class="b"></div></div></div>
</div></div>
<section class="sec wx"><div class="container"><h2>Take a Flutter screen <span class="ac">apart</span></h2>
<p class="intro">Every part of a Flutter app is a widget. Click a line of code to light it up, and drag the phone to turn it around.</p>
<div class="wx-wrap"><div><div class="wx-code"><div class="wx-top"><i></i><i></i><i></i><span>home_screen.dart</span></div><button type="button" data-l="0" aria-pressed="false"><b>Scaffold</b>(</button><button type="button" data-l="1" aria-pressed="false">  appBar: <b>AppBar</b>(title: <u>Text</u>(<em>'Good morning'</em>)),</button><p>  body: <u>Column</u>(children: [</p><button type="button" data-l="2" aria-pressed="false">    <b>Card</b>(child: <u>Offer</u>()),</button><button type="button" data-l="3" aria-pressed="true">    <u>Expanded</u>(child: <b>ListView</b>(children: orders)),</button><p>  ]),</p><button type="button" data-l="4" aria-pressed="false">  floatingActionButton: <b>FloatingActionButton</b>(onPressed: add),</button><p>)</p></div><p class="wx-note" hidden><b>Scaffold</b>The page frame. It gives the other widgets a place to sit.</p><p class="wx-note" hidden><b>AppBar</b>The top bar for the title, menu and account.</p><p class="wx-note" hidden><b>Card</b>A raised block that draws the eye, such as today's offer.</p><p class="wx-note"><b>ListView</b>A scrolling list. Every row inside it is a widget of its own.</p><p class="wx-note" hidden><b>FloatingActionButton</b>The main action, always within reach of a thumb.</p><button type="button" class="wx-toggle">Put it together</button></div>
<div class="wx-stage" aria-hidden="true"><span class="wx-hint">Drag to rotate</span><div class="wx-phone">
<div class="wx-l l0"><span class="wx-tag">Scaffold</span></div><div class="wx-l l1"><div class="bar"><i></i><b>Good morning</b><em></em></div><span class="wx-tag">AppBar</span></div><div class="wx-l l2"><div class="card"><small>Today only</small><b>Free delivery</b><u>Order now</u></div><span class="wx-tag">Card</span></div><div class="wx-l l3 on"><div class="list"><p><i></i><span><b>Flat white</b><small>4 min</small></span></p><p><i></i><span><b>Croissant</b><small>6 min</small></span></p><p><i></i><span><b>Cold brew</b><small>5 min</small></span></p></div><span class="wx-tag">ListView</span></div><div class="wx-l l4"><div class="fab">+</div><span class="wx-tag">FAB</span></div>
</div></div></div></div></section>
<section class="sec fx-build"><div class="container"><h2>Our Flutter app development <span class="ac">process</span></h2><p class="intro">Scroll to follow a Flutter project from first conversation to store launch.</p><div class="row g-4 gx-lg-5"><div class="col-lg-6 order-lg-2"><div class="fx-stick" aria-hidden="true"><div class="fx-canvas"><div class="fx-float on"><div class="f0"><strong>3 goals agreed</strong><small>First release scope</small></div><div class="f1"><strong>Users mapped</strong><small>Customers and couriers</small></div></div><div class="fx-float"><div class="f0"><strong>12 screens</strong><small>Ready to click through</small></div><div class="f1"><strong>Feedback added</strong><small>Before any code</small></div></div><div class="fx-float"><div class="f0"><strong>Hot reload</strong><small>Changes in seconds</small></div><div class="f1"><strong>One codebase</strong><small>iOS and Android</small></div></div><div class="fx-float"><div class="f0"><strong>All checks passed</strong><small>Sign in to checkout</small></div><div class="f1"><strong>Real devices</strong><small>iPhone and Android</small></div></div><div class="fx-float"><div class="f0"><strong>App Store</strong><small>Submitted</small></div><div class="f1"><strong>Google Play</strong><small>Submitted</small></div></div><div class="fx-screen"><div class="m-status"><span>9:41</span><span class="bat"></span></div><div class="fx-view on"><b>Project goals</b><div class="note">Order in three taps</div><div class="note">Track the courier live</div><div class="note">Pay with saved card</div><div class="m-add">+ Add an idea</div></div><div class="fx-view"><b>My orders</b><div class="wire" style="height:150px">Map</div><div class="wire" style="height:52px">Order status</div><div class="wire" style="height:52px">Item</div><div class="wire" style="height:52px">Item</div><div class="wire" style="height:46px;margin-top:auto">Button</div></div><div class="fx-view"><b>My orders</b><div class="m-map"><svg viewBox="0 0 250 140" preserveAspectRatio="none"><path d="M0 40H250M0 100H250M60 0V140M170 0V140" stroke="#fff" stroke-width="10" fill="none"/><path d="M28 118H60V70H170V30H214" stroke="#365bed" stroke-width="5" fill="none" stroke-linecap="round"/><circle cx="28" cy="118" r="8" fill="#172b43"/><circle cx="214" cy="30" r="9" fill="#2897fc" stroke="#fff" stroke-width="4"/></svg></div><div class="m-eta"><strong>12 min</strong><span>Courier is on the way</span><u></u></div><div class="m-row "><i></i><span>Coffee beans</span><em>$18</em></div><div class="m-row "><i></i><span>Travel mug</span><em>$24</em></div><div class="ui cta">Track order</div><div class="m-nav"><i class="a"></i><i></i><i></i><i></i></div></div><div class="fx-view"><b>Test run</b><div class="m-ring"><span>24/24</span></div><div class="m-row ok"><i></i><span>Sign in</span><em>Passed</em></div><div class="m-row ok"><i></i><span>Checkout</span><em>Passed</em></div><div class="m-row ok"><i></i><span>Live tracking</span><em>Passed</em></div><div class="m-row ok"><i></i><span>Notifications</span><em>Passed</em></div></div><div class="fx-view"><div class="icon-l">A</div><b style="text-align:center">Your app</b><div class="m-center">Food &amp; drink</div><div class="ui cta" style="margin-top:0">Get</div><div class="m-shots"><i></i><i></i><i></i></div><div class="m-row ok"><i></i><span>App Store</span><em>Ready</em></div><div class="m-row ok"><i></i><span>Google Play</span><em>Ready</em></div></div></div></div></div></div><div class="col-lg-6"><ol class="fx-stage"><li class="on"><span class="n">1</span><h3>Idea</h3><p>We agree your goals, users and what the first release must do.</p><ul><li>Scope document</li><li>Release plan</li></ul></li><li class=""><span class="n">2</span><h3>Wireframe</h3><p>You click through the screens and change them before any code is written.</p><ul><li>Clickable prototype</li><li>User flows</li></ul></li><li class=""><span class="n">3</span><h3>Build</h3><p>Our team writes one Dart codebase in two-week sprints. You install each build on your own phone.</p><ul><li>A build every two weeks</li><li>Source code access</li></ul></li><li class=""><span class="n">4</span><h3>Test</h3><p>Automated tests plus hands-on checks on real iPhones and Android devices.</p><ul><li>Test report</li><li>Real-device checks</li></ul></li><li class=""><span class="n">5</span><h3>Launch</h3><p>We submit to the App Store and Google Play, then keep the app updated and supported.</p><ul><li>Store listings</li><li>Support plan</li></ul></li></ol></div></div></div></section>
<section class="sec fx-serv"><div class="container"><h2>Flutter app development <span class="ac">services</span></h2><p class="intro">From the first conversation to updates after launch, pick the help you need or let us handle the whole project.</p><div class="bento"><article class="b1"><div class="vis" aria-hidden="true"><div class="v-chat"><span>We want customers to order in the app.</span><span class="me">Who uses it, and how often?</span><span>Mostly repeat buyers, weekly.</span><span class="me">Then we start with 1-tap reorder.</span></div></div><div class="body"><h3>Flutter App Consultation</h3><p>We study your users, goals and budget first, then recommend the feature set, architecture and release plan. You learn early whether Flutter is the right fit for your product.</p></div></article>
<article class="b2"><div class="vis" aria-hidden="true"><div class="v-ui"><div class="sw"><i></i><i></i><i></i><i></i><b>Aa</b></div><div class="scr"><u></u><u></u><em></em></div><div class="scr"><em class="t"></em><u></u><u></u><u></u></div><div class="scr"><u class="c"></u><u></u><em></em></div></div></div><div class="body"><h3>Flutter UI/UX Design</h3><p>Our designers turn user journeys into clickable prototypes, then build a consistent design system with widgets that respects iOS and Android habits.</p></div></article>
<article class="b3"><div class="vis" aria-hidden="true"><div class="v-code"><p><b>class</b> OrderScreen <b>extends</b> StatelessWidget {</p><p>  Widget build(context) =&gt; <b>Scaffold</b>(</p><p>    body: <b>OrderList</b>(),</p><p>    floatingActionButton: <b>TrackButton</b>(),</p><p>  );</p><p>}</p></div></div><div class="body"><h3>Custom Flutter App Development</h3><p>We build iOS and Android apps from one Dart codebase, with clean architecture and tested state management, so new features stay easy to add.</p></div></article>
<article class="b4"><div class="vis" aria-hidden="true"><div class="v-web"><div class="win"><div class="top"><i></i><i></i><i></i></div><u></u><div><s></s><s></s><s></s></div></div><div class="mob"><u></u><s></s><s></s></div></div></div><div class="body"><h3>Flutter Web and Desktop</h3><p>Take the same product to the browser, Windows, macOS or Linux when it makes sense, sharing business logic and UI components with your mobile apps.</p></div></article>
<article class="b5"><div class="vis" aria-hidden="true"><div class="v-move"><div>Old native or hybrid app</div><span></span><div class="to">Flutter app</div></div></div><div class="body"><h3>Migration to Flutter</h3><p>Move an ageing native or hybrid app to Flutter in planned stages. We can embed Flutter screens in your current app, so users are not forced through a risky rewrite.</p></div></article>
<article class="b6"><div class="vis" aria-hidden="true"><div class="v-test"><div><span>Unit tests</span><i></i></div><div><span>Widget tests</span><i></i></div><div><span>Integration tests</span><i></i></div><div><span>Store submission</span><i></i></div></div></div><div class="body"><h3>Testing, Launch and Support</h3><p>Unit, widget and integration tests, checks on real devices, App Store and Google Play submission, then updates as Flutter, iOS and Android change.</p></div></article>
</div></div></section>
<section class="sec fx-vs"><div class="container"><h2>Why one Flutter codebase <span class="ac">for iOS and Android?</span></h2><p class="intro">Flip the switch to compare Flutter with building two native apps. Flutter suits many products, not all of them.</p>
<div class="fx-switch"><button type="button" data-m="f" aria-pressed="true">Flutter</button><button type="button" data-m="n" aria-pressed="false">Two native apps</button></div>
<div id="fx-f"><div class="fx-flow"><div class="fx-files"><div>main.dart<small>Written once in Dart</small></div></div><div class="fx-mid"></div><div class="fx-out"><div>iPhone and iPad<small>App Store</small></div><div>Android<small>Google Play</small></div></div></div><div class="fx-facts"><p><b>New features</b>Built once, then checked on each platform.</p><p><b>Interface</b>One design, adapted where platform habits differ.</p><p><b>Best for</b>Business apps, MVPs and marketplaces.</p></div></div>
<div id="fx-n" hidden><div class="fx-flow"><div class="fx-files"><div>App.swift<small>Written for iOS</small></div><div>MainActivity.kt<small>Written again for Android</small></div></div><div class="fx-mid"></div><div class="fx-out"><div>iPhone and iPad<small>App Store</small></div><div>Android<small>Google Play</small></div></div></div><div class="fx-facts"><p><b>New features</b>Built twice, once per platform.</p><p><b>Interface</b>Follows each platform by default.</p><p><b>Best for</b>Hardware-heavy or platform-first products.</p></div></div>
</div></section>
<section class="sec rz"><div class="container"><h2>One app that fits <span class="ac">every screen</span></h2>
<p class="intro">Your customers hold a phone. Your staff may sit at a desk. Drag the slider and watch one Flutter app rearrange itself for both.</p>
<div class="rz-ctl"><div class="rz-presets"><button type="button" data-w="340" aria-pressed="true">Phone</button><button type="button" data-w="640" aria-pressed="false">Tablet</button><button type="button" data-w="1040" aria-pressed="false">Desktop</button></div><div class="rz-slider" role="slider" tabindex="0" aria-label="Screen width" aria-valuemin="320" aria-valuemax="1040" aria-valuenow="340"><i></i><span style="left:0">Phone</span><span style="left:27.8%">Tablet</span><span style="left:66.7%">Desktop</span></div><output>340 px</output></div>
<div class="rz-body"><div class="rz-text" aria-live="polite"><div class="rz-pane"><h3>On a phone, the thumb decides</h3><p>Screens are narrow and often used one-handed, so the app shows one thing at a time and keeps the main actions at the bottom.</p><ul><li>Bottom navigation bar</li><li>One-column lists</li><li>Large touch targets</li></ul></div><div class="rz-pane" hidden><h3>On a tablet, there is room to breathe</h3><p>The same code notices the extra width. Navigation moves to a side rail and summary cards line up in a row.</p><ul><li>Side navigation rail</li><li>Three cards across</li><li>Wider order rows</li></ul></div><div class="rz-pane" hidden><h3>On a desktop, it becomes a workspace</h3><p>Staff at a counter or in an office see the full picture: a labelled sidebar, the order list and the weekly chart together.</p><ul><li>Labelled sidebar</li><li>Two panels side by side</li><li>Charts next to the list</li></ul></div><p class="rz-foot">Flutter reads the space available, using tools such as <code>LayoutBuilder</code>, and picks the layout that fits.</p></div><div class="rz-show n0"><div class="rz-stage" aria-hidden="true"><div class="rz-frame"><i class="rz-notch"></i><div class="rz-app"><nav><strong>Cafe<span>Desk</span></strong><span class="on"><i></i>Orders</span><span><i></i>Menu</span><span><i></i>Stats</span><span><i></i>Profile</span></nav><main><header>Orders</header><div class="rz-tiles"><div><small>Orders today</small><b>128</b></div><div><small>Revenue</small><b>$2,940</b></div><div><small>Avg. time</small><b>11 min</b></div></div><div class="rz-cols"><ul><li><i></i><span><b>Order #1042</b><small>2 items</small></span><em>Ready</em></li><li><i></i><span><b>Order #1043</b><small>5 items</small></span><em>Preparing</em></li><li><i></i><span><b>Order #1044</b><small>1 item</small></span><em>New</em></li><li><i></i><span><b>Order #1045</b><small>3 items</small></span><em>New</em></li></ul><div class="rz-chart"><small>This week</small><div><i style="height:40%"></i><i style="height:62%"></i><i style="height:48%"></i><i style="height:75%"></i><i style="height:58%"></i><i style="height:92%"></i><i style="height:70%"></i></div></div></div></main></div></div></div><div class="rz-base" aria-hidden="true"></div></div></div>
</div></section>
<section class="sec fx-ind"><div class="container"><h2>Flutter apps for <span class="ac">your industry</span></h2><div class="fxi"><div class="pane" role="tabpanel" id="ind-p0" aria-labelledby="ind-t0"><div class="info"><h3>E-Commerce &amp; Retail</h3><p>Storefront and marketplace apps with fast product browsing, secure checkout, order tracking and one catalogue across iOS and Android.</p><a href="#consult">Discuss your app</a></div><div class="scene"><div class="fxr"></div><div class="fxr r2"></div><div class="dev" aria-hidden="true"><div class="u-head">Shop<i>3</i></div><div class="u-banner" style="background-image:url('/assets/images/ios/industry-ecommerce.jpg')"></div><div class="u-grid"><div><s><svg viewBox="0 0 48 48" fill="none" stroke="#365bed" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10 30V24a14 14 0 0 1 28 0v6M10 28h6v11h-6zM32 28h6v11h-6z"/></svg></s><b>Headphones</b><u>Add to cart</u></div><div><s><svg viewBox="0 0 48 48" fill="none" stroke="#365bed" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14h18v20H15zM19 14l2-8h6l2 8M19 34l2 8h6l2-8M24 20v5h4"/></svg></s><b>Smart watch</b><u>Add to cart</u></div><div><s><svg viewBox="0 0 48 48" fill="none" stroke="#365bed" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8l6 6 6-6 11 7-4 11-4-2v16H15V24l-4 2-4-11zM24 14v26"/></svg></s><b>Jacket</b><u>Add to cart</u></div><div><s><svg viewBox="0 0 48 48" fill="none" stroke="#365bed" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 15h9l3-5h10l3 5h9v23H7zM24 33a7 7 0 1 0 0-14 7 7 0 0 0 0 14z"/></svg></s><b>Camera</b><u>Add to cart</u></div></div></div><span class="chip c1">Secure checkout</span><span class="chip c2">Order tracking</span><span class="chip c3">One catalogue</span></div></div><div class="pane" role="tabpanel" id="ind-p1" aria-labelledby="ind-t1" hidden><div class="info"><h3>Digital Healthcare</h3><p>Telehealth, patient portal and wellness apps with encrypted storage, role-based access and a compliance-minded architecture.</p><a href="#consult">Discuss your app</a></div><div class="scene"><div class="fxr"></div><div class="fxr r2"></div><div class="dev" aria-hidden="true"><div class="u-head">Good morning</div><div class="u-call" style="background-image:url('/assets/images/ios/industry-healthcare.jpg')"><span>Video consult, 10:30</span></div><div class="u-card"><b>Heart rate</b><svg viewBox="0 0 200 50" fill="none" stroke="#365bed" stroke-width="2.5"><path d="M0 30H40L50 12L62 44L72 30H110L118 20L128 36L136 30H200"/></svg></div><div class="u-row">Lab report<i>Ready</i></div><div class="u-row">Medication<i>8 pm</i></div></div><span class="chip c1">Encrypted storage</span><span class="chip c2">Role-based access</span><span class="chip c3">Patient portal</span></div></div><div class="pane" role="tabpanel" id="ind-p2" aria-labelledby="ind-t2" hidden><div class="info"><h3>FinTech &amp; Banking</h3><p>Wallet and payment apps with biometric sign-in, encrypted data, clear transaction history and smooth onboarding.</p><a href="#consult">Discuss your app</a></div><div class="scene"><div class="fxr"></div><div class="fxr r2"></div><div class="dev" aria-hidden="true"><div class="u-head">Wallet</div><div class="u-money"><small>Available balance</small><b>$4,250.00</b><span>Card ending 2048</span></div><div class="u-acts"><span>Send</span><span>Request</span><span>Top up</span></div><div class="u-card"><b>Spending this week</b><div class="u-bars"><i style="height:40%"></i><i style="height:65%"></i><i style="height:35%"></i><i style="height:80%"></i><i style="height:55%"></i><i style="height:95%"></i><i style="height:60%"></i></div></div><div class="u-row">Salary<i>Received</i></div></div><span class="chip c1">Biometric sign-in</span><span class="chip c2">Encrypted data</span><span class="chip c3">Transaction history</span></div></div><div class="pane" role="tabpanel" id="ind-p3" aria-labelledby="ind-t3" hidden><div class="info"><h3>Delivery &amp; Logistics</h3><p>Customer, driver and dispatch apps with live GPS tracking, route updates and proof of delivery.</p><a href="#consult">Discuss your app</a></div><div class="scene"><div class="fxr"></div><div class="fxr r2"></div><div class="dev" aria-hidden="true"><div class="u-head">Delivery run</div><div class="u-map"><svg viewBox="0 0 220 200" fill="none"><path d="M0 60H220M0 140H220M70 0V200M160 0V200" stroke="#fff" stroke-width="10"/><path d="M30 175V140H70V60H160V30" stroke="#365bed" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="30" cy="175" r="8" fill="#0a1a29"/><circle cx="160" cy="30" r="10" fill="#365bed" stroke="#fff" stroke-width="4"/></svg></div><div class="u-card"><b>Arriving in 12 min</b><div class="u-steps"><i></i><i></i><i></i></div></div><div class="u-btn">Track driver</div></div><span class="chip c1">Live GPS tracking</span><span class="chip c2">Route updates</span><span class="chip c3">Proof of delivery</span></div></div><div class="pane" role="tabpanel" id="ind-p4" aria-labelledby="ind-t4" hidden><div class="info"><h3>Real Estate</h3><p>Listing, search and agent apps with map-based discovery, virtual tours, scheduling and lead capture.</p><a href="#consult">Discuss your app</a></div><div class="scene"><div class="fxr"></div><div class="fxr r2"></div><div class="dev" aria-hidden="true"><div class="u-head">Near you</div><div class="u-home" style="background-image:url('/assets/images/ios/industry-realestate.jpg')"><span>Virtual tour</span></div><div class="u-card"><b>Family house</b><div class="u-tags"><span>3 bed</span><span>2 bath</span><span>Garden</span></div></div><div class="u-row">2 bed apartment<i>On map</i></div><div class="u-btn">Book a viewing</div></div><span class="chip c1">Map-based search</span><span class="chip c2">Virtual tours</span><span class="chip c3">Lead capture</span></div></div><div class="pane" role="tabpanel" id="ind-p5" aria-labelledby="ind-t5" hidden><div class="info"><h3>Enterprise SaaS</h3><p>Mobile companions for business platforms with dashboards, approvals, single sign-on and offline field tools.</p><a href="#consult">Discuss your app</a></div><div class="scene"><div class="fxr"></div><div class="fxr r2"></div><div class="dev" aria-hidden="true"><div class="u-head">Dashboard</div><div class="u-kpis"><div><b>24</b><small>Open tasks</small></div><div><b>7</b><small>Approvals</small></div></div><div class="u-card u-donut"><em></em><b>Sprint progress</b></div><div class="u-row">Leave request<i>Review</i></div><div class="u-row">Purchase order<i>Review</i></div><div class="u-btn">Approve</div></div><span class="chip c1">Single sign-on</span><span class="chip c2">Approvals</span><span class="chip c3">Offline field tools</span></div></div><div class="dock" role="tablist" aria-label="Industries"><button type="button" role="tab" id="ind-t0" aria-controls="ind-p0" aria-selected="true" tabindex="0" style="--bg:url('/assets/images/ios/industry-ecommerce.jpg')"><span>E-Commerce &amp; Retail</span><i></i></button><button type="button" role="tab" id="ind-t1" aria-controls="ind-p1" aria-selected="false" tabindex="-1" style="--bg:url('/assets/images/ios/industry-healthcare.jpg')"><span>Digital Healthcare</span><i></i></button><button type="button" role="tab" id="ind-t2" aria-controls="ind-p2" aria-selected="false" tabindex="-1" style="--bg:url('/assets/images/ios/industry-fintech.jpg')"><span>FinTech &amp; Banking</span><i></i></button><button type="button" role="tab" id="ind-t3" aria-controls="ind-p3" aria-selected="false" tabindex="-1" style="--bg:url('/assets/images/ios/industry-logistics.jpg')"><span>Delivery &amp; Logistics</span><i></i></button><button type="button" role="tab" id="ind-t4" aria-controls="ind-p4" aria-selected="false" tabindex="-1" style="--bg:url('/assets/images/ios/industry-realestate.jpg')"><span>Real Estate</span><i></i></button><button type="button" role="tab" id="ind-t5" aria-controls="ind-p5" aria-selected="false" tabindex="-1" style="--bg:url('/assets/images/ios/industry-saas.jpg')"><span>Enterprise SaaS</span><i></i></button></div></div></div></section>
<section class="sec fx-caps"><div class="container"><h2>Advanced Flutter <span class="ac">app features</span></h2><div class="hub"><article class="h1"><h3>Direct Native Interop</h3><p>Recent Flutter and Dart releases let Dart call native iOS and Android APIs directly, which reduces the bridging code needed for device features.</p><p>Integrations for cameras, sensors, Bluetooth devices and vendor SDKs, with custom Swift or Kotlin where the product needs it.</p></article>
<article class="h2"><h3>On-Device and Cloud AI</h3><p>Flutter apps can use on-device machine learning for quick, private tasks and connect to cloud AI models for heavier work such as chat and summaries.</p><p>In-app assistants, document and image recognition, and recommendation features, with a clear plan for what data leaves the device.</p></article>
<article class="h3"><h3>Real-Time and Offline First</h3><p>Local storage and background sync let users keep working when the signal drops, then update the server once the connection returns.</p><p>Field service, delivery and booking apps with live status, maps, push notifications and safe conflict handling.</p></article>
<article class="h4"><h3>Web with WebAssembly</h3><p>Flutter can compile web builds to WebAssembly in supporting browsers, which improves performance for app-like experiences.</p><p>Dashboards, admin panels and customer portals that share models and logic with your mobile apps.</p></article>
<div class="hubphone" aria-hidden="true"><div class="z z1"><small>Camera and Bluetooth</small><div class="z-cam"><i></i><span>Sensor connected</span></div></div><div class="z z2"><small>Assistant</small><div class="z-ai"><span>Summarise today's jobs</span><span>3 visits, 1 is urgent.</span></div></div><div class="z z3"><small>Offline, saved on device</small><div class="z-off"><span>2 changes waiting to sync</span><b></b></div></div><div class="z z4"><small>Web dashboard</small><div class="z-web"><i style="height:45%"></i><i style="height:70%"></i><i style="height:55%"></i><i style="height:90%"></i><i style="height:75%"></i><i style="height:100%"></i></div></div></div></div></div></section>
<section class="sec fx-trust"><div class="container"><div class="trust-top"><div><h2>Teams that <span class="ac">trust us</span></h2><p>Product, operations and healthcare teams have brought their software projects to Raptor.</p><a class="trust-btn" href="#consult">Talk to our team</a></div><ul class="logos"><li><img src="/assets/images/clients/client-1.png" alt="Rehkempers" width="205" height="70" loading="lazy"></li><li><img src="/assets/images/clients/client-2.png" alt="Kinder Morgan" width="205" height="70" loading="lazy"></li><li><img src="/assets/images/clients/client-3.png" alt="UTMB" width="205" height="70" loading="lazy"></li><li><img src="/assets/images/clients/client-4.png" alt="CAMH" width="205" height="70" loading="lazy"></li><li><img src="/assets/images/clients/client-5.png" alt="Client 5" width="205" height="70" loading="lazy"></li><li><img src="/assets/images/clients/client-6.png" alt="Waste Connections" width="205" height="70" loading="lazy"></li></ul></div><ul class="awards"><li><img src="/assets/images/badges/badge-1.png" alt="" width="96" height="96" loading="lazy"><div><strong>Timmy Awards</strong><span>Best Tech Startup, winner</span></div></li><li><img src="/assets/images/badges/badge-2.png" alt="" width="96" height="96" loading="lazy"><div><strong>Inc. Regionals</strong><span>Southwest</span></div></li><li><img src="/assets/images/badges/badge-3.png" alt="" width="96" height="96" loading="lazy"><div><strong>SoftwareWorld</strong><span>Top rated software development company</span></div></li><li><img src="/assets/images/badges/badge-4.png" alt="" width="96" height="96" loading="lazy"><div><strong>Forbes</strong><span>America's Best Startup Employers</span></div></li></ul></div></section>
<section class="sec fx-chat"><div class="container"><h2 class="mb-5">Flutter app development <span class="ac">FAQs</span></h2><div class="row g-4"><div class="col-lg-5 fx-qs"><button type="button" aria-pressed="true" data-i="0">What is Flutter?</button><button type="button" aria-pressed="false" data-i="1">How long does it take to develop a Flutter app?</button><button type="button" aria-pressed="false" data-i="2">How much does Flutter app development cost?</button><button type="button" aria-pressed="false" data-i="3">Is Flutter as good as native development?</button><button type="button" aria-pressed="false" data-i="4">Should I choose Flutter or React Native?</button><button type="button" aria-pressed="false" data-i="5">Can you migrate my existing app to Flutter?</button><button type="button" aria-pressed="false" data-i="6">Can a Flutter app use native device features?</button><button type="button" aria-pressed="false" data-i="7">Do you provide support after launch?</button></div><div class="col-lg-7"><div class="fx-thread" aria-live="polite"><div class="fx-pair"><div class="q">What is Flutter?</div><div class="a"><p>Flutter is an open-source UI toolkit from Google for building mobile, web and desktop apps from a single codebase written in Dart.</p></div></div><div class="fx-pair" hidden><div class="q">How long does it take to develop a Flutter app?</div><div class="a"><p>A focused first version typically takes 3 to 5 months. The timeline depends on features, integrations and design complexity. We share a realistic range after discovery, before you commit.</p></div></div><div class="fx-pair" hidden><div class="q">How much does Flutter app development cost?</div><div class="a"><p>Cost depends on scope, design, backend work, third-party integrations and compliance needs. Share your requirements and we will send an estimate that shows what drives the price.</p></div></div><div class="fx-pair" hidden><div class="q">Is Flutter as good as native development?</div><div class="a"><p>For most business apps, Flutter delivers a fast, polished experience. Apps that lean heavily on brand-new platform features or specialised hardware may be better as native <a href="/iphone-app-development">iOS</a> or <a href="/android-app-development">Android</a> apps. We tell you which suits your case.</p></div></div><div class="fx-pair" hidden><div class="q">Should I choose Flutter or React Native?</div><div class="a"><p>Both are strong cross-platform options. The choice depends on your team, design goals and integrations. Our <a href="/blog/flutter-vs-react-native-which-framework-is-best-for-your-app">Flutter vs React Native guide</a> compares them.</p></div></div><div class="fx-pair" hidden><div class="q">Can you migrate my existing app to Flutter?</div><div class="a"><p>Yes. We review the current code first, then recommend a staged migration or a rebuild, keeping your users and data safe during the change.</p></div></div><div class="fx-pair" hidden><div class="q">Can a Flutter app use native device features?</div><div class="a"><p>Yes. Camera, location, Bluetooth, biometrics and notifications are supported through plugins or native code written in Swift and Kotlin.</p></div></div><div class="fx-pair" hidden><div class="q">Do you provide support after launch?</div><div class="a"><p>Yes. We fix bugs, update the app when Flutter, iOS or Android change, monitor performance and add improvements based on user feedback.</p></div></div></div></div></div></div></section>
</div>
<script>
(function(){
  function all(s){return Array.prototype.slice.call(document.querySelectorAll(s))}
  var steps=all('.fx-stage>li'),floats=all('.fx-float'),rail=document.querySelector('.fx-stage'),views=all('.fx-view'),tick=false;
  function sync(){tick=false;var mid=innerHeight*(innerWidth<992?.75:.5),best=0,dist=1e9;
    steps.forEach(function(li,i){var r=li.getBoundingClientRect(),x=Math.abs(r.top+r.height/2-mid);if(x<dist){dist=x;best=i}});
    steps.forEach(function(li,i){li.classList.toggle('on',i===best)});views.forEach(function(v,i){v.classList.toggle('on',i===best)});floats.forEach(function(f,i){f.classList.toggle('on',i===best)});rail.style.setProperty('--p',best/(steps.length-1));}
  addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(sync)}},{passive:true});sync();
  var sw=all('.fx-switch button');
  sw.forEach(function(b){b.addEventListener('click',function(){sw.forEach(function(x){x.setAttribute('aria-pressed',x===b)});document.getElementById('fx-f').hidden=b.dataset.m!=='f';document.getElementById('fx-n').hidden=b.dataset.m!=='n'})});
  var tabs=all('.fx .fxi [role=tab]');
  function pick(n){tabs.forEach(function(t,i){t.setAttribute('aria-selected',i===n);t.tabIndex=i===n?0:-1;document.getElementById('ind-p'+i).hidden=i!==n})}
  tabs.forEach(function(t,i){t.addEventListener('click',function(){pick(i)});t.addEventListener('keydown',function(e){
    var d={ArrowDown:1,ArrowRight:1,ArrowUp:-1,ArrowLeft:-1}[e.key];if(!d)return;e.preventDefault();var n=(i+d+tabs.length)%tabs.length;pick(n);tabs[n].focus()})});
  var box=document.querySelector('.fx .fxi');
  if(box&&!window.matchMedia('(prefers-reduced-motion:reduce)').matches){
    var dock=box.querySelector('.dock');
    box.addEventListener('animationend',function(e){if(e.animationName!=='fill')return;var n=tabs.findIndex(function(t){return t.getAttribute('aria-selected')==='true'});n=(n+1)%tabs.length;pick(n);dock.scrollTo({left:tabs[n].offsetLeft-dock.offsetLeft-20,behavior:'smooth'})});
    function stop(){box.classList.remove('auto')}
    dock.addEventListener('click',stop);dock.addEventListener('keydown',stop);
    box.addEventListener('mouseenter',function(){box.classList.add('hold')});box.addEventListener('mouseleave',function(){box.classList.remove('hold')});
    new IntersectionObserver(function(en,o){if(en[0].isIntersecting){box.classList.add('auto');o.disconnect()}},{threshold:.4}).observe(box);
  }
  var strips=all('.fx-strips button');
  strips.forEach(function(b){b.addEventListener('click',function(){strips.forEach(function(x){x.setAttribute('aria-expanded',x===b)})})});
  var qs=all('.fx-qs button'),pairs=all('.fx-pair');
  qs.forEach(function(b){b.addEventListener('click',function(){qs.forEach(function(x){x.setAttribute('aria-pressed',x===b)});pairs.forEach(function(p,i){p.hidden=i!==+b.dataset.i});
    if(innerWidth<992)document.querySelector('.fx-thread').scrollIntoView({block:'nearest',behavior:'smooth'})})});
})();
</script>

<div id="consult"><?php include 'include/contactform.php'; ?></div>

<script>
(function(){
  function all(s){return Array.prototype.slice.call(document.querySelectorAll(s))}
  var phone=document.querySelector('.wx-phone'),tg=document.querySelector('.wx-toggle'),bs=all('.wx-code button'),ls=all('.wx-l'),notes=all('.wx-note');
  function apart(v){phone.classList.toggle('apart',v);tg.textContent=v?'Put it together':'Take it apart'}
  bs.forEach(function(b){b.addEventListener('click',function(){bs.forEach(function(x){x.setAttribute('aria-pressed',x===b)});var n=+b.dataset.l;ls.forEach(function(l,i){l.classList.toggle('on',i===n)});notes.forEach(function(p,i){p.hidden=i!==n});apart(true)})});
  tg.addEventListener('click',function(){apart(!phone.classList.contains('apart'))});
  if('IntersectionObserver' in window){new IntersectionObserver(function(e,o){if(e[0].isIntersecting){setTimeout(function(){apart(true)},350);o.disconnect()}},{threshold:.45}).observe(document.querySelector('.wx-stage'))}else apart(true);
  var wst=document.querySelector('.wx-stage'),from=null,rz=-34;
  wst.addEventListener('pointerdown',function(e){from={x:e.clientX,r:rz};wst.setPointerCapture(e.pointerId);phone.classList.add('drag');apart(true)});
  wst.addEventListener('pointermove',function(e){if(!from)return;rz=Math.max(-62,Math.min(-8,from.r+(e.clientX-from.x)*.25));phone.style.setProperty('--rz',rz+'deg')});
  ['pointerup','pointercancel'].forEach(function(t){wst.addEventListener(t,function(){from=null;phone.classList.remove('drag')})});
  var st=document.querySelector('.rz-stage'),fr=st.firstElementChild,r=document.querySelector('.rz-slider'),val=340,out=document.querySelector('.rz-ctl output'),pre=all('.rz-presets button');
  function size(){var w=Math.round(val),k=Math.min(1,st.clientWidth/w);fr.style.width=w+'px';fr.style.transform='scale('+k+') translateX(-50%)';st.style.height=540*k+'px';out.textContent=w+' px';r.setAttribute('aria-valuenow',w);r.style.setProperty('--p',(w-320)/720*100+'%');
    var n=w<520?0:w<800?1:2;pre.forEach(function(b,i){b.setAttribute('aria-pressed',i===n)});
    var show=document.querySelector('.rz-show');if(!show.classList.contains('n'+n)){show.className='rz-show n'+n;all('.rz-pane').forEach(function(p,i){p.hidden=i!==n})}
    document.querySelector('.rz-base').style.width=Math.min(show.clientWidth-(innerWidth<992?28:48),w*k+44)+'px'}
  function set(v){val=Math.max(320,Math.min(1040,v));size()}
  function drag(e){var b=r.getBoundingClientRect();set(320+(e.clientX-b.left)/b.width*720)}
  r.addEventListener('pointerdown',function(e){r.setPointerCapture(e.pointerId);drag(e)});
  r.addEventListener('pointermove',function(e){if(r.hasPointerCapture(e.pointerId))drag(e)});
  r.addEventListener('keydown',function(e){var d={ArrowRight:20,ArrowUp:20,ArrowLeft:-20,ArrowDown:-20,Home:-720,End:720}[e.key];if(!d)return;e.preventDefault();set(val+d)});
  addEventListener('resize',size);
  pre.forEach(function(b){b.addEventListener('click',function(){var from=val,to=+b.dataset.w,t0=null;
    if(matchMedia('(prefers-reduced-motion:reduce)').matches){set(to);return}
    requestAnimationFrame(function step(t){t0=t0||t;var p=Math.min(1,(t-t0)/600);set(from+(to-from)*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(step)})})});
  size();
})();
</script>
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "Service",
   "@id": "https://raptormobileapps.com/flutter-app-development#service",
   "name": "Flutter app development",
   "serviceType": "Flutter app development",
   "url": "https://raptormobileapps.com/flutter-app-development",
   "description": "Flutter app development services for iOS, Android and web from one codebase.",
   "provider": {
    "@type": "Organization",
    "name": "Raptor Mobile Apps",
    "url": "https://raptormobileapps.com/"
   }
  },
  {
   "@type": "BreadcrumbList",
   "itemListElement": [
    {
     "@type": "ListItem",
     "position": 1,
     "name": "Home",
     "item": "https://raptormobileapps.com/"
    },
    {
     "@type": "ListItem",
     "position": 2,
     "name": "Flutter App Development",
     "item": "https://raptormobileapps.com/flutter-app-development"
    }
   ]
  }
 ]
}
</script>
<?php include 'include/footer.php'; ?>
