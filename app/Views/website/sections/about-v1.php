<!-- about section placeholder -->
 <?php
/**
 * ABOUT VEDICINSIGHT SECTION
 * File: app/Views/website/sections/about.php
 *
 * Editable data (all optional overrides via view($name, $data)):
 *   $aboutArtwork : URL/path of approved artwork. When empty, a placeholder
 *                   mandala is shown (artwork pending – see pending-content.md).
 *   $aboutCtaUrl  : CTA destination. Temporary '#' (no route exists yet).
 */
$aboutArtwork = $aboutArtwork ?? '';
$aboutCtaUrl  = $aboutCtaUrl  ?? '#';
?>

<style>
#vi-about {
    --vi-navy: #0B1220;
    --vi-royal: #14233B;
    --vi-gold: #C5A15B;
    --vi-gold-deep: #8A6A2B;      /* darker gold for text on ivory (contrast) */
    --vi-champagne: #E5CC91;
    --vi-ivory: #F7F3EA;
    position: relative;
    overflow: hidden;             /* prevents decorative overflow */
    background:
        radial-gradient(900px 420px at 85% 0%, rgba(197,161,91,.14), transparent 60%),
        linear-gradient(180deg, #F7F3EA 0%, #F2ECDD 100%);
    border-top: 1px solid rgba(197,161,91,.55);
    border-bottom: 1px solid rgba(197,161,91,.35);
    padding: 4.5rem 1.25rem;
    color: var(--vi-royal);
}
#vi-about .vi-about__wrap {
    max-width: 72rem;
    margin: 0 auto;
    display: grid;
    gap: 3rem;
    align-items: center;
    grid-template-columns: 1fr;
}
@media (min-width: 768px) {
    #vi-about { padding: 5.5rem 2rem; }
    #vi-about .vi-about__wrap { grid-template-columns: 5fr 6fr; gap: 3rem; }
}
@media (min-width: 1024px) {
    #vi-about { padding: 6.5rem 2rem; }
    #vi-about .vi-about__wrap { gap: 5rem; }
}

/* ---------- Artwork: ornate arch ---------- */
#vi-about .vi-about__art {
    display: flex;
    justify-content: center;
}
#vi-about .vi-about__arch {
    position: relative;
    width: 100%;
    max-width: 22rem;
    aspect-ratio: 4 / 5;
    padding: 10px;
    border-radius: 999px 999px 22px 22px;
    background: linear-gradient(145deg, var(--vi-champagne), var(--vi-gold) 55%, #A9823D);
    box-shadow: 0 18px 40px -18px rgba(11,18,32,.45);
}
#vi-about .vi-about__arch::before {      /* outer fine ornamental line */
    content: "";
    position: absolute;
    inset: -12px;
    border: 1px solid rgba(197,161,91,.6);
    border-radius: 999px 999px 30px 30px;
    pointer-events: none;
}
#vi-about .vi-about__arch-inner {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: 999px 999px 14px 14px;
    background:
        radial-gradient(circle at 50% 42%, #1E3558 0%, var(--vi-royal) 45%, var(--vi-navy) 100%);
    border: 1px solid rgba(11,18,32,.6);
    display: flex;
    align-items: center;
    justify-content: center;
}
#vi-about .vi-about__arch-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;           /* arch crops, never distorts */
    object-position: center top;
}
#vi-about .vi-about__mandala {
    width: 82%;
    height: auto;
    pointer-events: none;
}
#vi-about .vi-about__art-tag {
    position: absolute;
    bottom: 14px;
    left: 50%;
    transform: translateX(-50%);
    font-size: .625rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: rgba(229,204,145,.7);
    white-space: nowrap;
}

/* ---------- Content ---------- */
#vi-about .vi-about__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: .75rem;
    font-size: .75rem;
    font-weight: 600;
    letter-spacing: .24em;
    text-transform: uppercase;
    color: var(--vi-gold-deep);
}
#vi-about .vi-about__eyebrow::before {
    content: "";
    width: 2rem;
    height: 1px;
    background: var(--vi-gold);
}
#vi-about .vi-about__title {
    margin-top: 1rem;
    font-family: "Cormorant Garamond", serif;
    font-weight: 600;
    line-height: 1.12;
    font-size: clamp(2.25rem, 5vw, 3.5rem);
    color: var(--vi-navy);
    overflow-wrap: anywhere;
}
#vi-about .vi-about__title span { color: var(--vi-gold-deep); display: block; }
#vi-about .vi-about__divider {
    display: flex;
    align-items: center;
    gap: .6rem;
    margin: 1.5rem 0;
}
#vi-about .vi-about__divider i {
    display: block;
    height: 1px;
    width: 3.5rem;
    background: linear-gradient(90deg, var(--vi-gold), transparent);
}
#vi-about .vi-about__divider b {
    width: 7px;
    height: 7px;
    transform: rotate(45deg);
    background: var(--vi-gold);
}
#vi-about .vi-about__text {
    font-family: "Inter", sans-serif;
    font-size: 1rem;
    line-height: 1.8;
    color: rgba(20,35,59,.88);
}
#vi-about .vi-about__text + .vi-about__text { margin-top: 1rem; }

