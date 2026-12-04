<?php
/**
 * Hero Slider section.
 * Editable content lives in $heroSlides. Replace the strings with lang() keys
 * once app/Language/<locale>/ files exist (see docs/04-architecture/localisation.md).
 * CTA destinations are temporary placeholders until real routes exist.
 * Targets used: #services, #pricing, #how-it-works, #about (IDs must exist on those sections).
 */
$heroSlides = [
    [
        'eyebrow'   => 'Vedic Astrology Consultation',
        'title'     => 'Discover Your Destiny',
        'text'      => 'Explore your life through the ancient wisdom of Vedic astrology, with thoughtful interpretation and personalised guidance from VedicInsight.',
        'cta_label' => 'Explore Our Services',
        'cta_href'  => '#services',
        'link_label'=> 'How It Works',
        'link_href' => '#how-it-works',
        'art'       => 'lotus',
    ],
    [
        'eyebrow'   => 'Guidance for Every Chapter',
        'title'     => 'Clarity for Life\'s Important Decisions',
        'text'      => 'Reflect on relationships, career, finances and personal direction with astrological perspectives that help you think more clearly.',
        'cta_label' => 'View Consultation Plans',
        'cta_href'  => '#pricing',
        'link_label'=> 'Our Services',
        'link_href' => '#services',
        'art'       => 'star',
    ],
    [
        'eyebrow'   => 'Insight Within the Stars',
        'title'     => 'Understand the Deeper Patterns',
        'text'      => 'Gain a calmer, wider perspective on yourself and your path through the framework of your birth chart.',
        'cta_label' => 'Book a Consultation',
        'cta_href'  => '#',
        'link_label'=> 'About VedicInsight',
        'link_href' => '#about',
        'art'       => 'yantra',
    ],
];
// Zodiac glyphs drawn as stroke paths (24x24 box centred on 0,0) so they look identical on every device.
$heroGlyphs = [
    'aries'       => 'M-8 7C-8-8 0-8 0-2L0 9M8 7C8-8 0-8 0-2',
    'taurus'      => 'M-8-9C-8-2 8-2 8-9M5 4a5 5 0 1 1-10 0a5 5 0 1 1 10 0',
    'gemini'      => 'M-6-8L-6 8M6-8L6 8M-9-6C-4-3 4-3 9-6M-9 6C-4 3 4 3 9 6',
    'cancer'      => 'M-9-3C-9-10 4-10 8-6M-2.5-3a2.5 2.5 0 1 1-5 0a2.5 2.5 0 1 1 5 0M9 3C9 10-4 10-8 6M7.5 3a2.5 2.5 0 1 1-5 0a2.5 2.5 0 1 1 5 0',
    'leo'         => 'M-2 3a3 3 0 1 1-6 0a3 3 0 1 1 6 0M-5 0C-5-10 6-10 6-2C6 4 3 6 3 9C3 11 6 11 7 8',
    'virgo'       => 'M-9-7L-9 6M-9-3C-9-8-3-8-3-3L-3 6M-3-3C-3-8 3-8 3-3L3 6C3 9 6 10 9 7M3 2C9-1 9 7 3 5',
    'libra'       => 'M-9 8L9 8M-9 3L-4 3C-8-6 8-6 4 3L9 3',
    'scorpio'     => 'M-9-7L-9 6M-9-3C-9-8-3-8-3-3L-3 6M-3-3C-3-8 3-8 3-3L3 6C3 9 6 9 9 8M6 5L9 8L5 10',
    'sagittarius' => 'M-8 8L8-8M2-8L8-8L8-2M-5 1L1 7',
    'capricorn'   => 'M-9-7C-4-7-2 2-2 6C-2-2 2-8 6-4C9 0 4 8 2 9M2 9C-1 9-1 5 2 5',
    'aquarius'    => 'M-9-2L-5-5L-1-2L3-5L7-2L9-3M-9 5L-5 2L-1 5L3 2L7 5L9 4',
    'pisces'      => 'M-7-9C-1-5-1 5-7 9M7-9C1-5 1 5 7 9M-8 0L8 0',
];
?>
<style>
#vi-hero{position:relative;overflow:hidden;isolation:isolate;color:#F7F3EA;
  background:radial-gradient(60% 80% at 78% 50%,rgba(197,161,91,.14),transparent 70%),
             linear-gradient(135deg,#0B1220 0%,#14233B 100%);
  border-bottom:1px solid rgba(197,161,91,.35);--vi-hero-interval:6s}
