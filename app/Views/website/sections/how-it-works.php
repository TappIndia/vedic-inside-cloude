<!-- how-it-works section placeholder -->
 <?php
/**
 * Section: Why Choose VedicInsight
 * File: app/Views/website/sections/why-choose-us.php
 * Layout follows the 08-why-choose-vedicinsight mockup. Wording follows the approved Prompt 10 content.
 */

$whyHeading = [
    'title' => 'Why Choose VedicInsight?',
    'text'  => 'A thoughtful approach to Vedic astrology, focused on understanding, clarity and personalised guidance.',
];

// Icons are trusted inline SVG (24x24, stroke only) or a text glyph; printed unescaped.
$svg = static fn (string $inner): string =>
    '<svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">' . $inner . '</svg>';

$whyFeatures = [
    [
        'title' => 'Rooted in Vedic Tradition',
        'text'  => 'Draws upon the principles and traditional framework of Vedic astrology.',
        'icon'  => '<span class="vi-why__om">&#x0950;</span>',
    ],
    [
        'title' => 'Personalised Interpretation',
        'text'  => 'Insights are presented with attention to your questions and circumstances.',
        'icon'  => $svg('<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>'),
    ],
    [
        'title' => 'Confidential Consultations',
        'text'  => 'Personal questions are treated with discretion and respect.',
        'icon'  => $svg('<path d="M12 3 4 6v6c0 4.5 3.4 7.7 8 9 4.6-1.3 8-4.5 8-9V6l-8-3Z"/><rect x="9" y="11" width="6" height="5" rx="1"/><path d="M10 11V9.5a2 2 0 0 1 4 0V11"/>'),
    ],
    [
        'title' => 'Clear and Thoughtful Guidance',
        'text'  => 'Complex astrological concepts explained in a way that is easier to understand.',
        'icon'  => $svg('<path d="M3 11a6 5 0 0 1 12 0 6 5 0 0 1-12 0Z"/><path d="M6 15.5 4.5 19l4-2"/><path d="M15 9.5a5.5 4.5 0 0 1 6 4.5c0 1.6-.9 3-2.3 3.8L20 20.5l-3.6-1.6"/>'),
    ],
    [
        'title' => 'Multiple Areas of Guidance',
        'text'  => 'Explore different aspects of life through the available astrology services.',
        'icon'  => $svg('<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>'),
    ],
    [
        'title' => 'A Respectful Approach',
        'text'  => 'Guidance without fear-based messaging, pressure or exaggerated promises.',
        'icon'  => $svg('<path d="M12 3c2.2 2.6 2.2 6.6 0 10-2.2-3.4-2.2-7.4 0-10Z"/><path d="M12 13c-3.2 0-6-2-8-6 3.2-.2 6 1.2 8 4"/><path d="M12 13c3.2 0 6-2 8-6-3.2-.2-6 1.2-8 4"/><path d="M5 17c2 2 4.5 3 7 3s5-1 7-3"/>'),
    ],
];
?>