/* ---------- CTA ---------- */
#vi-about .vi-about__cta {
    display: inline-flex;
    align-items: center;
    gap: .6rem;
    margin-top: 2rem;
    padding: .9rem 1.75rem;
    min-height: 3rem;
    border-radius: 999px;
    border: 1px solid var(--vi-gold);
    background: linear-gradient(135deg, var(--vi-navy), var(--vi-royal));
    color: var(--vi-champagne);
    font-family: "Inter", sans-serif;
    font-size: .9rem;
    font-weight: 600;
    letter-spacing: .04em;
    text-decoration: none;
    transition: transform .25s ease, box-shadow .25s ease, background .25s ease, color .25s ease;
}
#vi-about .vi-about__cta svg { width: 1rem; height: 1rem; transition: transform .25s ease; }
#vi-about .vi-about__cta:hover {
    background: linear-gradient(135deg, var(--vi-champagne), var(--vi-gold));
    color: var(--vi-navy);
    box-shadow: 0 10px 24px -12px rgba(11,18,32,.6);
    transform: translateY(-1px);
}
#vi-about .vi-about__cta:hover svg { transform: translateX(3px); }
#vi-about .vi-about__cta:active { transform: translateY(0); }
#vi-about .vi-about__cta:focus-visible {
    outline: 2px solid var(--vi-gold-deep);
    outline-offset: 3px;
}

@media (max-width: 767px) {
    #vi-about .vi-about__arch { max-width: 17rem; }
    #vi-about .vi-about__content { text-align: left; }
    #vi-about .vi-about__cta { width: 100%; justify-content: center; }
}
@media (prefers-reduced-motion: reduce) {
    #vi-about .vi-about__cta,
    #vi-about .vi-about__cta svg { transition: none; }
}
</style>

<section id="about" class="vi-about" aria-labelledby="vi-about-title">
    <div id="vi-about">
        <div class="vi-about__wrap">

            <!-- Left: arch artwork -->
            <div class="vi-about__art">
                <div class="vi-about__arch">
                    <div class="vi-about__arch-inner">
                        <?php if ($aboutArtwork !== ''): ?>
                            <img src="<?= esc($aboutArtwork, 'attr') ?>"
                                 alt="Vedic astrology illustration"
                                 loading="lazy" decoding="async">
                        <?php else: ?>
                            <!-- PLACEHOLDER: replace with approved artwork ($aboutArtwork) -->
                            <svg class="vi-about__mandala" viewBox="0 0 200 200" fill="none"
                                 stroke="#C5A15B" stroke-width="0.8" aria-hidden="true" focusable="false">
                                <circle cx="100" cy="100" r="92" opacity=".55"/>
                                <circle cx="100" cy="100" r="78" opacity=".8"/>
                                <circle cx="100" cy="100" r="44" opacity=".8"/>
                                <circle cx="100" cy="100" r="16" fill="#E5CC91" fill-opacity=".25"/>
                                <?php for ($i = 0; $i < 12; $i++): $a = $i * 30; ?>
                                    <path d="M100 8 L106 40 L100 56 L94 40 Z" stroke="#E5CC91"
                                          transform="rotate(<?= $a ?> 100 100)" opacity=".85"/>
                                    <line x1="100" y1="22" x2="100" y2="56"
                                          transform="rotate(<?= $a + 15 ?> 100 100)" opacity=".45"/>
                                <?php endfor; ?>
                                <polygon points="100,56 140,122 60,122" opacity=".7"/>
                                <polygon points="100,144 60,78 140,78" opacity=".7"/>
                            </svg>
                            <span class="vi-about__art-tag">Artwork placeholder</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right: content -->
            <div class="vi-about__content">
                <span class="vi-about__eyebrow">The VedicInsight Approach</span>
                <h2 id="vi-about-title" class="vi-about__title">
                    Ancient Wisdom. <span>Deeper Understanding.</span>
                </h2>
                <div class="vi-about__divider" aria-hidden="true"><i></i><b></b><i style="transform:scaleX(-1)"></i></div>

                <p class="vi-about__text">
                    Vedic astrology offers a time-honoured framework for reflecting on who we are,
                    the patterns that shape our choices and the themes that run through our lives.
                    VedicInsight draws on this tradition as a lens for self-understanding.
                </p>
                <p class="vi-about__text">
                    Our approach centres on thoughtful interpretation and personalised guidance,
                    giving attention to your own questions and circumstances rather than
                    one-size-fits-all answers.
                </p>
                <p class="vi-about__text">
                    Whether you are exploring a significant decision or simply seeking greater
                    clarity, VedicInsight is here to support you in considering life&rsquo;s important
                    questions with perspective and care.
                </p>

                <a href="<?= esc($aboutCtaUrl, 'attr') ?>" class="vi-about__cta">
                    Discover Our Approach
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>

        </div>
    </div>
</section>