#vi-hero .vi-hero__defs{position:absolute;width:0;height:0;overflow:hidden}
#vi-hero .vi-hero__inner{max-width:80rem;margin:0 auto;padding:3rem 1.25rem 5rem;position:relative}
@media(min-width:768px){#vi-hero .vi-hero__inner{padding:4rem 2rem 5.5rem}}
#vi-hero .vi-hero__viewport{display:grid;touch-action:pan-y}
#vi-hero .vi-hero__slide{grid-area:1/1;display:grid;gap:2rem;align-items:center;
  opacity:0;visibility:hidden;transform:translateX(24px);
  transition:opacity .7s ease,transform .7s ease,visibility 0s linear .7s}
#vi-hero .vi-hero__slide.is-active{opacity:1;visibility:visible;transform:none;
  transition:opacity .7s ease,transform .7s ease,visibility 0s}
@media(min-width:1024px){#vi-hero .vi-hero__slide{grid-template-columns:1.1fr .9fr;gap:3rem;min-height:30rem}}
#vi-hero .vi-hero__eyebrow{display:inline-flex;align-items:center;gap:.75rem;font-size:.8rem;
  letter-spacing:.18em;text-transform:uppercase;color:#C5A15B}
#vi-hero .vi-hero__eyebrow::before{content:"";width:2rem;height:1px;background:#C5A15B}
#vi-hero .vi-hero__title{font-family:"Cormorant Garamond",serif;font-weight:600;line-height:1.1;
  font-size:clamp(2.4rem,6vw,4.4rem);margin:1rem 0 1.25rem;color:#E5CC91;overflow-wrap:anywhere}
#vi-hero .vi-hero__text{font-size:1.05rem;line-height:1.75;color:#B9B2A5;max-width:34rem}
#vi-hero .vi-hero__actions{display:flex;flex-wrap:wrap;align-items:center;gap:1rem 1.5rem;margin-top:2rem}
#vi-hero .vi-hero__btn{display:inline-flex;align-items:center;justify-content:center;min-height:3rem;
  padding:.8rem 1.75rem;border-radius:.25rem;font-weight:600;font-size:.95rem;color:#0B1220;
  background:linear-gradient(135deg,#E5CC91,#C5A15B);border:1px solid #E5CC91;
  transition:filter .2s ease,transform .2s ease}
#vi-hero .vi-hero__btn:hover{filter:brightness(1.08);transform:translateY(-1px)}
#vi-hero .vi-hero__btn:active{transform:none}
#vi-hero .vi-hero__link{color:#E5CC91;font-size:.95rem;border-bottom:1px solid rgba(197,161,91,.5);
  padding-bottom:2px;transition:color .2s ease,border-color .2s ease}
