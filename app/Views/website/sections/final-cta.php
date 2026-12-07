<!-- final-cta section placeholder -->
<?php
/**
 * Final CTA section — VedicInsight homepage.
 * File: app/Views/website/sections/final-cta.php
 *
 * Editable values (override by passing data to view('website/sections/final-cta', [...])):
 *   $ctaServicesUrl : primary CTA destination (section anchor on the homepage)
 *   $ctaConsultUrl  : secondary CTA destination (no consultation route exists yet -> '#')
 */
$ctaServicesUrl = $ctaServicesUrl ?? '#services';
$ctaConsultUrl  = $ctaConsultUrl ?? '#'; // TEMPORARY placeholder until a consultation route exists.

/**
 * Builds the inline SVG mandala (decorative only).
 * Kept as a closure so it adds nothing to the global function namespace.
 */
$viFinalMandala = static function (string $uid): string {
    $out  = '<svg class="vi-fcta__mandala-svg" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">';
    $out .= '<defs><linearGradient id="' . $uid . '-g" x1="0" y1="0" x2="1" y2="1">'
          . '<stop offset="0" stop-color="#E5CC91"/><stop offset="1" stop-color="#C5A15B"/></linearGradient></defs>';
    $out .= '<g stroke="url(#' . $uid . '-g)" stroke-width="1">';
    // Concentric rings
    foreach ([196, 178, 150, 118, 86, 54, 24] as $r) {
        $out .= '<circle cx="200" cy="200" r="' . $r . '"/>';
    }
    // Fine dotted ring
    $out .= '<circle cx="200" cy="200" r="188" stroke-dasharray="2 7"/>';
    // Outer petals (24)
    for ($i = 0; $i < 24; $i++) {
        $a = $i * 15;
        $out .= '<path transform="rotate(' . $a . ' 200 200)" d="M200 22 C 212 52, 212 78, 200 100 C 188 78, 188 52, 200 22 Z"/>';
    }
    // Inner petals (12)
    for ($i = 0; $i < 12; $i++) {
        $a = $i * 30 + 15;
        $out .= '<path transform="rotate(' . $a . ' 200 200)" d="M200 100 C 214 120, 214 142, 200 160 C 186 142, 186 120, 200 100 Z"/>';
    }
    // Radial spokes (8)
    for ($i = 0; $i < 8; $i++) {
        $a = $i * 45;
        $out .= '<line transform="rotate(' . $a . ' 200 200)" x1="200" y1="24" x2="200" y2="176"/>';
    }
    // Yantra-style inner squares
    $out .= '<rect x="162" y="162" width="76" height="76"/>';
    $out .= '<rect x="162" y="162" width="76" height="76" transform="rotate(45 200 200)"/>';
    $out .= '</g></svg>';
    return $out;
};
?>

<section id="vi-final-cta" class="vi-fcta relative isolate" aria-labelledby="vi-fcta-heading">

    <!-- Decorative layer (behind content, never interactive) -->
    <div class="vi-fcta__bg" aria-hidden="true">
        <div class="vi-fcta__glow"></div>
        <div class="vi-fcta__mandala vi-fcta__mandala--center"><?= $viFinalMandala('vifc-c') ?></div>
        <div class="vi-fcta__mandala vi-fcta__mandala--left"><?= $viFinalMandala('vifc-l') ?></div>
        <div class="vi-fcta__mandala vi-fcta__mandala--right"><?= $viFinalMandala('vifc-r') ?></div>
    </div>

    <!-- Top ornamental separator -->
    <div class="vi-fcta__rule vi-fcta__rule--top" aria-hidden="true">
        <span class="vi-fcta__rule-line"></span>
        <svg class="vi-fcta__rule-gem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7z"/></svg>
        <span class="vi-fcta__rule-line"></span>
    </div>

    <div class="vi-fcta__inner">
        <div class="vi-fcta__frame">
            <span class="vi-fcta__corner vi-fcta__corner--tl" aria-hidden="true"></span>
            <span class="vi-fcta__corner vi-fcta__corner--tr" aria-hidden="true"></span>
            <span class="vi-fcta__corner vi-fcta__corner--bl" aria-hidden="true"></span>
            <span class="vi-fcta__corner vi-fcta__corner--br" aria-hidden="true"></span>

            <p class="vi-fcta__eyebrow"><?= esc('YOUR JOURNEY TOWARDS CLARITY') ?></p>

            <div class="vi-fcta__divider" aria-hidden="true">
                <span></span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/></svg>
                <span></span>
            </div>

            <h2 id="vi-fcta-heading" class="vi-fcta__heading"><?= esc('Take the First Step Towards Deeper Understanding') ?></h2>

            <p class="vi-fcta__text"><?= esc("Explore how Vedic astrology can offer thoughtful perspectives on life's important questions and help you understand your path with greater clarity.") ?></p>

            <div class="vi-fcta__actions">
                <a href="<?= esc($ctaServicesUrl, 'attr') ?>" class="vi-fcta__btn vi-fcta__btn--primary"><?= esc('Explore Our Services') ?></a>
                <a href="<?= esc($ctaConsultUrl, 'attr') ?>" class="vi-fcta__btn vi-fcta__btn--secondary"><?= esc('Book a Consultation') ?></a>
            </div>
        </div>
    </div>

    <!-- Bottom ornamental separator -->
    <div class="vi-fcta__rule vi-fcta__rule--bottom" aria-hidden="true">
        <span class="vi-fcta__rule-line"></span>
    </div>
