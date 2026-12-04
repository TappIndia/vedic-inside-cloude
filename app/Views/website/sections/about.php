<!-- about section placeholder -->
 <?php
/**
 * ABOUT VEDICINSIGHT SECTION  (app/Views/website/sections/about.php)
 *
 * Optional overrides via view('website/sections/about', $data):
 *   $aboutArtwork : approved artwork URL (empty = placeholder, pending approval)
 *   $aboutCtaUrl  : CTA destination (temporary '#')
 *   $aboutTheme   : default theme, 'light' (ivory, Option B) or 'dark' (mockup)
 *   $aboutBackground : optional background image URL (faint texture behind content)
 */
$aboutArtwork = $aboutArtwork ?? '';
$aboutCtaUrl  = $aboutCtaUrl  ?? '#';
$aboutTheme   = ($aboutTheme ?? 'light') === 'dark' ? 'dark' : 'light';
$aboutBackground = $aboutBackground ?? '';
// Make a URL safe to place inside CSS url('...')
$viAboutCssUrl = static fn (string $u): string =>
    str_replace(["'", '"', '(', ')', '\\', ' '], ['%27', '%22', '%28', '%29', '%5C', '%20'], trim($u));
?>
<style>
#vi-about{
  --bg:linear-gradient(180deg,#F7F3EA,#F2ECDD);--glow:rgba(197,161,91,.16);
  --title:#0B1220;--accent:#8A6A2B;--text:rgba(20,35,59,.88);--line:rgba(197,161,91,.55);
  --pill-bg:rgba(20,35,59,.06);--pill-fg:#14233B;--icon:#8A6A2B;
  --btn-bg:linear-gradient(135deg,#0B1220,#14233B);--btn-fg:#E5CC91;
  position:relative;overflow:hidden;background:var(--bg);color:var(--text);
  border-top:1px solid var(--line);border-bottom:1px solid var(--line);
  padding:4.5rem 1.25rem;transition:background .4s ease,color .3s ease;
}
#vi-about[data-theme="dark"]{
  --bg:radial-gradient(1px 1px at 20% 30%,#E5CC91 50%,transparent 51%),radial-gradient(1px 1px at 70% 20%,#fff 50%,transparent 51%),radial-gradient(1px 1px at 55% 75%,#E5CC91 50%,transparent 51%),linear-gradient(180deg,#0B1220,#14233B);
  --glow:rgba(197,161,91,.22);--title:#E5CC91;--accent:#C5A15B;--text:#D8D2C4;--line:rgba(197,161,91,.5);
  --pill-bg:rgba(197,161,91,.08);--pill-fg:#E5CC91;--icon:#E5CC91;
  --btn-bg:linear-gradient(135deg,#E5CC91,#C5A15B);--btn-fg:#0B1220;
}
#vi-about::before{content:"";position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(700px 380px at 20% 55%,var(--glow),transparent 65%)}
#vi-about .vi-about__bgimg{position:absolute;inset:0;pointer-events:none;background-size:cover;background-position:center;
  background-repeat:no-repeat;opacity:.12;transition:opacity .4s ease}
#vi-about[data-theme="dark"] .vi-about__bgimg{opacity:.38}
#vi-about .vi-about__wrap{position:relative;max-width:72rem;margin:0 auto;display:grid;gap:3rem;align-items:center;grid-template-columns:1fr}
@media(min-width:768px){#vi-about{padding:5.5rem 2rem}#vi-about .vi-about__wrap{grid-template-columns:5fr 6fr}}
@media(min-width:1024px){#vi-about{padding:6.5rem 2rem}#vi-about .vi-about__wrap{gap:5rem}}

/* theme switch */
#vi-about .vi-about__switch{position:absolute;top:1rem;right:1rem;z-index:3;display:inline-flex;align-items:center;gap:.5rem;
  padding:.35rem .8rem;border-radius:999px;border:1px solid var(--line);background:var(--pill-bg);color:var(--pill-fg);
  font:600 .7rem/1 "Inter",sans-serif;letter-spacing:.12em;text-transform:uppercase;cursor:pointer;min-height:2rem}
#vi-about .vi-about__switch:focus-visible{outline:2px solid var(--accent);outline-offset:3px}
#vi-about .vi-about__track{width:2rem;height:1rem;border-radius:999px;background:var(--line);position:relative}
#vi-about .vi-about__track::after{content:"";position:absolute;top:2px;left:2px;width:12px;height:12px;border-radius:50%;
  background:var(--pill-fg);transition:transform .25s ease}
#vi-about[data-theme="dark"] .vi-about__track::after{transform:translateX(16px)}

/* ornate arch */
#vi-about .vi-about__art{display:flex;justify-content:center;padding:14px}
#vi-about .vi-about__arch{position:relative;width:100%;max-width:21rem;aspect-ratio:4/5.4;padding:9px;
  border-radius:999px 999px 18px 18px;background:linear-gradient(145deg,#E5CC91,#C5A15B 55%,#A9823D);
  box-shadow:0 18px 40px -18px rgba(11,18,32,.5)}
#vi-about .vi-about__arch::before{content:"";position:absolute;inset:-12px;border:1px solid var(--line);
  border-radius:999px 999px 26px 26px;pointer-events:none}