#vi-hero .vi-hero__link:hover{color:#F7F3EA;border-color:#E5CC91}
#vi-hero a:focus-visible,#vi-hero button:focus-visible{outline:2px solid #E5CC91;outline-offset:3px}
/* Artwork */
#vi-hero .vi-hero__art{display:flex;justify-content:center;pointer-events:none;order:-1}
@media(min-width:1024px){#vi-hero .vi-hero__art{order:0}}
#vi-hero .vi-hero__mandala{width:min(62vw,15rem);aspect-ratio:1;height:auto}
@media(min-width:768px){#vi-hero .vi-hero__mandala{width:22rem}}
@media(min-width:1024px){#vi-hero .vi-hero__mandala{width:min(100%,26rem)}}
/* Slow rotation (active slide only) */
#vi-hero .vi-hero__spin{transform-box:view-box;transform-origin:50% 50%;
  animation:vi-hero-cw 120s linear infinite;animation-play-state:paused}
#vi-hero .vi-hero__spin--ring{animation-duration:90s}
#vi-hero .vi-hero__spin--core{animation-name:vi-hero-ccw;animation-duration:100s}
#vi-hero .vi-hero__glyph{transform-box:fill-box;transform-origin:50% 50%;
  animation:vi-hero-ccw 120s linear infinite;animation-play-state:paused}
#vi-hero .vi-hero__slide.is-active .vi-hero__spin,
#vi-hero .vi-hero__slide.is-active .vi-hero__glyph{animation-play-state:running}
@keyframes vi-hero-cw{to{transform:rotate(360deg)}}
@keyframes vi-hero-ccw{to{transform:rotate(-360deg)}}
/* Controls */
#vi-hero .vi-hero__controls{position:absolute;left:0;right:0;bottom:1.25rem;display:flex;
  align-items:center;justify-content:center;gap:1rem}
#vi-hero .vi-hero__arrow{width:2.75rem;height:2.75rem;display:grid;place-items:center;border-radius:50%;
  border:1px solid rgba(197,161,91,.55);background:rgba(11,18,32,.6);color:#E5CC91;cursor:pointer;
  transition:background .2s ease,color .2s ease}
#vi-hero .vi-hero__arrow:hover{background:#C5A15B;color:#0B1220}
#vi-hero .vi-hero__dots{display:flex;gap:.25rem}
#vi-hero .vi-hero__dot{width:2.75rem;height:2.75rem;display:grid;place-items:center;background:none;border:0;cursor:pointer}
#vi-hero .vi-hero__dot span{position:relative;overflow:hidden;display:block;width:.6rem;height:.6rem;border-radius:999px;
  border:1px solid #C5A15B;transition:width .3s ease}
#vi-hero .vi-hero__dot span::after{content:"";position:absolute;inset:0;background:#C5A15B;
  transform:scaleX(0);transform-origin:left}
#vi-hero .vi-hero__dot[aria-current="true"] span{width:1.8rem}
/* Progress fill: runs only while autoplay is running */
#vi-hero.is-playing .vi-hero__dot[aria-current="true"] span::after{
  animation:vi-hero-fill var(--vi-hero-interval) linear forwards}
#vi-hero:not(.is-playing) .vi-hero__dot[aria-current="true"] span::after{transform:scaleX(1)}
@keyframes vi-hero-fill{to{transform:scaleX(1)}}
@media(prefers-reduced-motion:reduce){
  #vi-hero .vi-hero__slide,#vi-hero .vi-hero__slide.is-active{transition:none;transform:none}
  #vi-hero .vi-hero__btn,#vi-hero .vi-hero__dot span{transition:none}
  #vi-hero .vi-hero__spin,#vi-hero .vi-hero__glyph{animation:none}
  #vi-hero .vi-hero__dot[aria-current="true"] span::after{animation:none;transform:scaleX(1)}
}
</style>