</section>

<style>
    #vi-final-cta {
        --vi-fcta-navy: #0B1220;
        --vi-fcta-royal: #14233B;
        --vi-fcta-gold: #C5A15B;
        --vi-fcta-champagne: #E5CC91;
        --vi-fcta-ivory: #F7F3EA;
        --vi-fcta-beige: #B9B2A5;

        position: relative;
        overflow: hidden;
        overflow: clip;
        background:
            linear-gradient(180deg, var(--vi-fcta-navy) 0%, #101c31 45%, var(--vi-fcta-navy) 100%);
        color: var(--vi-fcta-ivory);
        padding: clamp(4rem, 9vw, 7.5rem) 1.25rem;
        font-family: "Inter", sans-serif;
        box-sizing: border-box;
    }
    #vi-final-cta *, #vi-final-cta *::before, #vi-final-cta *::after { box-sizing: border-box; }

    /* ---------- Decorative background ---------- */
    #vi-final-cta .vi-fcta__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden;
    }
    #vi-final-cta .vi-fcta__glow {
        position: absolute; left: 50%; top: 50%;
        width: min(900px, 140vw); height: min(560px, 90vw);
        transform: translate(-50%, -50%);
        background: radial-gradient(ellipse at center, rgba(197,161,91,.20) 0%, rgba(197,161,91,.07) 38%, rgba(197,161,91,0) 70%);
    }
    #vi-final-cta .vi-fcta__mandala { position: absolute; pointer-events: none; }
    #vi-final-cta .vi-fcta__mandala-svg { width: 100%; height: 100%; display: block; }
    #vi-final-cta .vi-fcta__mandala--center {
        left: 50%; top: 50%; width: min(760px, 120vw); aspect-ratio: 1;
        transform: translate(-50%, -50%); opacity: .08;
    }
    #vi-final-cta .vi-fcta__mandala--left {
        left: -140px; bottom: -150px; width: 380px; aspect-ratio: 1; opacity: .12;
    }
    #vi-final-cta .vi-fcta__mandala--right {
        right: -140px; top: -150px; width: 380px; aspect-ratio: 1; opacity: .12;
    }

    /* ---------- Ornamental rules ---------- */
    #vi-final-cta .vi-fcta__rule {
        position: absolute; left: 0; right: 0; z-index: 1; display: flex;
        align-items: center; justify-content: center; gap: .9rem; pointer-events: none;
        color: var(--vi-fcta-gold);
    }
    #vi-final-cta .vi-fcta__rule--top { top: 0; transform: translateY(-50%); }
    #vi-final-cta .vi-fcta__rule--bottom { bottom: 0; }
    #vi-final-cta .vi-fcta__rule-line {
        display: block; height: 1px; flex: 1 1 0;
        background: linear-gradient(90deg, transparent, var(--vi-fcta-gold));
    }
    #vi-final-cta .vi-fcta__rule-line:last-child { background: linear-gradient(90deg, var(--vi-fcta-gold), transparent); }
    #vi-final-cta .vi-fcta__rule--bottom .vi-fcta__rule-line {
        background: linear-gradient(90deg, transparent, rgba(197,161,91,.7), transparent);
    }
    #vi-final-cta .vi-fcta__rule-gem { width: 22px; height: 22px; flex: none; background: var(--vi-fcta-navy); padding: 2px; }
    #vi-final-cta .vi-fcta__rule--top { top: 0; transform: none; }
    #vi-final-cta .vi-fcta__rule--top .vi-fcta__rule-line { opacity: .9; }
    #vi-final-cta .vi-fcta__rule--top { top: 0; margin-top: 0; padding-top: 0; }
    #vi-final-cta .vi-fcta__rule--top .vi-fcta__rule-gem { position: relative; top: 0; }

    /* ---------- Content frame ---------- */
    #vi-final-cta .vi-fcta__inner {
        position: relative; z-index: 2; max-width: 62rem; margin: 0 auto;
    }
    #vi-final-cta .vi-fcta__frame {
        position: relative; text-align: center;
        padding: clamp(2.5rem, 6vw, 4.5rem) clamp(1.25rem, 5vw, 4rem);
        border: 1px solid rgba(197,161,91,.38);
        border-radius: 1.25rem;
        background: linear-gradient(160deg, rgba(20,35,59,.78), rgba(11,18,32,.82));
        box-shadow: inset 0 0 0 6px rgba(11,18,32,.9), inset 0 0 0 7px rgba(197,161,91,.18);
    }
    #vi-final-cta .vi-fcta__corner {
        position: absolute; width: 34px; height: 34px; pointer-events: none;
        border: 1.5px solid var(--vi-fcta-gold);
    }
    #vi-final-cta .vi-fcta__corner--tl { top: 14px; left: 14px; border-right: 0; border-bottom: 0; border-top-left-radius: 10px; }
    #vi-final-cta .vi-fcta__corner--tr { top: 14px; right: 14px; border-left: 0; border-bottom: 0; border-top-right-radius: 10px; }
    #vi-final-cta .vi-fcta__corner--bl { bottom: 14px; left: 14px; border-right: 0; border-top: 0; border-bottom-left-radius: 10px; }
    #vi-final-cta .vi-fcta__corner--br { bottom: 14px; right: 14px; border-left: 0; border-top: 0; border-bottom-right-radius: 10px; }

    /* ---------- Typography ---------- */
    #vi-final-cta .vi-fcta__eyebrow {
        margin: 0; color: var(--vi-fcta-gold); font-size: .78rem; font-weight: 600;
        letter-spacing: .28em; text-transform: uppercase; line-height: 1.6;
    }
    #vi-final-cta .vi-fcta__divider {
        display: flex; align-items: center; justify-content: center; gap: .75rem;
        margin: 1.1rem auto 1.4rem; color: var(--vi-fcta-gold); max-width: 15rem;
    }
    #vi-final-cta .vi-fcta__divider span {
        flex: 1 1 0; height: 1px; background: linear-gradient(90deg, transparent, var(--vi-fcta-gold));
    }
    #vi-final-cta .vi-fcta__divider span:last-child { background: linear-gradient(90deg, var(--vi-fcta-gold), transparent); }
    #vi-final-cta .vi-fcta__divider svg { width: 20px; height: 20px; flex: none; }

    #vi-final-cta .vi-fcta__heading {
        margin: 0 auto; max-width: 20ch;
        font-family: "Cormorant Garamond", serif; font-weight: 600;
        font-size: clamp(2.1rem, 5.4vw, 3.9rem); line-height: 1.12; letter-spacing: .005em;
        color: var(--vi-fcta-champagne);
        text-wrap: balance;
        overflow-wrap: break-word;
        background: linear-gradient(180deg, #F3E3B5 0%, #E5CC91 50%, #C5A15B 100%);
        -webkit-background-clip: text; background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    #vi-final-cta .vi-fcta__text {
        margin: 1.5rem auto 0; max-width: 40rem;
        color: var(--vi-fcta-beige); font-size: clamp(1rem, 1.6vw, 1.12rem); line-height: 1.75;
        text-wrap: pretty;
    }

    /* ---------- Buttons ---------- */
    #vi-final-cta .vi-fcta__actions {
        display: flex; flex-direction: column; align-items: stretch; gap: .9rem;
        margin: 2.25rem auto 0; max-width: 22rem;
    }
    #vi-final-cta .vi-fcta__btn {
        display: inline-flex; align-items: center; justify-content: center;
        min-height: 3.2rem; padding: .85rem 1.9rem; border-radius: 999px;
        font-size: .98rem; font-weight: 600; letter-spacing: .03em; text-decoration: none;
        text-align: center; cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, color .2s ease, border-color .2s ease;
    }
    #vi-final-cta .vi-fcta__btn:focus-visible {
        outline: 2px solid var(--vi-fcta-champagne); outline-offset: 3px;
    }
    #vi-final-cta .vi-fcta__btn--primary {
        color: var(--vi-fcta-navy);
        background: linear-gradient(135deg, #F0DDA6 0%, #E5CC91 35%, #C5A15B 100%);
        border: 1px solid #E5CC91;
        box-shadow: 0 6px 22px rgba(197,161,91,.22);
    }
    #vi-final-cta .vi-fcta__btn--primary:hover {
        transform: translateY(-2px); box-shadow: 0 10px 28px rgba(197,161,91,.34);
        background: linear-gradient(135deg, #F7E8B8 0%, #ECD59B 40%, #D2AE68 100%);
    }
    #vi-final-cta .vi-fcta__btn--primary:active { transform: translateY(0); box-shadow: 0 4px 14px rgba(197,161,91,.25); }
    #vi-final-cta .vi-fcta__btn--secondary {
        color: var(--vi-fcta-champagne); background: transparent;
        border: 1px solid rgba(197,161,91,.7);
    }
    #vi-final-cta .vi-fcta__btn--secondary:hover {
        background: rgba(197,161,91,.12); border-color: var(--vi-fcta-champagne); color: #F3E3B5;
        transform: translateY(-2px);
    }
    #vi-final-cta .vi-fcta__btn--secondary:active { transform: translateY(0); }

    /* ---------- Responsive ---------- */
    @media (min-width: 40rem) {
        #vi-final-cta .vi-fcta__actions {
            flex-direction: row; justify-content: center; max-width: none; gap: 1.1rem;
        }
        #vi-final-cta .vi-fcta__btn { min-width: 14.5rem; }
    }
    @media (min-width: 64rem) {
        #vi-final-cta .vi-fcta__mandala--left { left: -90px; bottom: -110px; width: 460px; }
        #vi-final-cta .vi-fcta__mandala--right { right: -90px; top: -110px; width: 460px; }
    }
    @media (max-width: 30rem) {
        #vi-final-cta { padding-left: .9rem; padding-right: .9rem; }
        #vi-final-cta .vi-fcta__corner { width: 24px; height: 24px; top: auto; }
        #vi-final-cta .vi-fcta__corner--tl, #vi-final-cta .vi-fcta__corner--tr { top: 10px; }
        #vi-final-cta .vi-fcta__corner--bl, #vi-final-cta .vi-fcta__corner--br { bottom: 10px; }
        #vi-final-cta .vi-fcta__corner--tl, #vi-final-cta .vi-fcta__corner--bl { left: 10px; }
        #vi-final-cta .vi-fcta__corner--tr, #vi-final-cta .vi-fcta__corner--br { right: 10px; }
        #vi-final-cta .vi-fcta__eyebrow { letter-spacing: .2em; font-size: .72rem; }
    }

    /* Indian-script friendly line heights for translated content */
    :lang(hi) #vi-final-cta .vi-fcta__heading, :lang(mr) #vi-final-cta .vi-fcta__heading,
    :lang(kn) #vi-final-cta .vi-fcta__heading, :lang(ta) #vi-final-cta .vi-fcta__heading,
    :lang(te) #vi-final-cta .vi-fcta__heading, :lang(ml) #vi-final-cta .vi-fcta__heading { line-height: 1.35; }

    @media (prefers-reduced-motion: reduce) {
        #vi-final-cta .vi-fcta__btn { transition: none; }
        #vi-final-cta .vi-fcta__btn:hover { transform: none; }
    }
</style>