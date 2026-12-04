<!-- hero section placeholder -->
 <?php
/**
 * Hero Slider section.
 * Editable content lives in $heroSlides. Replace the strings with lang() keys
 * once app/Language/<locale>/ files exist (see docs/04-architecture/localisation.md).
 * CTA destinations are temporary placeholders until real routes exist.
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
    ],
    [
        'eyebrow'   => 'Guidance for Every Chapter',
        'title'     => 'Clarity for Life\'s Important Decisions',
        'text'      => 'Reflect on relationships, career, finances and personal direction with astrological perspectives that help you think more clearly.',
        'cta_label' => 'View Consultation Plans',
        'cta_href'  => '#pricing',
        'link_label'=> 'Our Services',
        'link_href' => '#services',
    ],
    [
        'eyebrow'   => 'Insight Within the Stars',
        'title'     => 'Understand the Deeper Patterns',
        'text'      => 'Gain a calmer, wider perspective on yourself and your path through the framework of your birth chart.',
        'cta_label' => 'Book a Consultation',
        'cta_href'  => '#',
        'link_label'=> 'About VedicInsight',
        'link_href' => '#about',
    ],
];
$heroSigns = ['♈','♉','♊','♋','♌','♍','♎','♏','♐','♑','♒','♓'];
?>
<style>
#vi-hero{position:relative;overflow:hidden;isolation:isolate;color:#F7F3EA;
  background:radial-gradient(60% 80% at 78% 50%,rgba(197,161,91,.14),transparent 70%),
             linear-gradient(135deg,#0B1220 0%,#14233B 100%);
  border-bottom:1px solid rgba(197,161,91,.35)}
#vi-hero .vi-hero__inner{max-width:80rem;margin:0 auto;padding:3rem 1.25rem 5rem;position:relative}
@media(min-width:768px){#vi-hero .vi-hero__inner{padding:4rem 2rem 5.5rem}}
#vi-hero .vi-hero__viewport{display:grid}
#vi-hero .vi-hero__slide{grid-area:1/1;display:grid;gap:2rem;align-items:center;
  opacity:0;visibility:hidden;transform:translateX(24px);
  transition:opacity .7s ease,transform .7s ease,visibility 0s linear .7s}
#vi-hero .vi-hero__slide.is-active{opacity:1;visibility:visible;transform:none;
  transition:opacity .7s ease,transform .7s ease,visibility 0s}
@media(min-width:1024px){#vi-hero .vi-hero__slide{grid-template-columns:1.1fr .9fr;gap:3rem;min-height:30rem}}
#vi-hero .vi-hero__eyebrow{display:inline-flex;align-items:center;gap:.75rem;font-size:.8rem;
  letter-spacing:.18em;text-transform:uppercase;color:#C5A15B}
#vi-hero .vi-hero__eyebrow::before{content:"";width:2rem;height:1px;background:#C5A15B}
#vi-hero .vi-hero__title{font-family:"Cormorant Garamond",serif;font-weight:600;line-height:1.05;
  font-size:clamp(2.4rem,6vw,4.4rem);margin:1rem 0 1.25rem;color:#E5CC91}
#vi-hero .vi-hero__text{font-size:1.05rem;line-height:1.7;color:#B9B2A5;max-width:34rem}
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
#vi-hero .vi-hero__sign{font-size:15px;fill:#C5A15B;text-anchor:middle;dominant-baseline:central;
  font-family:"Segoe UI Symbol","Noto Sans Symbols",sans-serif}
/* Controls */
#vi-hero .vi-hero__controls{position:absolute;left:0;right:0;bottom:1.25rem;display:flex;
  align-items:center;justify-content:center;gap:1rem}
#vi-hero .vi-hero__arrow{width:2.75rem;height:2.75rem;display:grid;place-items:center;border-radius:50%;
  border:1px solid rgba(197,161,91,.55);background:rgba(11,18,32,.6);color:#E5CC91;cursor:pointer;
  transition:background .2s ease,color .2s ease}
#vi-hero .vi-hero__arrow:hover{background:#C5A15B;color:#0B1220}
#vi-hero .vi-hero__dots{display:flex;gap:.25rem}
#vi-hero .vi-hero__dot{width:2.75rem;height:2.75rem;display:grid;place-items:center;background:none;border:0;cursor:pointer}
#vi-hero .vi-hero__dot span{display:block;width:.6rem;height:.6rem;border-radius:999px;
  border:1px solid #C5A15B;transition:width .3s ease,background .3s ease}
#vi-hero .vi-hero__dot[aria-current="true"] span{width:1.8rem;background:#C5A15B}
@media(prefers-reduced-motion:reduce){
  #vi-hero .vi-hero__slide,#vi-hero .vi-hero__slide.is-active{transition:none;transform:none}
  #vi-hero .vi-hero__btn,#vi-hero .vi-hero__dot span{transition:none}
}
</style>

<section id="vi-hero" aria-roledescription="carousel" aria-label="VedicInsight highlights">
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
            <circle cx="200" cy="200" r="190" stroke-width="1.5"/>
            <circle cx="200" cy="200" r="150" stroke-width="1" opacity=".7"/>
            <circle cx="200" cy="200" r="110" stroke-width="1" opacity=".6"/>
            <circle cx="200" cy="200" r="30" stroke-width="1.5"/>
            <?php for ($k = 0; $k < 12; $k++): $a = $k * 30; ?>
              <line x1="200" y1="90" x2="200" y2="50" stroke-width="1" opacity=".55" transform="rotate(<?= $a ?> 200 200)"/>
              <path d="M200 90 L214 140 L200 170 L186 140 Z" stroke-width="1" opacity=".55" transform="rotate(<?= $a ?> 200 200)"/>
            <?php endfor; ?>
            <path d="M200 70 L330 270 L70 270 Z" stroke-width="1" opacity=".5"/>
            <path d="M200 330 L70 130 L330 130 Z" stroke-width="1" opacity=".5"/>
            <?php foreach ($heroSigns as $k => $g):
              $rad = deg2rad($k * 30 - 90);
              $x = round(200 + 170 * cos($rad), 2); $y = round(200 + 170 * sin($rad), 2); ?>
              <text class="vi-hero__sign" x="<?= $x ?>" y="<?= $y ?>" stroke="none"><?= $g ?>&#xFE0E;</text>
            <?php endforeach; ?>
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
  function start() {
    stop();
    if (reduce.matches) return;           // no automatic movement for reduced-motion users
    timer = setInterval(function () { show(current + 1); }, INTERVAL); // intentionally not paused on hover
  }
  function stop() { if (timer) { clearInterval(timer); timer = null; } }

  root.querySelector('[data-hero-prev]').addEventListener('click', function () { show(current - 1); start(); });
  root.querySelector('[data-hero-next]').addEventListener('click', function () { show(current + 1); start(); });
  dots.forEach(function (d) {
    d.addEventListener('click', function () { show(parseInt(d.getAttribute('data-hero-dot'), 10)); start(); });
  });
  root.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') { show(current - 1); start(); }
    if (e.key === 'ArrowRight') { show(current + 1); start(); }
  });
  if (reduce.addEventListener) { reduce.addEventListener('change', start); }
  start();
})();
</script>