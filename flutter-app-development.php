<?php include 'include/header.php'; ?>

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
</style>
<div class="fx">
<div class="fx-hero"><div class="container">
  <h1>Flutter <span class="ac">app development</span></h1>
  <p class="say">One codebase. Every screen.</p>
  <p class="sub">Raptor Mobile Apps designs, builds and supports apps that run on iOS, Android, web and desktop.</p>
  <a class="go" href="#consult">Book a free consultation</a>
  <div class="fx-line"><div class="fx-dev fx-lap" aria-hidden="true"><i style="width:50%"></i><div class="c"></div><div class="b"></div></div><div class="fx-dev fx-tab" aria-hidden="true"><i style="width:50%"></i><div class="c"></div><div class="b"></div></div><div class="fx-dev fx-pho" aria-hidden="true"><i style="width:50%"></i><div class="c"></div><div class="b"></div></div><div class="fx-dev fx-wat" aria-hidden="true"><div class="c"></div><div class="b"></div></div></div>
</div></div>
<section class="sec fx-build"><div class="container"><h2>Watch your app <span class="ac">take shape</span></h2><p class="intro">Scroll to follow a Flutter project from first conversation to store launch.</p><div class="row g-4 gx-lg-5"><div class="col-lg-6 order-lg-2"><div class="fx-stick" aria-hidden="true"><div class="fx-canvas"><div class="fx-float on"><div class="f0"><strong>3 goals agreed</strong><small>First release scope</small></div><div class="f1"><strong>Users mapped</strong><small>Customers and couriers</small></div></div><div class="fx-float"><div class="f0"><strong>12 screens</strong><small>Ready to click through</small></div><div class="f1"><strong>Feedback added</strong><small>Before any code</small></div></div><div class="fx-float"><div class="f0"><strong>Hot reload</strong><small>Changes in seconds</small></div><div class="f1"><strong>One codebase</strong><small>iOS and Android</small></div></div><div class="fx-float"><div class="f0"><strong>All checks passed</strong><small>Sign in to checkout</small></div><div class="f1"><strong>Real devices</strong><small>iPhone and Android</small></div></div><div class="fx-float"><div class="f0"><strong>App Store</strong><small>Submitted</small></div><div class="f1"><strong>Google Play</strong><small>Submitted</small></div></div><div class="fx-screen"><div class="m-status"><span>9:41</span><span class="bat"></span></div><div class="fx-view on"><b>Project goals</b><div class="note">Order in three taps</div><div class="note">Track the courier live</div><div class="note">Pay with saved card</div><div class="m-add">+ Add an idea</div></div><div class="fx-view"><b>My orders</b><div class="wire" style="height:150px">Map</div><div class="wire" style="height:52px">Order status</div><div class="wire" style="height:52px">Item</div><div class="wire" style="height:52px">Item</div><div class="wire" style="height:46px;margin-top:auto">Button</div></div><div class="fx-view"><b>My orders</b><div class="m-map"><svg viewBox="0 0 250 140" preserveAspectRatio="none"><path d="M0 40H250M0 100H250M60 0V140M170 0V140" stroke="#fff" stroke-width="10" fill="none"/><path d="M28 118H60V70H170V30H214" stroke="#365bed" stroke-width="5" fill="none" stroke-linecap="round"/><circle cx="28" cy="118" r="8" fill="#172b43"/><circle cx="214" cy="30" r="9" fill="#2897fc" stroke="#fff" stroke-width="4"/></svg></div><div class="m-eta"><strong>12 min</strong><span>Courier is on the way</span><u></u></div><div class="m-row "><i></i><span>Coffee beans</span><em>$18</em></div><div class="m-row "><i></i><span>Travel mug</span><em>$24</em></div><div class="ui cta">Track order</div><div class="m-nav"><i class="a"></i><i></i><i></i><i></i></div></div><div class="fx-view"><b>Test run</b><div class="m-ring"><span>24/24</span></div><div class="m-row ok"><i></i><span>Sign in</span><em>Passed</em></div><div class="m-row ok"><i></i><span>Checkout</span><em>Passed</em></div><div class="m-row ok"><i></i><span>Live tracking</span><em>Passed</em></div><div class="m-row ok"><i></i><span>Notifications</span><em>Passed</em></div></div><div class="fx-view"><div class="icon-l">A</div><b style="text-align:center">Your app</b><div class="m-center">Food &amp; drink</div><div class="ui cta" style="margin-top:0">Get</div><div class="m-shots"><i></i><i></i><i></i></div><div class="m-row ok"><i></i><span>App Store</span><em>Ready</em></div><div class="m-row ok"><i></i><span>Google Play</span><em>Ready</em></div></div></div></div></div></div><div class="col-lg-6"><ol class="fx-stage"><li class="on"><span class="n">1</span><h3>Idea</h3><p>We agree your goals, users and what the first release must do.</p><ul><li>Scope document</li><li>Release plan</li></ul></li><li class=""><span class="n">2</span><h3>Wireframe</h3><p>You click through the screens and change them before any code is written.</p><ul><li>Clickable prototype</li><li>User flows</li></ul></li><li class=""><span class="n">3</span><h3>Build</h3><p>Our team writes one Dart codebase in two-week sprints. You install each build on your own phone.</p><ul><li>A build every two weeks</li><li>Source code access</li></ul></li><li class=""><span class="n">4</span><h3>Test</h3><p>Automated tests plus hands-on checks on real iPhones and Android devices.</p><ul><li>Test report</li><li>Real-device checks</li></ul></li><li class=""><span class="n">5</span><h3>Launch</h3><p>We submit to the App Store and Google Play, then keep the app updated and supported.</p><ul><li>Store listings</li><li>Support plan</li></ul></li></ol></div></div></div></section>
<section class="sec fx-serv"><div class="container"><h2>Flutter <span class="ac">services we offer</span></h2><p class="intro">From the first conversation to updates after launch, pick the help you need or let us handle the whole project.</p><div class="bento"><article class="b1"><div class="vis" aria-hidden="true"><div class="v-chat"><span>We want customers to order in the app.</span><span class="me">Who uses it, and how often?</span><span>Mostly repeat buyers, weekly.</span><span class="me">Then we start with 1-tap reorder.</span></div></div><div class="body"><h3>Flutter App Consultation</h3><p>We study your users, goals and budget first, then recommend the feature set, architecture and release plan. You learn early whether Flutter is the right fit for your product.</p></div></article>
<article class="b2"><div class="vis" aria-hidden="true"><div class="v-ui"><div class="sw"><i></i><i></i><i></i><i></i><b>Aa</b></div><div class="scr"><u></u><u></u><em></em></div><div class="scr"><em class="t"></em><u></u><u></u><u></u></div><div class="scr"><u class="c"></u><u></u><em></em></div></div></div><div class="body"><h3>Flutter UI/UX Design</h3><p>Our designers turn user journeys into clickable prototypes, then build a consistent design system with widgets that respects iOS and Android habits.</p></div></article>
<article class="b3"><div class="vis" aria-hidden="true"><div class="v-code"><p><b>class</b> OrderScreen <b>extends</b> StatelessWidget {</p><p>  Widget build(context) =&gt; <b>Scaffold</b>(</p><p>    body: <b>OrderList</b>(),</p><p>    floatingActionButton: <b>TrackButton</b>(),</p><p>  );</p><p>}</p></div></div><div class="body"><h3>Custom Flutter App Development</h3><p>We build iOS and Android apps from one Dart codebase, with clean architecture and tested state management, so new features stay easy to add.</p></div></article>
<article class="b4"><div class="vis" aria-hidden="true"><div class="v-web"><div class="win"><div class="top"><i></i><i></i><i></i></div><u></u><div><s></s><s></s><s></s></div></div><div class="mob"><u></u><s></s><s></s></div></div></div><div class="body"><h3>Flutter Web and Desktop</h3><p>Take the same product to the browser, Windows, macOS or Linux when it makes sense, sharing business logic and UI components with your mobile apps.</p></div></article>
<article class="b5"><div class="vis" aria-hidden="true"><div class="v-move"><div>Old native or hybrid app</div><span></span><div class="to">Flutter app</div></div></div><div class="body"><h3>Migration to Flutter</h3><p>Move an ageing native or hybrid app to Flutter in planned stages. We can embed Flutter screens in your current app, so users are not forced through a risky rewrite.</p></div></article>
<article class="b6"><div class="vis" aria-hidden="true"><div class="v-test"><div><span>Unit tests</span><i></i></div><div><span>Widget tests</span><i></i></div><div><span>Integration tests</span><i></i></div><div><span>Store submission</span><i></i></div></div></div><div class="body"><h3>Testing, Launch and Support</h3><p>Unit, widget and integration tests, checks on real devices, App Store and Google Play submission, then updates as Flutter, iOS and Android change.</p></div></article>
</div></div></section>
<section class="sec fx-vs"><div class="container"><h2>One codebase <span class="ac">or two?</span></h2><p class="intro">Flip the switch to compare Flutter with building two native apps. Flutter suits many products, not all of them.</p>
<div class="fx-switch"><button type="button" data-m="f" aria-pressed="true">Flutter</button><button type="button" data-m="n" aria-pressed="false">Two native apps</button></div>
<div id="fx-f"><div class="fx-flow"><div class="fx-files"><div>main.dart<small>Written once in Dart</small></div></div><div class="fx-mid"></div><div class="fx-out"><div>iPhone and iPad<small>App Store</small></div><div>Android<small>Google Play</small></div></div></div><div class="fx-facts"><p><b>New features</b>Built once, then checked on each platform.</p><p><b>Interface</b>One design, adapted where platform habits differ.</p><p><b>Best for</b>Business apps, MVPs and marketplaces.</p></div></div>
<div id="fx-n" hidden><div class="fx-flow"><div class="fx-files"><div>App.swift<small>Written for iOS</small></div><div>MainActivity.kt<small>Written again for Android</small></div></div><div class="fx-mid"></div><div class="fx-out"><div>iPhone and iPad<small>App Store</small></div><div>Android<small>Google Play</small></div></div></div><div class="fx-facts"><p><b>New features</b>Built twice, once per platform.</p><p><b>Interface</b>Follows each platform by default.</p><p><b>Best for</b>Hardware-heavy or platform-first products.</p></div></div>
</div></section>
<section class="sec"><div class="container"><h2>Apps for <span class="ac">your industry</span></h2><div class="fx-strips"><button type="button" aria-expanded="true" style="--bg:url('/assets/images/ios/industry-ecommerce.jpg')"><div class="txt"><span>E-Commerce &amp; Retail</span><em>Storefront and marketplace apps with fast product browsing, secure checkout, order tracking and one catalogue across iOS and Android.</em></div></button><button type="button" aria-expanded="false" style="--bg:url('/assets/images/ios/industry-healthcare.jpg')"><div class="txt"><span>Digital Healthcare</span><em>Telehealth, patient portal and wellness apps with encrypted storage, role-based access and a compliance-minded architecture.</em></div></button><button type="button" aria-expanded="false" style="--bg:url('/assets/images/ios/industry-fintech.jpg')"><div class="txt"><span>FinTech &amp; Banking</span><em>Wallet and payment apps with biometric sign-in, encrypted data, clear transaction history and smooth onboarding.</em></div></button><button type="button" aria-expanded="false" style="--bg:url('/assets/images/ios/industry-logistics.jpg')"><div class="txt"><span>Delivery &amp; Logistics</span><em>Customer, driver and dispatch apps with live GPS tracking, route updates and proof of delivery.</em></div></button><button type="button" aria-expanded="false" style="--bg:url('/assets/images/ios/industry-realestate.jpg')"><div class="txt"><span>Real Estate</span><em>Listing, search and agent apps with map-based discovery, virtual tours, scheduling and lead capture.</em></div></button><button type="button" aria-expanded="false" style="--bg:url('/assets/images/ios/industry-saas.jpg')"><div class="txt"><span>Enterprise SaaS</span><em>Mobile companions for business platforms with dashboards, approvals, single sign-on and offline field tools.</em></div></button></div></div></section>
<section class="sec fx-caps"><div class="container"><h2>Beyond <span class="ac">simple screens</span></h2><div class="grid"><div><h3>Direct Native Interop</h3><p>Recent Flutter and Dart releases let Dart call native iOS and Android APIs directly, which reduces the bridging code needed for device features.</p><p>Integrations for cameras, sensors, Bluetooth devices and vendor SDKs, with custom Swift or Kotlin where the product needs it.</p></div><div><h3>On-Device and Cloud AI</h3><p>Flutter apps can use on-device machine learning for quick, private tasks and connect to cloud AI models for heavier work such as chat and summaries.</p><p>In-app assistants, document and image recognition, and recommendation features, with a clear plan for what data leaves the device.</p></div><div><h3>Real-Time and Offline First</h3><p>Local storage and background sync let users keep working when the signal drops, then update the server once the connection returns.</p><p>Field service, delivery and booking apps with live status, maps, push notifications and safe conflict handling.</p></div><div><h3>Web with WebAssembly</h3><p>Flutter can compile web builds to WebAssembly in supporting browsers, which improves performance for app-like experiences.</p><p>Dashboards, admin panels and customer portals that share models and logic with your mobile apps.</p></div></div></div></section>
<section class="sec"><div class="container"><h2>Teams that <span class="ac">trust us</span></h2><div class="fx-proof"><img src="/assets/images/clients/client-1.png" alt="Client 1"><img src="/assets/images/clients/client-2.png" alt="Client 2"><img src="/assets/images/clients/client-3.png" alt="Client 3"><img src="/assets/images/clients/client-4.png" alt="Client 4"><img src="/assets/images/clients/client-5.png" alt="Client 5"><img src="/assets/images/clients/client-6.png" alt="Client 6"></div><div class="fx-proof"><img src="/assets/images/badges/badge-1.png" alt="Award badge 1"><img src="/assets/images/badges/badge-2.png" alt="Award badge 2"><img src="/assets/images/badges/badge-3.png" alt="Award badge 3"><img src="/assets/images/badges/badge-4.png" alt="Award badge 4"></div></div></section>
<section class="sec fx-chat"><div class="container"><h2 class="mb-5">Ask us <span class="ac">about Flutter</span></h2><div class="row g-4"><div class="col-lg-5 fx-qs"><button type="button" aria-pressed="true" data-i="0">What is Flutter?</button><button type="button" aria-pressed="false" data-i="1">How long does it take to develop a Flutter app?</button><button type="button" aria-pressed="false" data-i="2">How much does Flutter app development cost?</button><button type="button" aria-pressed="false" data-i="3">Is Flutter as good as native development?</button><button type="button" aria-pressed="false" data-i="4">Should I choose Flutter or React Native?</button><button type="button" aria-pressed="false" data-i="5">Can you migrate my existing app to Flutter?</button><button type="button" aria-pressed="false" data-i="6">Can a Flutter app use native device features?</button><button type="button" aria-pressed="false" data-i="7">Do you provide support after launch?</button></div><div class="col-lg-7"><div class="fx-thread" aria-live="polite"><div class="fx-pair"><div class="q">What is Flutter?</div><div class="a"><p>Flutter is an open-source UI toolkit from Google for building mobile, web and desktop apps from a single codebase written in Dart.</p></div></div><div class="fx-pair" hidden><div class="q">How long does it take to develop a Flutter app?</div><div class="a"><p>A focused first version typically takes 3 to 5 months. The timeline depends on features, integrations and design complexity. We share a realistic range after discovery, before you commit.</p></div></div><div class="fx-pair" hidden><div class="q">How much does Flutter app development cost?</div><div class="a"><p>Cost depends on scope, design, backend work, third-party integrations and compliance needs. Share your requirements and we will send an estimate that shows what drives the price.</p></div></div><div class="fx-pair" hidden><div class="q">Is Flutter as good as native development?</div><div class="a"><p>For most business apps, Flutter delivers a fast, polished experience. Apps that lean heavily on brand-new platform features or specialised hardware may be better as native <a href="/iphone-app-development">iOS</a> or <a href="/android-app-development">Android</a> apps. We tell you which suits your case.</p></div></div><div class="fx-pair" hidden><div class="q">Should I choose Flutter or React Native?</div><div class="a"><p>Both are strong cross-platform options. The choice depends on your team, design goals and integrations. Our <a href="/blog/flutter-vs-react-native-which-framework-is-best-for-your-app">Flutter vs React Native guide</a> compares them.</p></div></div><div class="fx-pair" hidden><div class="q">Can you migrate my existing app to Flutter?</div><div class="a"><p>Yes. We review the current code first, then recommend a staged migration or a rebuild, keeping your users and data safe during the change.</p></div></div><div class="fx-pair" hidden><div class="q">Can a Flutter app use native device features?</div><div class="a"><p>Yes. Camera, location, Bluetooth, biometrics and notifications are supported through plugins or native code written in Swift and Kotlin.</p></div></div><div class="fx-pair" hidden><div class="q">Do you provide support after launch?</div><div class="a"><p>Yes. We fix bugs, update the app when Flutter, iOS or Android change, monitor performance and add improvements based on user feedback.</p></div></div></div></div></div></div></section>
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
  var strips=all('.fx-strips button');
  strips.forEach(function(b){b.addEventListener('click',function(){strips.forEach(function(x){x.setAttribute('aria-expanded',x===b)})})});
  var qs=all('.fx-qs button'),pairs=all('.fx-pair');
  qs.forEach(function(b){b.addEventListener('click',function(){qs.forEach(function(x){x.setAttribute('aria-pressed',x===b)});pairs.forEach(function(p,i){p.hidden=i!==+b.dataset.i});
    if(innerWidth<992)document.querySelector('.fx-thread').scrollIntoView({block:'nearest',behavior:'smooth'})})});
})();
</script>

<div id="consult"><?php include 'include/contactform.php'; ?></div>

<?php include 'include/footer.php'; ?>
