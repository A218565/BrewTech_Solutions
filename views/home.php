<?php
ob_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Caffinity</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body { width: 100%; min-height: 100%; overflow-x: hidden; background-color: #1c2a48; }
.main-wrapper { position: relative; width: 100%; min-height: 100vh; overflow: hidden; z-index: 1; }

/* ---------- Navbar ---------- */
.navbar { position: absolute; top: 0; right: 0; left: 0; display: flex; justify-content: flex-end; align-items: center; padding: 20px 30px; z-index: 20; }
.navbar h5 { font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 600; color: #182f58; }

/* ---------- Hero ---------- */
.hero { position: relative; width: 100%; height: 800px; overflow: hidden;
  background: radial-gradient(circle at 20% 15%, #ffffff 0%, #fffdf1 45%, #f6efd2 100%); }
.diagonal-stripe { position: absolute; width: 2700px; height: 150px; background: linear-gradient(90deg, #182f58, #243f73, #182f58);
  top: 53%; left: 50%; transform: translate(-50%, -50%) rotate(-8deg); z-index: 1; pointer-events: none; box-shadow: 0 12px 30px rgba(24,47,88,.25); }
.checkerboard { position: absolute; bottom: 0; left: 0; width: 100%; height: 85px; background-color: #fffdf1;
  background-image: repeating-conic-gradient(#061536 0% 25%, #fffdf1 0% 50%); background-size: 70px 70px; z-index: 2; animation: slide 6s linear infinite; }
@keyframes slide { to { background-position: 70px 0; } }

@font-face { font-family: 'Tomo Acuario'; src: url('FontsFree-Net-tomo-acuario-regular.ttf') format('truetype'); font-weight: normal; font-style: normal; }
.from-bean, .to-cup { position: absolute; font-family: 'Tomo Acuario', sans-serif; font-weight: normal; line-height: 1; color: #061536;
  -webkit-text-stroke: 30px #ffffff; paint-order: stroke fill; text-shadow: 0 10px 0 rgba(6,21,54,.08); }
.from-bean { top: 45px; left: 100px; font-size: 120px; z-index: 3; animation: pop .9s cubic-bezier(.34,1.56,.64,1) both; }
.to-cup { right: 60px; bottom: 200px; font-size: 134px; z-index: 4; text-align: right; animation: pop .9s .25s cubic-bezier(.34,1.56,.64,1) both; }
@keyframes pop { from { opacity: 0; transform: translateY(30px) scale(.9); } to { opacity: 1; transform: none; } }
.caption { position: absolute; right: 170px; bottom: 85px; font-family: 'Tomo Acuario', sans-serif; font-size: 25px; line-height: 1;
  color: #061536; -webkit-text-stroke: 4px #fffdf1; paint-order: stroke fill; z-index: 3; }

/* Fixed-size stage: scaled by JS so everything keeps its place when zooming/resizing */
.hero-stage { position: absolute; top: 0; left: 0; width: 1440px; height: 800px; transform-origin: top left; }

/* Hero button */
.hero-cta { position: absolute; left: 100px; bottom: 130px; z-index: 12; text-decoration: none; font-family: 'Poppins', sans-serif; font-weight: 600;
  font-size: 16px; color: #fff; background: #1c2a48; padding: 16px 32px; border-radius: 40px; box-shadow: 0 10px 0 #061536, 0 18px 24px rgba(0,0,0,.25);
  transition: transform .15s ease, box-shadow .15s ease; animation: wiggle 2.8s ease-in-out infinite; }
.hero-cta:hover { transform: translateY(4px); box-shadow: 0 6px 0 #061536, 0 12px 18px rgba(0,0,0,.25); }
@keyframes wiggle { 0%,90%,100% { rotate: 0deg; } 93% { rotate: -3deg; } 96% { rotate: 3deg; } }

/* Beans */
.css-bean { position: absolute; width: 36px; height: 52px; background: radial-gradient(circle at 35% 35%, #6f4e37, #2b1810);
  border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%; box-shadow: 3px 5px 8px rgba(0,0,0,.3); pointer-events: none; z-index: 10;
  animation: bob 4s ease-in-out infinite; }
.css-bean::after { content: ''; position: absolute; top: 10%; left: 45%; width: 3px; height: 80%; background: #1a0f0a; border-radius: 50%; transform: rotate(10deg); }
@keyframes bob { 0%,100% { translate: 0 0; } 50% { translate: 0 -14px; } }
.bean-1 { top: 20%; left: 40px; transform: rotate(-35deg) scale(.9); }
.bean-2 { top: 40%; left: 80px; transform: rotate(15deg) scale(1.3); animation-delay: .5s; }
.bean-3 { top: 60%; left: 45px; transform: rotate(-60deg) scale(.6); opacity: .85; animation-delay: 1s; }
.bean-4 { top: 50%; left: 20px; transform: rotate(25deg) scale(.7); animation-delay: 1.5s; }
.bean-5 { top: 25%; right: 50px; transform: rotate(40deg) scale(1.2); animation-delay: .3s; }
.bean-6 { top: 15%; right: 110px; transform: rotate(-20deg) scale(.7); animation-delay: .8s; }
.bean-7 { top: 45%; right: 80px; transform: rotate(10deg); animation-delay: 1.2s; }

/* Doodles */
.doodle { position: absolute; pointer-events: none; z-index: 15; }
.doodle-squiggle { top: 60px; left: 470px; width: 160px; transform: rotate(-30deg); }
.doodle-star-left { top: 50%; left: 220px; width: 50px; animation: twinkle 2.4s ease-in-out infinite; }
.doodle-star-right { top: 39%; right: 260px; width: 70px; animation: twinkle 2.4s 1s ease-in-out infinite; }
.doodle-loop { bottom: 180px; left: 200px; width: 55px; }
@keyframes twinkle { 0%,100% { scale: 1; rotate: 0deg; } 50% { scale: 1.25; rotate: 20deg; } }

/* Mugs */
.mug { position: absolute; height: auto; pointer-events: none; }
.mug-green { bottom: 1%; right: 20%; width: 550px; z-index: 3; rotate: -10deg; filter: drop-shadow(0 20px 18px rgba(0,0,0,.25)); animation: floaty 5s ease-in-out infinite; }
.mug-brown { top: 15%; right: 40%; width: 450px; z-index: 3; filter: drop-shadow(0 15px 15px rgba(0,0,0,.25)); transform: scaleX(-1); rotate: 10deg; animation: floaty 6s 1s ease-in-out infinite; }
@keyframes floaty { 0%,100% { translate: 0 0; } 50% { translate: 0 -16px; } }

/* ---------- Customiser ---------- */
.cf-section { position: relative; width: 100%; padding: 90px 40px 110px; font-family: 'Poppins', sans-serif; color: #061536;
  background: radial-gradient(circle at 80% 10%, #fff 0%, #fffdf1 40%, #f6efd2 100%); }
.cf-title { text-align: center; font-size: 46px; font-weight: 700; color: #182f58; }
.cf-title span { display: inline-block; padding: 0 14px; background: #182f58; color: #fffdf1; border-radius: 14px; transform: rotate(-2deg); }
.cf-sub { text-align: center; margin: 14px auto 50px; max-width: 520px; font-size: 16px; color: #4a5775; }
.cf-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 50px; max-width: 1050px; margin: 0 auto; align-items: center; }
.cf-stage { height: 460px; border-radius: 32px; position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: center;
  padding-bottom: 50px; background: #f2efe0; box-shadow: 0 20px 0 #182f58; transition: background .5s ease; }
.cf-stage::before { content: ''; position: absolute; width: 360px; height: 360px; border-radius: 50%; background: rgba(255,255,255,.75); top: 40px; left: 50%; transform: translateX(-50%); }
.cf-badge { position: absolute; top: 20px; left: 20px; z-index: 3; background: #182f58; color: #fff; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; }
.cf-quip { position: absolute; top: 20px; right: 20px; z-index: 3; background: #fff; color: #182f58; padding: 8px 14px; border-radius: 16px; font-size: 13px; font-weight: 500; max-width: 190px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,.1); }
.cf-mugwrap { position: relative; z-index: 2; transform-origin: bottom center; transition: transform .5s cubic-bezier(.34,1.56,.64,1); }
.cf-mug { width: 240px; display: block; filter: drop-shadow(0 18px 14px rgba(0,0,0,.22)); }
.cf-mugwrap.wobble .cf-mug { animation: wobble .6s ease; }
@keyframes wobble { 0%,100% { transform: rotate(0); } 25% { transform: rotate(-6deg); } 50% { transform: rotate(5deg); } 75% { transform: rotate(-3deg); } }
.cf-body, .cf-lid, .cf-handle { transition: fill .35s ease, stroke .35s ease; }
.cf-steam path { fill: none; stroke: #fff; stroke-width: 5; stroke-linecap: round; opacity: 0; animation: steam 2.6s ease-in-out infinite; }
.cf-steam path:nth-child(2) { animation-delay: .8s; } .cf-steam path:nth-child(3) { animation-delay: 1.6s; }
@keyframes steam { 0% { opacity: 0; transform: translateY(10px); } 40% { opacity: .8; } 100% { opacity: 0; transform: translateY(-22px); } }
.cf-confetti { position: absolute; width: 10px; height: 10px; border-radius: 2px; left: 50%; top: 55%; z-index: 4; pointer-events: none; animation: burst .9s ease-out forwards; }
@keyframes burst { to { transform: translate(var(--x), var(--y)) rotate(var(--r)); opacity: 0; } }

.cf-panel h3 { font-size: 15px; font-weight: 600; letter-spacing: .5px; text-transform: uppercase; margin-bottom: 14px; color: #182f58; }
.cf-block { margin-bottom: 30px; }
.cf-select { width: 100%; padding: 13px 16px; font-family: 'Poppins', sans-serif; font-size: 15px; border: 2px solid #182f58; border-radius: 14px; background: #fff; color: #061536; cursor: pointer; }
.cf-swatches { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 16px; }
.cf-swatch { width: 44px; height: 44px; border-radius: 50%; border: 3px solid #fffdf1; outline: 3px solid transparent; cursor: pointer; box-shadow: 0 3px 8px rgba(0,0,0,.25);
  transition: transform .2s cubic-bezier(.34,1.56,.64,1), outline-color .2s; }
.cf-swatch:hover { transform: scale(1.2) rotate(8deg); }
.cf-swatch.active { outline-color: #182f58; transform: scale(1.2); }
.cf-sizes { display: flex; gap: 12px; }
.cf-size { flex: 1; padding: 12px 0; font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 600; line-height: 1.3; border: 2px solid #182f58; background: #fff; color: #182f58;
  border-radius: 14px; cursor: pointer; transition: all .2s ease; box-shadow: 0 5px 0 #182f58; }
.cf-size small { display: block; font-weight: 400; font-size: 11px; opacity: .75; }
.cf-size:hover { transform: translateY(-2px); }
.cf-size.active { background: #182f58; color: #fff; transform: translateY(3px); box-shadow: 0 2px 0 #061536; }
.cf-surprise { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 15px; color: #182f58; background: #ffe58a; border: 2px solid #182f58; padding: 14px 28px; border-radius: 40px;
  cursor: pointer; box-shadow: 0 6px 0 #182f58; transition: transform .15s, box-shadow .15s; }
.cf-surprise:hover { transform: translateY(3px); box-shadow: 0 3px 0 #182f58; }
.cf-result { margin-top: 20px; font-size: 14px; color: #4a5775; }
.cf-result b { color: #182f58; }
.cf-features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: 1050px; margin: 80px auto 0; }
.cf-feature { background: #182f58; color: #fffdf1; border-radius: 22px; padding: 28px; transition: transform .25s ease; }
.cf-feature:hover { transform: translateY(-8px) rotate(-1deg); }
.cf-feature .ico { font-size: 30px; margin-bottom: 10px; }
.cf-feature h4 { font-size: 17px; margin-bottom: 8px; }
.cf-feature p { font-size: 13.5px; line-height: 1.6; opacity: .85; }
@media (max-width: 800px) { .cf-grid, .cf-features { grid-template-columns: 1fr; } .cf-section { padding: 60px 20px; } .cf-title { font-size: 32px; } }
</style>
</head>

<body>
<div class="main-wrapper">

<header class="navbar">
    <div class="nav-right">
        <h5 class="mb-0">BrewTech Solutions</h5>
    </div>
</header>

<section class="hero" id="hero">
<div class="hero-stage" id="heroStage">
    <div class="diagonal-stripe"></div>
    <div class="checkerboard"></div>

    <img src="images/green mug.png" alt="green mug" class="mug mug-green">
    <img src="images/brown mug.png" alt="brown mug" class="mug mug-brown">

    <h1 class="from-bean">FROM<br>BEAN</h1>
    <h1 class="to-cup">TO CUP</h1>
    <p class="caption">
        Redefining your daily coffee<br>
        ritual with smart design, <br>
        effortless convenience, <br>
        and a touch of luxury.
    </p>

    <a href="#customise" class="hero-cta">Customize your mug now &darr;</a>

    <div class="css-bean bean-1"></div><div class="css-bean bean-2"></div><div class="css-bean bean-3"></div><div class="css-bean bean-4"></div>
    <div class="css-bean bean-5"></div><div class="css-bean bean-6"></div><div class="css-bean bean-7"></div>

    <svg class="doodle doodle-squiggle" viewBox="0 0 100 50" fill="none" stroke="#061536" stroke-width="4" stroke-linecap="round"><path d="M10 25 C 20 5, 35 45, 50 25 C 65 5, 80 45, 90 25"/></svg>
    <svg class="doodle doodle-star-left" viewBox="0 0 40 40" fill="#ffffff"><path d="M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z"/></svg>
    <svg class="doodle doodle-star-right" viewBox="0 0 40 40" fill="#ffffff"><path d="M20 0 L23 17 L40 20 L23 23 L20 40 L17 23 L0 20 L17 17 Z"/></svg>
    <svg class="doodle doodle-loop" viewBox="0 0 60 40" fill="none" stroke="#061536" stroke-width="3.5" stroke-linecap="round"><path d="M10 10 C 40 5, 50 35, 30 35 C 10 35, 20 15, 50 25"/></svg>
</div>
</section>

<!-- ===== Customiser ===== -->
<section class="cf-section" id="customise">
    <h2 class="cf-title">Customize your mug <span>now!</span></h2>
    <p class="cf-sub">Tap a colour, pick your size and watch your smart mug come to life.</p>

    <div class="cf-grid">
        <div class="cf-stage" id="cfStage">
            <span class="cf-badge" id="cfBadge">Select Colour &middot; 16 oz</span>
            <span class="cf-quip" id="cfQuip">Pick a colour to start the fun!</span>
            <div class="cf-mugwrap" id="cfWrap">
                <svg class="cf-mug" viewBox="0 0 240 280" xmlns="http://www.w3.org/2000/svg">
                    <g class="cf-steam"><path d="M90 34 q-10 -14 0 -26"/><path d="M110 34 q-10 -14 0 -26"/><path d="M130 34 q-10 -14 0 -26"/></g>
                    <path class="cf-handle" id="cfHandle" d="M178 90 C238 90 238 190 172 190" fill="none" stroke="#c9c5b0" stroke-width="16" stroke-linecap="round"/>
                    <rect class="cf-lid" id="cfLid" x="36" y="40" width="144" height="26" rx="10" fill="#d9d5c0"/>
                    <path class="cf-body" id="cfBody" d="M40 66 H176 L166 252 Q165 266 150 266 H66 Q51 266 50 252 Z" fill="#d9d5c0"/>
                    <rect x="62" y="150" width="92" height="40" rx="10" fill="#061536" opacity=".85"/>
                    <text x="108" y="177" text-anchor="middle" font-family="Poppins, sans-serif" font-size="20" font-weight="600" fill="#fffdf1">58&deg;C</text>
                    <path d="M56 80 L60 245" stroke="#fff" stroke-opacity=".3" stroke-width="6" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <div class="cf-panel">
            <div class="cf-block">
                <h3>1. Pick your colour</h3>
                <select class="cf-select" id="cfSelect">
                    <option value="">Select Colour</option>
                    <option value="sage">Sage Green</option>
                    <option value="brown">Brown</option>
                    <option value="pink">Dusty Pink</option>
                    <option value="lilac">Lilac</option>
                    <option value="yellow">Butter Yellow</option>
                    <option value="blue">Sky Blue</option>
                    <option value="grey">Charcoal Grey</option>
                </select>
                <div class="cf-swatches" id="cfSwatches"></div>
            </div>

            <div class="cf-block">
                <h3>2. Choose your size</h3>
                <div class="cf-sizes">
                    <button type="button" class="cf-size" data-size="12">12 oz<small>Cozy</small></button>
                    <button type="button" class="cf-size active" data-size="16">16 oz<small>Classic</small></button>
                    <button type="button" class="cf-size" data-size="20">20 oz<small>Big Sip</small></button>
                </div>
            </div>

            <button type="button" class="cf-surprise" id="cfSurprise">&#127922; Surprise me!</button>
            <p class="cf-result" id="cfResult">Your mug: <b>pick a colour</b></p>
        </div>
    </div>

    <div class="cf-features">
        <div class="cf-feature"><div class="ico">&#127777;</div><h4>Temperature Control</h4><p>Hold your drink at your ideal temperature for hours.</p></div>
        <div class="cf-feature"><div class="ico">&#128161;</div><h4>Live LED Display</h4><p>See the current temperature at a glance, right on the mug.</p></div>
        <div class="cf-feature"><div class="ico">&#128276;</div><h4>Smart Reminders</h4><p>Gentle nudges to keep you hydrated and caffeinated.</p></div>
    </div>
</section>

</div>

<script>
(function () {
    var hero = document.getElementById('hero'), stage = document.getElementById('heroStage');
    var W = 1440, H = 800;
    function fit() {
        var s = hero.parentElement.clientWidth / W;
        stage.style.transform = 'scale(' + s + ')';
        hero.style.height = (H * s) + 'px';
    }
    fit();
    window.addEventListener('resize', fit);
    window.addEventListener('load', fit);
})();
</script>
<script>
(function () {
    var colours = {
        sage:   { name: 'Sage Green',    hex: '#9CAF88', bg: '#e8efe0', quip: 'Fresh and calm, like a morning garden.' },
        brown:  { name: 'Brown',         hex: '#6F4E37', bg: '#eadfd5', quip: 'Classic espresso vibes.' },
        pink:   { name: 'Dusty Pink',    hex: '#D8A7B1', bg: '#f7e6ea', quip: 'Soft, sweet and totally you.' },
        lilac:  { name: 'Lilac',         hex: '#C8A2C8', bg: '#f1e5f1', quip: 'Dreamy lattes ahead!' },
        yellow: { name: 'Butter Yellow', hex: '#F6E27F', bg: '#fdf6cf', quip: 'Sunshine in a mug!' },
        blue:   { name: 'Sky Blue',      hex: '#87CEEB', bg: '#e1f3fb', quip: 'Cool colour, hot coffee.' },
        grey:   { name: 'Charcoal Grey', hex: '#36454F', bg: '#dde2e5', quip: 'Sleek and serious about coffee.' }
    };
    var sizes = { 12: { scale: .85, label: 'Cozy' }, 16: { scale: 1, label: 'Classic' }, 20: { scale: 1.15, label: 'Big Sip' } };
    var state = { colour: '', size: 16 };
    var $ = function (id) { return document.getElementById(id); };
    var sel = $('cfSelect'), wrap = $('cfWrap'), stage = $('cfStage');

    Object.keys(colours).forEach(function (k) {
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'cf-swatch'; b.dataset.colour = k;
        b.title = colours[k].name; b.setAttribute('aria-label', colours[k].name);
        b.style.backgroundColor = colours[k].hex;
        b.onclick = function () { setColour(k); };
        $('cfSwatches').appendChild(b);
    });

    function shade(hex, a) {
        var n = parseInt(hex.slice(1), 16), r = n >> 16, g = (n >> 8) & 255, b = n & 255;
        function c(v) { return Math.max(0, Math.min(255, v + a)); }
        return '#' + ((1 << 24) + (c(r) << 16) + (c(g) << 8) + c(b)).toString(16).slice(1);
    }

    function burst(hex) {
        for (var i = 0; i < 16; i++) {
            var d = document.createElement('i'); d.className = 'cf-confetti';
            var ang = Math.random() * Math.PI * 2, dist = 90 + Math.random() * 110;
            d.style.setProperty('--x', Math.cos(ang) * dist + 'px');
            d.style.setProperty('--y', Math.sin(ang) * dist - 40 + 'px');
            d.style.setProperty('--r', Math.random() * 540 + 'deg');
            d.style.background = i % 2 ? hex : '#ffe58a';
            stage.appendChild(d);
            setTimeout(function (el) { el.remove(); }.bind(null, d), 950);
        }
    }

    function render() {
        var c = colours[state.colour], hex = c ? c.hex : '#d9d5c0';
        $('cfBody').setAttribute('fill', hex);
        $('cfLid').setAttribute('fill', shade(hex, -25));
        $('cfHandle').setAttribute('stroke', shade(hex, -25));
        stage.style.background = c ? c.bg : '#f2efe0';
        wrap.style.transform = 'scale(' + sizes[state.size].scale + ')';
        $('cfBadge').textContent = (c ? c.name : 'Select Colour') + ' \u00B7 ' + state.size + ' oz';
        $('cfQuip').textContent = c ? c.quip : 'Pick a colour to start the fun!';
        $('cfResult').innerHTML = 'Your mug: <b>' + (c ? c.name + ', ' + state.size + ' oz (' + sizes[state.size].label + ')' : 'pick a colour') + '</b>';
        sel.value = state.colour;
        document.querySelectorAll('.cf-swatch').forEach(function (e) { e.classList.toggle('active', e.dataset.colour === state.colour); });
        document.querySelectorAll('.cf-size').forEach(function (e) { e.classList.toggle('active', +e.dataset.size === state.size); });
    }

    function celebrate() {
        wrap.classList.remove('wobble'); void wrap.offsetWidth; wrap.classList.add('wobble');
        if (state.colour) burst(colours[state.colour].hex);
    }
    function setColour(k) { state.colour = k; render(); if (k) celebrate(); }

    sel.onchange = function () { setColour(sel.value); };
    document.querySelectorAll('.cf-size').forEach(function (e) {
        e.onclick = function () { state.size = +e.dataset.size; render(); celebrate(); };
    });
    $('cfSurprise').onclick = function () {
        var keys = Object.keys(colours), sz = [12, 16, 20];
        state.size = sz[Math.floor(Math.random() * 3)];
        setColour(keys[Math.floor(Math.random() * keys.length)]);
    };
    render();
})();
</script>
</body>
</html>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>