<section id="vi-hero" aria-roledescription="carousel" aria-label="VedicInsight highlights">
  <!-- Zodiac glyph library (referenced with <use>) -->
  <svg class="vi-hero__defs" aria-hidden="true" focusable="false">
    <defs>
      <?php foreach ($heroGlyphs as $name => $d): ?>
        <path id="vi-hero-g-<?= esc($name, 'attr') ?>" d="<?= esc($d, 'attr') ?>" fill="none" stroke="#C5A15B" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
      <?php endforeach; ?>
    </defs>
  </svg>

  <div class="vi-hero__inner">
    <div class="vi-hero__viewport" aria-live="off">
      <?php foreach ($heroSlides as $i => $s): ?>
      <article class="vi-hero__slide<?= $i === 0 ? ' is-active' : '' ?>" role="group"
               aria-roledescription="slide" aria-label="<?= esc(($i + 1) . ' of ' . count($heroSlides)) ?>"
               <?= $i === 0 ? '' : 'aria-hidden="true"' ?>>
        <div class="vi-hero__content">
          <p class="vi-hero__eyebrow"><?= esc($s['eyebrow']) ?></p>
          <?php if ($i === 0): ?>
            <h1 class="vi-hero__title"><?= esc($s['title']) ?></h1>
          <?php else: ?>
            <h2 class="vi-hero__title"><?= esc($s['title']) ?></h2>
          <?php endif; ?>
          <p class="vi-hero__text"><?= esc($s['text']) ?></p>
          <div class="vi-hero__actions">
            <a class="vi-hero__btn" href="<?= esc($s['cta_href'], 'attr') ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= esc($s['cta_label']) ?></a>
            <a class="vi-hero__link" href="<?= esc($s['link_href'], 'attr') ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= esc($s['link_label']) ?></a>
          </div>
        </div>

        <!-- Artwork placeholder: swap this block for final slide imagery at Step 12 -->
        <div class="vi-hero__art" aria-hidden="true">
          <svg class="vi-hero__mandala" viewBox="0 0 400 400" fill="none" stroke="#C5A15B" focusable="false">
            <circle cx="200" cy="200" r="192" stroke-width="1.5"/>
            <circle cx="200" cy="200" r="146" stroke-width="1" opacity=".7"/>
            <g class="vi-hero__spin vi-hero__spin--ring"><circle cx="200" cy="200" r="146" stroke-width="3" stroke-dasharray="1 8" stroke-linecap="round" opacity=".5"/></g>
            <circle cx="200" cy="200" r="104" stroke-width="1" opacity=".6"/>

            <g class="vi-hero__spin vi-hero__spin--core">
            <?php if ($s['art'] === 'lotus'): /* Slide 1: twelve-petal lotus */ ?>
              <?php for ($k = 0; $k < 12; $k++): ?>
                <path d="M200 96C216 128 216 158 200 180C184 158 184 128 200 96Z" stroke-width="1" opacity=".65" transform="rotate(<?= $k * 30 ?> 200 200)"/>
              <?php endfor; ?>
              <?php for ($k = 0; $k < 8; $k++): ?>
                <path d="M200 150C210 168 210 184 200 196C190 184 190 168 200 150Z" stroke-width="1.2" opacity=".9" transform="rotate(<?= $k * 45 ?> 200 200)"/>
              <?php endfor; ?>
              <circle cx="200" cy="200" r="10" stroke-width="1.5"/>

            <?php elseif ($s['art'] === 'star'): /* Slide 2: layered hexagram with compass points */ ?>
              <path d="M200 96L290 252L110 252Z" stroke-width="1.3" opacity=".85"/>
              <path d="M200 304L110 148L290 148Z" stroke-width="1.3" opacity=".85"/>
              <?php for ($k = 0; $k < 8; $k++): ?>
                <path d="M200 60L206 92L200 100L194 92Z" stroke-width="1" opacity=".6" transform="rotate(<?= $k * 45 ?> 200 200)"/>
              <?php endfor; ?>
              <circle cx="200" cy="200" r="38" stroke-width="1" opacity=".7"/>
              <circle cx="200" cy="200" r="8" stroke-width="1.5"/>

            <?php else: /* Slide 3: yantra of nested squares and triangles */ ?>
              <rect x="116" y="116" width="168" height="168" stroke-width="1.2" opacity=".8"/>
              <rect x="116" y="116" width="168" height="168" stroke-width="1.2" opacity=".8" transform="rotate(45 200 200)"/>
              <path d="M200 140L252 224L148 224Z" stroke-width="1.3" opacity=".9"/>
              <path d="M200 260L148 176L252 176Z" stroke-width="1.3" opacity=".9"/>
              <circle cx="200" cy="200" r="34" stroke-width="1" opacity=".7"/>
              <circle cx="200" cy="200" r="6" stroke-width="1.5"/>
            <?php endif; ?>
            </g>

            <g class="vi-hero__spin vi-hero__spin--signs">
            <?php $k = 0; foreach (array_keys($heroGlyphs) as $name):
              $rad = deg2rad($k * 30 - 90);
              $x = round(200 + 169 * cos($rad), 2); $y = round(200 + 169 * sin($rad), 2); $k++; ?>
              <g transform="translate(<?= $x ?> <?= $y ?>) scale(.85)"><g class="vi-hero__glyph"><use href="#vi-hero-g-<?= esc($name, 'attr') ?>"/></g></g>
            <?php endforeach; ?>
            </g>
          </svg>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="vi-hero__controls">
      <button type="button" class="vi-hero__arrow" data-hero-prev aria-label="Previous slide">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
      </button>
      <div class="vi-hero__dots" role="group" aria-label="Choose slide">
        <?php foreach ($heroSlides as $i => $s): ?>
          <button type="button" class="vi-hero__dot" data-hero-dot="<?= $i ?>"
                  aria-label="<?= esc('Go to slide ' . ($i + 1)) ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?>><span></span></button>
        <?php endforeach; ?>
      </div>
      <button type="button" class="vi-hero__arrow" data-hero-next aria-label="Next slide">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>
  </div>