#vi-about .vi-about__arch::after{content:"";position:absolute;top:-22px;left:50%;width:14px;height:14px;
  transform:translateX(-50%) rotate(45deg);background:#C5A15B;pointer-events:none}
#vi-about .vi-about__inner{position:relative;width:100%;height:100%;overflow:hidden;border-radius:999px 999px 10px 10px;
  border:3px double rgba(11,18,32,.55);display:flex;align-items:flex-end;justify-content:center;
  background:radial-gradient(circle at 50% 45%,#8A6A2B 0%,#1E3558 32%,#0B1220 78%)}
#vi-about .vi-about__inner img{width:100%;height:100%;object-fit:cover;object-position:center top}
#vi-about .vi-about__figure{width:78%;height:auto;pointer-events:none}
#vi-about .vi-about__tag{position:absolute;top:10px;left:50%;transform:translateX(-50%);font:.55rem "Inter",sans-serif;
  letter-spacing:.18em;text-transform:uppercase;color:rgba(229,204,145,.7);white-space:nowrap}

/* content */
#vi-about .vi-about__eyebrow{display:inline-flex;align-items:center;gap:.75rem;font:600 .75rem "Inter",sans-serif;
  letter-spacing:.24em;text-transform:uppercase;color:var(--accent)}
#vi-about .vi-about__eyebrow::after{content:"";width:2.5rem;height:1px;background:var(--accent)}
#vi-about .vi-about__title{margin-top:1rem;font:600 clamp(2.25rem,5vw,3.5rem)/1.12 "Cormorant Garamond",serif;
  color:var(--title);overflow-wrap:anywhere}
#vi-about .vi-about__title span{display:block;color:var(--accent)}
#vi-about .vi-about__text{margin-top:1rem;font:1rem/1.8 "Inter",sans-serif;color:var(--text)}
#vi-about .vi-about__pillars{display:grid;grid-template-columns:repeat(3,1fr);margin-top:1.75rem;gap:.5rem}
#vi-about .vi-about__pillar{text-align:center;padding:.25rem .5rem;font:500 .85rem/1.35 "Cormorant Garamond",serif;
  color:var(--title);font-size:1.05rem}
#vi-about .vi-about__pillar + .vi-about__pillar{border-left:1px solid var(--line)}
#vi-about .vi-about__pillar svg{width:2.6rem;height:2.6rem;margin:0 auto .5rem;display:block;stroke:var(--icon);fill:none;stroke-width:1.3;
  stroke-linejoin:round;stroke-linecap:round;overflow:visible}
#vi-about .vi-about__pillar svg .fill{fill:var(--icon);stroke:none}
#vi-about .vi-about__pillar svg text{fill:var(--icon);stroke:none;font-family:"Noto Sans Devanagari","Nirmala UI","Mangal",serif;font-weight:700}
#vi-about .vi-about__cta{display:inline-flex;align-items:center;gap:.6rem;margin-top:2rem;padding:.9rem 1.9rem;min-height:3rem;
  border-radius:999px;border:1px solid #C5A15B;background:var(--btn-bg);color:var(--btn-fg);
  font:600 .9rem "Inter",sans-serif;letter-spacing:.04em;text-decoration:none;
  box-shadow:0 10px 24px -14px rgba(197,161,91,.9);transition:transform .25s ease,box-shadow .25s ease}
