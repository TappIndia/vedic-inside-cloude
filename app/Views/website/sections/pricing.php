<!-- pricing section placeholder -->
 <?php
/**
 * VedicInsight — Pricing section
 * File: app/Views/website/sections/pricing.php
 *
 * CONTENT STATUS
 * - Package names and prices: APPROVED (docs/01-business/approved-content.md)
 * - Package features: PENDING APPROVAL (docs/01-business/pending-content.md)
 *   Add approved feature strings to each package's 'features' array below.
 *   While an array is empty, a neutral "details to be confirmed" note is shown
 *   instead of invented inclusions.
 * - CTA destination: no booking route exists yet, so '#' is used.
 *   Change $viPricingCtaUrl (or a package's 'cta_url') once a route exists.
 */

$viPricingCtaUrl = '#';

$viPricingPackages = [
    [
        'key'      => 'essentials',
        'name'     => 'Kundali Essentials',
        'tagline'  => 'An entry-level consultation',
        'currency' => '₹',
        'amount'   => '499',
        'featured' => false,
        'features' => [], // PENDING APPROVAL — add approved features here
        'cta_url'  => $viPricingCtaUrl,
    ],
    [
        'key'      => 'complete',
        'name'     => 'Complete Life Analysis',
        'tagline'  => 'Our central consultation option',
        'currency' => '₹',
        'amount'   => '999',
        'featured' => true,
        'features' => [], // PENDING APPROVAL — add approved features here
        'cta_url'  => $viPricingCtaUrl,
    ],
    [
        'key'      => 'premium',
        'name'     => 'Premium Personal Guidance',
        'tagline'  => 'Our premium consultation option',
        'currency' => '₹',
        'amount'   => '1,499',
        'featured' => false,
        'features' => [], // PENDING APPROVAL — add approved features here
        'cta_url'  => $viPricingCtaUrl,
    ],
];
?>