</section>

<script>
(function () {
  var root = document.getElementById('vi-hero');
  if (!root) return;
  var slides = root.querySelectorAll('.vi-hero__slide');
  var dots = root.querySelectorAll('[data-hero-dot]');
  var viewport = root.querySelector('.vi-hero__viewport');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  var current = 0, timer = null, INTERVAL = 6000;

  function show(n) {
    current = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) {
      var on = i === current;
      s.classList.toggle('is-active', on);
      if (on) { s.removeAttribute('aria-hidden'); } else { s.setAttribute('aria-hidden', 'true'); }
      s.querySelectorAll('a').forEach(function (a) { a.tabIndex = on ? 0 : -1; });
    });
    dots.forEach(function (d, i) {
      if (i === current) { d.setAttribute('aria-current', 'true'); } else { d.removeAttribute('aria-current'); }
    });
  }
  function stop() {
    if (timer) { clearInterval(timer); timer = null; }
    root.classList.remove('is-playing');
  }
  function start() {
    stop();
    if (reduce.matches) return;            // no automatic movement for reduced-motion users
    void root.offsetWidth;                 // restart the progress-fill animation
    root.classList.add('is-playing');
    timer = setInterval(function () { show(current + 1); restartFill(); }, INTERVAL); // not paused on hover
  }
  function restartFill() {
    root.classList.remove('is-playing');
    void root.offsetWidth;
    if (!reduce.matches) root.classList.add('is-playing');
  }
  function go(n) { show(n); start(); }

  root.querySelector('[data-hero-prev]').addEventListener('click', function () { go(current - 1); });
  root.querySelector('[data-hero-next]').addEventListener('click', function () { go(current + 1); });
  dots.forEach(function (d) {
    d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-hero-dot'), 10)); });
  });
  root.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') go(current - 1);
    if (e.key === 'ArrowRight') go(current + 1);
  });

  // Touch / pen swipe
  var sx = 0, sy = 0, tracking = false;
  viewport.addEventListener('pointerdown', function (e) {
    if (e.pointerType === 'mouse') return;
    sx = e.clientX; sy = e.clientY; tracking = true;
  });
  viewport.addEventListener('pointerup', function (e) {
    if (!tracking) return;
    tracking = false;
    var dx = e.clientX - sx, dy = e.clientY - sy;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) go(current + (dx < 0 ? 1 : -1));
  });
  viewport.addEventListener('pointercancel', function () { tracking = false; });

  if (reduce.addEventListener) { reduce.addEventListener('change', start); }
  start();
})();
</script>