#vi-about .vi-about__cta svg{width:1rem;height:1rem;transition:transform .25s ease}
#vi-about .vi-about__cta:hover{transform:translateY(-1px);box-shadow:0 14px 28px -12px rgba(197,161,91,1)}
#vi-about .vi-about__cta:hover svg{transform:translateX(3px)}
#vi-about .vi-about__cta:focus-visible{outline:2px solid var(--accent);outline-offset:3px}
#vi-about .vi-about__bar{position:absolute;left:0;right:0;bottom:0;height:2px;
  background:linear-gradient(90deg,transparent,#C5A15B,transparent);pointer-events:none}
@media(max-width:767px){
  #vi-about{padding-top:4rem}
  #vi-about .vi-about__arch{max-width:16rem}
  #vi-about .vi-about__cta{width:100%;justify-content:center}
  #vi-about .vi-about__pillar{font-size:.95rem}
}
@media(prefers-reduced-motion:reduce){
  #vi-about,#vi-about .vi-about__track::after,#vi-about .vi-about__cta,#vi-about .vi-about__cta svg{transition:none}
}
</style>

<section id="about" aria-labelledby="vi-about-title">
<div id="vi-about" data-theme="<?= esc($aboutTheme, 'attr') ?>">

  <?php if ($aboutBackground !== ''): ?>
    <div class="vi-about__bgimg" aria-hidden="true"
         style="background-image:url('<?= esc($viAboutCssUrl($aboutBackground), 'attr') ?>')"></div>
  <?php endif; ?>

  <button type="button" class="vi-about__switch" aria-pressed="<?= $aboutTheme === 'dark' ? 'true' : 'false' ?>"
          aria-label="Switch About section between light and dark appearance">
    <span class="vi-about__switch-label"><?= $aboutTheme === 'dark' ? 'Dark' : 'Light' ?></span>
    <span class="vi-about__track" aria-hidden="true"></span>
  </button>

  <div class="vi-about__wrap">
    <div class="vi-about__art">
      <div class="vi-about__arch">
        <div class="vi-about__inner">
          <?php if ($aboutArtwork !== ''): ?>
            <img src="<?= esc($aboutArtwork, 'attr') ?>" alt="Vedic astrology illustration" loading="lazy" decoding="async">
          <?php else: ?>
            <!-- PLACEHOLDER: replace with approved artwork ($aboutArtwork) -->
            <svg class="vi-about__figure" viewBox="0 0 200 220" aria-hidden="true" focusable="false">
              <g fill="none" stroke="#C5A15B" stroke-width=".8" opacity=".6">
                <circle cx="100" cy="100" r="80"/><circle cx="100" cy="100" r="58"/>
              </g>
              <g fill="#0B1220" stroke="#E5CC91" stroke-width="1">
                <circle cx="100" cy="72" r="14"/>
                <path d="M72 150c0-30 12-52 28-52s28 22 28 52c14 4 30 10 30 22H42c0-12 16-18 30-22z"/>
              </g>
              <g fill="none" stroke="#E5CC91" stroke-width="1" opacity=".85">
                <path d="M100 196c-14-4-22-14-26-24 12 2 22 8 26 24zm0 0c14-4 22-14 26-24-12 2-22 8-26 24zm0 0c-4-16-2-28 0-38 2 10 4 22 0 38z"/>
              </g>
            </svg>
            <span class="vi-about__tag">Artwork placeholder</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="vi-about__content">
      <span class="vi-about__eyebrow">The VedicInsight Approach</span>
      <h2 id="vi-about-title" class="vi-about__title">Ancient Wisdom. <span>Deeper Understanding.</span></h2>

      <p class="vi-about__text">Vedic astrology offers a time-honoured framework for reflecting on who we are and the patterns that shape our choices. VedicInsight draws on this tradition as a lens for self-understanding.</p>
      <p class="vi-about__text">Our approach centres on thoughtful interpretation and personalised guidance, giving attention to your own questions and circumstances.</p>

      <div class="vi-about__pillars">
        <div class="vi-about__pillar">
          <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
            <text x="24" y="38" text-anchor="middle" font-size="40">&#2384;</text>
          </svg>
          Timeless Wisdom
        </div>
        <div class="vi-about__pillar">
          <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
            <path class="fill" d="M24 2c1.6 12 5.4 19.6 22 22-16.6 2.4-20.4 10-22 22-1.6-12-5.4-19.6-22-22C18.6 21.6 22.4 14 24 2z"/>
            <path d="M38 8v6M35 11h6M10 34v5M7.5 36.5h5" stroke-width="1.4"/>
          </svg>
          Personalised Guidance
        </div>
        <div class="vi-about__pillar">
          <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
            <path class="fill" d="M24 8c4 5 5 11 0 20-5-9-4-15 0-20z"/>
            <path d="M24 28c-6-1-11-6-12-14 6 1 10 5 12 14zM24 28c6-1 11-6 12-14-6 1-10 5-12 14z"/>
            <path d="M24 31c-8 0-14-4-18-10 7-1 13 2 18 10zM24 31c8 0 14-4 18-10-7-1-13 2-18 10z"/>
            <path d="M10 37c8 5 20 5 28 0"/>
          </svg>
          Thoughtful Insight
        </div>
      </div>

      <a href="<?= esc($aboutCtaUrl, 'attr') ?>" class="vi-about__cta">
        Discover Our Approach
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
  </div>
  <div class="vi-about__bar" aria-hidden="true"></div>
</div>
</section>

<script>
(function () {
  var root = document.getElementById('vi-about');
  if (!root) return;
  var btn = root.querySelector('.vi-about__switch');
  var label = root.querySelector('.vi-about__switch-label');
  var KEY = 'vi-about-theme';
  function apply(t) {
    root.setAttribute('data-theme', t);
    btn.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false');
    label.textContent = t === 'dark' ? 'Dark' : 'Light';
  }
  try { var saved = localStorage.getItem(KEY); if (saved === 'dark' || saved === 'light') apply(saved); } catch (e) {}
  btn.addEventListener('click', function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    apply(next);
    try { localStorage.setItem(KEY, next); } catch (e) {}
  });
})();
</script>