<section id="pricing" class="vi-pricing relative isolate overflow-hidden" aria-labelledby="vi-pricing-heading">
    <style>
        .vi-pricing {
            --vi-p-navy: #0B1220;
            --vi-p-royal: #14233B;
            --vi-p-gold: #C5A15B;
            --vi-p-champagne: #E5CC91;
            --vi-p-ivory: #F7F3EA;
            --vi-p-beige: #B9B2A5;
            background:
                radial-gradient(60rem 28rem at 50% 0%, rgba(197, 161, 91, 0.10), transparent 70%),
                linear-gradient(180deg, #0B1220 0%, #101c31 55%, #0B1220 100%);
            padding: 5rem 1.25rem 5.5rem;
            border-top: 1px solid rgba(197, 161, 91, 0.25);
            font-family: "Inter", sans-serif;
            color: var(--vi-p-ivory);
        }
        .vi-pricing__bg-mandala {
            position: absolute;
            left: 50%;
            top: 50%;
            width: min(70rem, 140vw);
            height: auto;
            transform: translate(-50%, -50%);
            opacity: 0.05;
            pointer-events: none;
            z-index: -1;
        }
        .vi-pricing__inner { max-width: 72rem; margin: 0 auto; }

        /* Heading */
        .vi-pricing__head { text-align: center; max-width: 42rem; margin: 0 auto 3.5rem; }
        .vi-pricing__eyebrow {
            display: inline-block;
            font-size: 0.75rem;
            letter-spacing: 0.28em;
            font-weight: 600;
            color: var(--vi-p-gold);
        }
        .vi-pricing__title {
            font-family: "Cormorant Garamond", serif;
            font-weight: 600;
            font-size: clamp(2rem, 5vw, 3.1rem);
            line-height: 1.15;
            color: var(--vi-p-champagne);
            margin: 0.75rem 0 0;
        }
        .vi-pricing__sep {
            display: flex; align-items: center; justify-content: center; gap: 0.75rem;
            margin: 1.25rem 0;
        }
        .vi-pricing__sep::before, .vi-pricing__sep::after {
            content: ""; height: 1px; width: 4rem;
            background: linear-gradient(90deg, transparent, var(--vi-p-gold));
        }
        .vi-pricing__sep::after { transform: scaleX(-1); }
        .vi-pricing__sep svg { width: 1rem; height: 1rem; color: var(--vi-p-gold); }
        .vi-pricing__lead { color: var(--vi-p-beige); line-height: 1.7; font-size: 1rem; margin: 0; }

        /* Grid */
        .vi-pricing__grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: stretch;
            list-style: none;
            margin: 0; padding: 0;
        }

        /* Card — shared geometry */
        .vi-pricing__card {
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 2.25rem 1.75rem 2rem;
            border-radius: 1.25rem;
            border: 1px solid rgba(197, 161, 91, 0.35);
            background: linear-gradient(165deg, #0f1a2e 0%, #0B1220 100%);
            overflow: hidden;
            transition: border-color .3s ease, transform .3s ease;
        }
        .vi-pricing__card::before { /* inner hairline border */
            content: ""; position: absolute; inset: 6px;
            border-radius: 0.95rem;
            border: 1px solid rgba(197, 161, 91, 0.14);
            pointer-events: none;
        }
        .vi-pricing__card:hover { border-color: rgba(229, 204, 145, 0.7); }

        .vi-pricing__corner {
            position: absolute; width: 1.5rem; height: 1.5rem;
            color: rgba(197, 161, 91, 0.55); pointer-events: none;
        }
        .vi-pricing__corner--tl { top: 12px; left: 12px; }
        .vi-pricing__corner--br { bottom: 12px; right: 12px; transform: rotate(180deg); }

        .vi-pricing__mandala {
            position: absolute; right: -2.5rem; bottom: -2.5rem;
            width: 11rem; height: 11rem; opacity: 0.07; color: var(--vi-p-gold);
            pointer-events: none;
        }

        .vi-pricing__body { position: relative; z-index: 1; display: flex; flex-direction: column; height: 100%; text-align: center; }

        .vi-pricing__name {
            font-family: "Cormorant Garamond", serif;
            font-size: 1.65rem; font-weight: 600; line-height: 1.2;
            color: var(--vi-p-champagne);
            min-height: 2.4em; /* keeps price rows aligned across cards */
            display: flex; align-items: center; justify-content: center;
            margin: 0;
        }
        .vi-pricing__tagline { font-size: 0.85rem; color: var(--vi-p-beige); margin: 0.35rem 0 0; }

        .vi-pricing__price {
            display: flex; align-items: flex-start; justify-content: center;
            margin: 1.5rem 0 1.25rem;
            font-family: "Cormorant Garamond", serif;
            color: var(--vi-p-champagne);
            line-height: 1;
        }
        .vi-pricing__cur { font-size: 1.75rem; margin-top: 0.4rem; margin-right: 0.15rem; color: var(--vi-p-gold); }
        .vi-pricing__amt { font-size: 4rem; font-weight: 600; letter-spacing: -0.01em; }

        .vi-pricing__rule {
            height: 1px; border: 0; margin: 0 auto 1.25rem; width: 70%;
            background: linear-gradient(90deg, transparent, rgba(197, 161, 91, 0.6), transparent);
        }

        .vi-pricing__features { list-style: none; margin: 0 0 1.75rem; padding: 0; text-align: left; flex: 1 1 auto; min-height: 8rem; }
        .vi-pricing__features li {
            position: relative; padding-left: 1.5rem; margin-bottom: 0.7rem;
            font-size: 0.92rem; line-height: 1.5; color: var(--vi-p-ivory);
        }
        .vi-pricing__features li::before {
            content: ""; position: absolute; left: 0; top: 0.5em;
            width: 0.5rem; height: 0.5rem; transform: rotate(45deg);
            background: var(--vi-p-gold);
        }
        .vi-pricing__pending {
            flex: 1 1 auto; min-height: 8rem; margin: 0 0 1.75rem;
            display: flex; align-items: center; justify-content: center;
            padding: 1rem; border-radius: 0.75rem;
            border: 1px dashed rgba(197, 161, 91, 0.35);
            font-size: 0.85rem; line-height: 1.5; color: var(--vi-p-beige); text-align: center;
        }

        /* CTA — same dimensions on every card */
        .vi-pricing__cta {
            display: inline-flex; align-items: center; justify-content: center;
            width: 100%; min-height: 3rem; padding: 0.75rem 1.25rem;
            border-radius: 999px;
            font-weight: 600; font-size: 0.95rem; letter-spacing: 0.02em;
            text-decoration: none;
            color: var(--vi-p-champagne);
            border: 1px solid var(--vi-p-gold);
            background: transparent;
            transition: background .25s ease, color .25s ease, box-shadow .25s ease, transform .25s ease;
        }
        .vi-pricing__cta:hover { background: rgba(197, 161, 91, 0.15); color: #fff; }
        .vi-pricing__cta:active { transform: translateY(1px); }
        .vi-pricing__cta:focus-visible { outline: 2px solid var(--vi-p-champagne); outline-offset: 3px; }

        /* Variants */
        .vi-pricing__card--complete {
            background: linear-gradient(165deg, #1b2f57 0%, #14233B 45%, #1a1a42 100%);
            border: 1px solid var(--vi-p-gold);
            box-shadow: 0 18px 40px -18px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(229, 204, 145, 0.12) inset;
        }
        .vi-pricing__card--complete::before { border-color: rgba(229, 204, 145, 0.3); }
        .vi-pricing__card--complete .vi-pricing__cta {
            color: #1a1204; border-color: transparent;
            background: linear-gradient(135deg, #E5CC91 0%, #C5A15B 100%);
            box-shadow: 0 8px 20px -10px rgba(197, 161, 91, 0.7);
        }
        .vi-pricing__card--complete .vi-pricing__cta:hover {
            background: linear-gradient(135deg, #f0dba6 0%, #d3b06a 100%); color: #1a1204;
        }
        .vi-pricing__card--premium {
            background: linear-gradient(165deg, #151322 0%, #0d0f1d 100%);
            border-color: rgba(229, 204, 145, 0.55);
        }
        .vi-pricing__card--premium .vi-pricing__name,
        .vi-pricing__card--premium .vi-pricing__price { color: #f0e0b0; }
        .vi-pricing__card--premium .vi-pricing__cta { border-color: var(--vi-p-champagne); }

        /* Tablet: three compact columns, centre card still raised */
        @media (min-width: 768px) {
            .vi-pricing { padding: 6rem 2rem 6.5rem; }
            .vi-pricing__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; padding-top: 1rem; }
            .vi-pricing__card { padding: 2rem 1.1rem 1.75rem; }
            .vi-pricing__name { font-size: 1.35rem; }
            .vi-pricing__amt { font-size: 3.1rem; }
            .vi-pricing__cur { font-size: 1.4rem; }
            .vi-pricing__card--complete { transform: translateY(-0.75rem); }
            .vi-pricing__card--complete:hover { transform: translateY(-0.75rem); }
        }
        /* Desktop */
        @media (min-width: 1024px) {
            .vi-pricing__grid { gap: 1.75rem; }
            .vi-pricing__card { padding: 2.5rem 2rem 2.25rem; }
            .vi-pricing__name { font-size: 1.65rem; }
            .vi-pricing__amt { font-size: 4rem; }
            .vi-pricing__cur { font-size: 1.75rem; }
            .vi-pricing__card--complete { transform: translateY(-1.25rem); }
            .vi-pricing__card--complete:hover { transform: translateY(-1.25rem); }
        }
        @media (prefers-reduced-motion: reduce) {
            .vi-pricing__card, .vi-pricing__cta { transition: none; }
        }
    </style>

    <!-- Decorative background mandala (behind content) -->
    <svg class="vi-pricing__bg-mandala" viewBox="0 0 200 200" fill="none" stroke="#C5A15B" stroke-width="0.4" aria-hidden="true" focusable="false">
        <circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="80"/><circle cx="100" cy="100" r="60"/><circle cx="100" cy="100" r="36"/>
        <?php for ($i = 0; $i < 12; $i++): ?>
            <ellipse cx="100" cy="46" rx="9" ry="30" transform="rotate(<?= $i * 30 ?> 100 100)"/>
        <?php endfor; ?>
    </svg>

    <div class="vi-pricing__inner">
        <header class="vi-pricing__head">
            <span class="vi-pricing__eyebrow">CONSULTATION PLANS</span>
            <h2 id="vi-pricing-heading" class="vi-pricing__title">Choose the Guidance That Suits You</h2>
            <div class="vi-pricing__sep" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
            </div>
            <p class="vi-pricing__lead">Explore the consultation options available and find the level of guidance that best fits the questions you would like to explore through Vedic astrology.</p>
        </header>

        <ul class="vi-pricing__grid">
            <?php foreach ($viPricingPackages as $pkg): ?>
                <?php
                $variant  = $pkg['featured'] ? ' vi-pricing__card--complete' : ($pkg['key'] === 'premium' ? ' vi-pricing__card--premium' : '');
                $nameId   = 'vi-pricing-name-' . $pkg['key'];
                $features = $pkg['features'] ?? [];
                ?>
                <li class="vi-pricing__item">
                    <article class="vi-pricing__card<?= $variant ?>" aria-labelledby="<?= esc($nameId, 'attr') ?>">
                        <svg class="vi-pricing__corner vi-pricing__corner--tl" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true" focusable="false"><path d="M1 23V6a5 5 0 0 1 5-5h17"/><path d="M6 12V6h6"/></svg>
                        <svg class="vi-pricing__corner vi-pricing__corner--br" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true" focusable="false"><path d="M1 23V6a5 5 0 0 1 5-5h17"/><path d="M6 12V6h6"/></svg>
                        <svg class="vi-pricing__mandala" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true" focusable="false">
                            <circle cx="100" cy="100" r="94"/><circle cx="100" cy="100" r="62"/><circle cx="100" cy="100" r="30"/>
                            <?php for ($i = 0; $i < 8; $i++): ?>
                                <ellipse cx="100" cy="50" rx="12" ry="32" transform="rotate(<?= $i * 45 ?> 100 100)"/>
                            <?php endfor; ?>
                        </svg>

                        <div class="vi-pricing__body">
                            <h3 id="<?= esc($nameId, 'attr') ?>" class="vi-pricing__name"><?= esc($pkg['name']) ?></h3>
                            <p class="vi-pricing__tagline"><?= esc($pkg['tagline']) ?></p>

                            <p class="vi-pricing__price" aria-label="<?= esc($pkg['currency'] . $pkg['amount'], 'attr') ?>">
                                <span class="vi-pricing__cur" aria-hidden="true"><?= esc($pkg['currency']) ?></span>
                                <span class="vi-pricing__amt" aria-hidden="true"><?= esc($pkg['amount']) ?></span>
                            </p>

                            <hr class="vi-pricing__rule">

                            <?php if (! empty($features)): ?>
                                <ul class="vi-pricing__features">
                                    <?php foreach ($features as $feature): ?>
                                        <li><?= esc($feature) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <!-- PENDING APPROVAL: replace this block by filling the package's 'features' array above. -->
                                <p class="vi-pricing__pending">Package inclusions will be confirmed here shortly.</p>
                            <?php endif; ?>

                            <a class="vi-pricing__cta" href="<?= esc($pkg['cta_url'], 'attr') ?>" aria-label="Choose this plan: <?= esc($pkg['name'], 'attr') ?>">Choose This Plan</a>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>