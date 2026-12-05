<!-- how-it-works section placeholder -->
 <?php
/**
 * Section: Why Choose VedicInsight
 * File: app/Views/website/sections/why-choose-us.php
 *
 * Content is kept in the arrays below so it can be edited or moved to
 * language files (lang('Website.why_...')) later without touching markup.
 */

$whyHeading = [
    'eyebrow' => 'THE VEDICINSIGHT DIFFERENCE',
    'title'   => 'Why Choose VedicInsight?',
    'text'    => 'A thoughtful approach to Vedic astrology, focused on understanding, clarity and personalised guidance.',
];

// Inline SVG line icons (24x24 grid, stroke only). Not user input, so output unescaped.
$whyFeatures = [
    [
        'title' => 'Rooted in Vedic Tradition',
        'text'  => 'Draws upon the principles and traditional framework of Vedic astrology.',
        'tone'  => 'navy',
        'icon'  => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>',
    ],
    [
        'title' => 'Personalised Interpretation',
        'text'  => 'Astrological insights are presented with attention to the individual\'s questions and circumstances.',
        'tone'  => 'royal',
        'icon'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>',
    ],
    [
        'title' => 'Clear and Thoughtful Guidance',
        'text'  => 'Present complex astrological concepts in a way that is easier to understand.',
        'tone'  => 'indigo',
        'icon'  => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
    ],
    [
        'title' => 'Confidential Consultations',
        'text'  => 'Treat personal questions and consultation discussions with discretion and respect.',
        'tone'  => 'indigo',
        'icon'  => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
    ],
    [
        'title' => 'Multiple Areas of Guidance',
        'text'  => 'Explore different aspects of life through the available astrology services.',
        'tone'  => 'navy',
        'icon'  => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
    ],
    [
        'title' => 'A Respectful Approach',
        'text'  => 'Provide guidance without fear-based messaging, pressure or exaggerated promises.',
        'tone'  => 'royal',
        'icon'  => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    ],
];
?>

