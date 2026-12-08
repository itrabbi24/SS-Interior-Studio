{{--
    3D site loader (v6). Pure HTML/CSS so it paints before any JS/CSS bundle arrives.
    A slowly turning 3D "room" box (floor, back walls, a window and a little sofa) in the CMS brand colours.
    Shows immediately on every full page load/reload (client wanted it visible; old: faded in after 250ms) and resources/js/app.js removes it once the app is ready.
--}}
<div id="site-loader" role="status" aria-label="Loading">
    <style>
        #site-loader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;background:var(--light-bg,#faf7f2);
            opacity:1;/* was: opacity:0;animation:ldIn .4s ease .25s forwards; */transition:opacity .5s ease,visibility .5s;
            --b:var(--brand-base,#1f4d47);--a:var(--accent-base,#c49a5a)}
        .dark #site-loader{background:var(--dark-bg,#0e1716)}
        #site-loader.done{opacity:0!important;visibility:hidden}
        @keyframes ldIn{to{opacity:1}}
        #site-loader .stage{perspective:900px;width:130px;height:130px;margin:0 auto}
        #site-loader .room{position:relative;width:100%;height:100%;transform-style:preserve-3d;animation:ldSpin 6s cubic-bezier(.45,0,.55,1) infinite}
        @keyframes ldSpin{0%{transform:rotateX(-24deg) rotateY(-35deg)}50%{transform:rotateX(-30deg) rotateY(-125deg)}100%{transform:rotateX(-24deg) rotateY(-395deg)}}
        #site-loader .f{position:absolute;inset:0;border-radius:6px}
        #site-loader .floor{transform:rotateX(90deg) translateZ(-65px);background:repeating-linear-gradient(90deg,color-mix(in oklab,var(--a) 75%,#fff) 0 15px,color-mix(in oklab,var(--a) 60%,#fff) 15px 16px)}
        #site-loader .back{transform:translateZ(-65px);background:var(--b);overflow:hidden}
        #site-loader .side{transform:rotateY(90deg) translateZ(-65px);background:color-mix(in oklab,var(--b) 80%,#000)}
        #site-loader .win{position:absolute;left:22%;top:18%;width:56%;height:42%;border:3px solid color-mix(in oklab,var(--a) 70%,#fff);border-radius:40px 40px 4px 4px;
            background:linear-gradient(180deg,rgba(255,255,255,.35),rgba(255,255,255,.08))}
        #site-loader .win:after{content:'';position:absolute;left:50%;top:0;bottom:0;border-left:2px solid color-mix(in oklab,var(--a) 70%,#fff)}
        #site-loader .lamp{position:absolute;left:12%;bottom:0;width:3px;height:55%;background:var(--a)}
        #site-loader .lamp:before{content:'';position:absolute;top:-12px;left:-9px;width:21px;height:12px;background:var(--a);clip-path:polygon(20% 0,80% 0,100% 100%,0 100%);
            box-shadow:0 0 18px 6px color-mix(in oklab,var(--a) 50%,transparent);animation:ldGlow 1.6s ease-in-out infinite alternate}
        @keyframes ldGlow{from{filter:brightness(.9)}to{filter:brightness(1.35)}}
        #site-loader .sofa{position:absolute;left:50%;top:50%;width:70px;height:26px;margin:-13px 0 0 -35px;background:var(--a);border-radius:8px 8px 4px 4px;
            transform:rotateX(90deg) translateZ(-52px);box-shadow:0 0 0 4px color-mix(in oklab,var(--a) 70%,#000) inset}
        #site-loader .shadow{width:110px;height:14px;margin:18px auto 0;border-radius:50%;background:radial-gradient(closest-side,rgba(0,0,0,.18),transparent);animation:ldShadow 3s ease-in-out infinite}
        @keyframes ldShadow{50%{transform:scaleX(.8);opacity:.6}}
        #site-loader .name{margin-top:22px;text-align:center;font:500 18px/1.2 'Fraunces Variable',Georgia,serif;letter-spacing:.02em;color:var(--b)}
        .dark #site-loader .name{color:#eee9df}
        #site-loader .name em{color:var(--a)}
        #site-loader .bar{width:140px;height:2px;margin:12px auto 0;border-radius:2px;background:color-mix(in oklab,var(--b) 15%,transparent);overflow:hidden}
        #site-loader .bar:after{content:'';display:block;width:40%;height:100%;border-radius:2px;background:linear-gradient(90deg,var(--b),var(--a));animation:ldBar 1.2s ease-in-out infinite}
        @keyframes ldBar{from{transform:translateX(-100%)}to{transform:translateX(250%)}}
        @media (prefers-reduced-motion:reduce){#site-loader .room,#site-loader .bar:after,#site-loader .shadow{animation:none}}
    </style>
    <div>
        <div class="stage"><div class="room">
            <div class="f floor"></div>
            <div class="f back"><span class="win"></span><span class="lamp"></span></div>
            <div class="f side"></div>
            <div class="sofa"></div>
        </div></div>
        <div class="shadow"></div>
        <p class="name">{{ $settings['general']['site_name'] ?? 'SS Interior Studio' }}</p>
        <div class="bar"></div>
    </div>
</div>