<section id="vi-why" class="vi-why relative overflow-hidden" aria-labelledby="vi-why-title">

    <!-- Mandala artwork on both edges (decorative) -->
    <svg class="vi-why__mandala vi-why__mandala--l" viewBox="-100 -100 200 200" fill="none" stroke="currentColor" stroke-width="0.6" aria-hidden="true" focusable="false">
        <?php for ($i = 0; $i < 16; $i++): ?>
            <ellipse cx="0" cy="-62" rx="11" ry="30" transform="rotate(<?= $i * 22.5 ?>)"/>
            <ellipse cx="0" cy="-86" rx="5" ry="12" transform="rotate(<?= $i * 22.5 + 11.25 ?>)"/>
        <?php endfor; ?>
        <circle r="96"/><circle r="38"/><circle r="26"/><circle r="12"/>
    </svg>
    <svg class="vi-why__mandala vi-why__mandala--r" viewBox="-100 -100 200 200" fill="none" stroke="currentColor" stroke-width="0.6" aria-hidden="true" focusable="false">
        <?php for ($i = 0; $i < 16; $i++): ?>
            <ellipse cx="0" cy="-62" rx="11" ry="30" transform="rotate(<?= $i * 22.5 ?>)"/>
            <ellipse cx="0" cy="-86" rx="5" ry="12" transform="rotate(<?= $i * 22.5 + 11.25 ?>)"/>
        <?php endfor; ?>
        <circle r="96"/><circle r="38"/><circle r="26"/><circle r="12"/>
    </svg>

    <div class="relative mx-auto w-full max-w-[1000px] px-5 py-12 sm:px-8 md:py-14">

        <header class="text-center">
            <div class="vi-why__heading-row">
                <span class="vi-why__flourish" aria-hidden="true"></span>
                <h2 id="vi-why-title" class="vi-why__title"><?= esc($whyHeading['title']) ?></h2>
                <span class="vi-why__flourish vi-why__flourish--r" aria-hidden="true"></span>
            </div>
            <p class="vi-why__lead"><?= esc($whyHeading['text']) ?></p>
        </header>

        <ul class="vi-why__grid">
            <?php foreach ($whyFeatures as $feature): ?>
                <li class="vi-why__item">
                    <span class="vi-why__icon" aria-hidden="true"><?= $feature['icon'] ?></span>
                    <h3 class="vi-why__item-title"><?= esc($feature['title']) ?></h3>
                    <p class="vi-why__item-text"><?= esc($feature['text']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</section>

<style>
    /* Scoped to #vi-why / .vi-why__* only. */
    #vi-why {
        background:
            radial-gradient(70% 90% at 50% 0%, rgba(40, 62, 105, 0.35), transparent 70%),
            #0B1220;
        border-top: 1px solid rgba(197, 161, 91, 0.3);
        border-bottom: 1px solid rgba(197, 161, 91, 0.3);
        color: #F7F3EA;
    }

    /* Mandalas */
    #vi-why .vi-why__mandala {
        position: absolute;
        top: 50%;
        width: 340px;
        height: 340px;
        color: #C5A15B;
        opacity: 0.5;
        pointer-events: none;
    }
    #vi-why .vi-why__mandala--l { left: -190px; transform: translateY(-50%); }
    #vi-why .vi-why__mandala--r { right: -190px; transform: translateY(-50%) scaleX(-1); }

    /* Heading with flourish lines */
    #vi-why .vi-why__heading-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }
    #vi-why .vi-why__title {
        font-family: var(--font-heading, "Cormorant Garamond", serif);
        font-size: clamp(1.75rem, 4.5vw, 2.5rem);
        font-weight: 600;
        line-height: 1.15;
        color: #E5CC91;
    }
    #vi-why .vi-why__flourish {
        display: none;
        position: relative;
        flex: 0 1 150px;
        height: 1px;
        background: linear-gradient(90deg, transparent, #C5A15B);
    }
    #vi-why .vi-why__flourish--r { background: linear-gradient(270deg, transparent, #C5A15B); }
    #vi-why .vi-why__flourish::after {
        content: "";
        position: absolute;
        top: -3px;
        right: 0;
        width: 7px;
        height: 7px;
        background: #C5A15B;
        transform: rotate(45deg);
    }
    #vi-why .vi-why__flourish--r::after { right: auto; left: 0; }
    @media (min-width: 640px) { #vi-why .vi-why__flourish { display: block; } }

    #vi-why .vi-why__lead {
        max-width: 38rem;
        margin: 0.5rem auto 0;
        font-family: var(--font-body, "Inter", sans-serif);
        font-size: 0.9375rem;
        line-height: 1.6;
        color: #B9B2A5;
    }

    /* Grid: 1px gap over a gold backing draws the cross dividers at any column count */
    #vi-why .vi-why__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1px;
        margin-top: 2rem;
        background: rgba(197, 161, 91, 0.35);
    }
    @media (min-width: 768px) {
        #vi-why .vi-why__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 479px) {
        #vi-why .vi-why__grid { grid-template-columns: minmax(0, 1fr); }
    }

    #vi-why .vi-why__item {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1.5rem 1rem;
        text-align: center;
        background: #0d1627;
    }
    #vi-why .vi-why__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        color: #C5A15B;
    }
    #vi-why .vi-why__om {
        font-family: "Noto Sans Devanagari", "Nirmala UI", "Mangal", serif;
        font-size: 2.4rem;
        line-height: 1;
    }
    #vi-why .vi-why__item-title {
        margin-top: 0.6rem;
        max-width: 14rem;
        font-family: var(--font-heading, "Cormorant Garamond", serif);
        font-size: 1.2rem;
        font-weight: 600;
        line-height: 1.25;
        color: #E5CC91;
    }
    #vi-why .vi-why__item-text {
        margin-top: 0.35rem;
        max-width: 15rem;
        font-family: var(--font-body, "Inter", sans-serif);
        font-size: 0.8125rem;
        line-height: 1.55;
        color: #B9B2A5;
    }
</style>