<section id="vi-why" class="vi-why relative overflow-hidden" aria-labelledby="vi-why-title">

    <!-- Decorative background (behind content, non-interactive) -->
    <div class="vi-why__bg" aria-hidden="true">
        <svg class="vi-why__yantra" viewBox="0 0 400 400" fill="none" stroke="currentColor" stroke-width="1">
            <circle cx="200" cy="200" r="190"/>
            <circle cx="200" cy="200" r="150"/>
            <circle cx="200" cy="200" r="110"/>
            <polygon points="200,30 347,285 53,285"/>
            <polygon points="200,370 53,115 347,115"/>
            <circle cx="200" cy="200" r="8"/>
        </svg>
    </div>

    <div class="relative mx-auto w-full max-w-[1200px] px-5 py-16 sm:px-8 md:py-20 lg:py-24">

        <!-- Heading -->
        <header class="mx-auto max-w-2xl text-center">
            <p class="vi-why__eyebrow"><?= esc($whyHeading['eyebrow']) ?></p>
            <h2 id="vi-why-title" class="vi-why__title"><?= esc($whyHeading['title']) ?></h2>
            <div class="vi-why__divider" aria-hidden="true"><span></span></div>
            <p class="vi-why__lead"><?= esc($whyHeading['text']) ?></p>
        </header>

        <!-- Feature blocks -->
        <ul class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:mt-16 lg:grid-cols-3 lg:gap-6">
            <?php foreach ($whyFeatures as $feature): ?>
                <li class="vi-why__item" data-tone="<?= esc($feature['tone'], 'attr') ?>">
                    <span class="vi-why__corner vi-why__corner--tl" aria-hidden="true"></span>
                    <span class="vi-why__corner vi-why__corner--br" aria-hidden="true"></span>

                    <span class="vi-why__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <?= $feature['icon'] ?>
                        </svg>
                    </span>

                    <h3 class="vi-why__item-title"><?= esc($feature['title']) ?></h3>
                    <p class="vi-why__item-text"><?= esc($feature['text']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>

<style>
    /* All selectors are scoped to #vi-why / .vi-why__* to avoid leaking into other sections. */
    #vi-why {
        background:
            radial-gradient(60% 45% at 50% 0%, rgba(197, 161, 91, 0.10), transparent 70%),
            linear-gradient(180deg, #0B1220 0%, #14233B 55%, #0B1220 100%);
        border-top: 1px solid rgba(197, 161, 91, 0.25);
        border-bottom: 1px solid rgba(197, 161, 91, 0.25);
        color: #F7F3EA;
    }

    #vi-why .vi-why__bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }
    #vi-why .vi-why__yantra {
        position: absolute;
        right: -140px;
        top: 50%;
        width: min(620px, 90vw);
        transform: translateY(-50%);
        color: #C5A15B;
        opacity: 0.07;
    }

    #vi-why .vi-why__eyebrow {
        font-family: var(--font-body, "Inter", sans-serif);
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.22em;
        color: #C5A15B;
    }
    #vi-why .vi-why__title {
        margin-top: 0.75rem;
        font-family: var(--font-heading, "Cormorant Garamond", serif);
        font-size: clamp(2.125rem, 5vw, 3.25rem);
        font-weight: 600;
        line-height: 1.1;
        color: #E5CC91;
    }
    #vi-why .vi-why__divider {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 1.25rem auto;
        width: 140px;
        height: 9px;
        background: linear-gradient(90deg, transparent, rgba(197, 161, 91, 0.7) 40%, rgba(197, 161, 91, 0.7) 60%, transparent) center / 100% 1px no-repeat;
    }
    #vi-why .vi-why__divider span {
        width: 9px;
        height: 9px;
        background: #C5A15B;
        transform: rotate(45deg);
        box-shadow: 0 0 0 4px #101c33;
    }
    #vi-why .vi-why__lead {
        font-family: var(--font-body, "Inter", sans-serif);
        font-size: 1.0625rem;
        line-height: 1.75;
        color: #B9B2A5;
    }

    /* Blocks */
    #vi-why .vi-why__item {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 15rem;
        padding: 2rem 1.75rem;
        border-radius: 14px;
        border: 1px solid rgba(197, 161, 91, 0.28);
        transition: border-color 0.25s ease, transform 0.25s ease;
    }
    #vi-why .vi-why__item[data-tone="navy"] {
        background: linear-gradient(160deg, #0f1a2e 0%, #0B1220 100%);
    }
    #vi-why .vi-why__item[data-tone="royal"] {
        background: linear-gradient(160deg, #1a2d4a 0%, #14233B 100%);
    }
    #vi-why .vi-why__item[data-tone="indigo"] {
        background: linear-gradient(160deg, #1c2250 0%, #121a3a 100%);
    }
    #vi-why .vi-why__item:hover {
        border-color: rgba(229, 204, 145, 0.6);
        transform: translateY(-3px);
    }

    /* Ornamental corners */
    #vi-why .vi-why__corner {
        position: absolute;
        width: 18px;
        height: 18px;
        pointer-events: none;
        border-color: #C5A15B;
        border-style: solid;
        border-width: 0;
        opacity: 0.8;
    }
    #vi-why .vi-why__corner--tl { top: 8px; left: 8px; border-top-width: 1px; border-left-width: 1px; border-top-left-radius: 6px; }
    #vi-why .vi-why__corner--br { bottom: 8px; right: 8px; border-bottom-width: 1px; border-right-width: 1px; border-bottom-right-radius: 6px; }

    /* Icon container: gold-ringed diamond with an upright icon */
    #vi-why .vi-why__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        margin-bottom: 1.25rem;
        border-radius: 50%;
        color: #E5CC91;
        background: radial-gradient(circle at 30% 30%, rgba(197, 161, 91, 0.22), rgba(197, 161, 91, 0.05));
        border: 1px solid rgba(197, 161, 91, 0.55);
        box-shadow: inset 0 0 0 4px rgba(11, 18, 32, 0.6);
    }

    #vi-why .vi-why__item-title {
        font-family: var(--font-heading, "Cormorant Garamond", serif);
        font-size: 1.5rem;
        font-weight: 600;
        line-height: 1.2;
        color: #E5CC91;
    }
    #vi-why .vi-why__item-text {
        margin-top: 0.625rem;
        font-family: var(--font-body, "Inter", sans-serif);
        font-size: 0.9375rem;
        line-height: 1.7;
        color: #D9D3C7;
    }

    @media (max-width: 639px) {
        #vi-why .vi-why__item { min-height: 0; padding: 1.75rem 1.5rem; }
        #vi-why .vi-why__yantra { right: -220px; }
    }

    @media (prefers-reduced-motion: reduce) {
        #vi-why .vi-why__item { transition: none; }
        #vi-why .vi-why__item:hover { transform: none; }
    }
</style>