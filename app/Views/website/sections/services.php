<!-- services section placeholder -->
 <?php
/**
 * Services section — VedicInsight homepage
 * File: app/Views/website/sections/services.php
 *
 * Service names and meanings are approved content (docs/01-business/approved-content.md).
 * Replace each 'href' with a real route when service pages exist.
 * Optional card background image: add 'bg' => 'assets/images/services/your-file.webp' to any
 * service below (path relative to public/, or a full https:// URL). Leave it empty/omitted for the gradient only.
 */
$services = [
    [
        'name' => 'Birth Chart Analysis',
        'desc' => 'Help visitors explore their birth chart and understand important astrological influences.',
        'icon' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><path d="M12 3v5M12 16v5M3 12h5M16 12h5"/>',
        'tone' => 'navy', 'mandala' => 'a', 'href' => '#',
        'bg' => 'https://i.pinimg.com/474x/06/10/f2/0610f283ff80c4efdc194260abd6adca.jpg',
    ],
    [
        'name' => 'Kundli Matching',
        'desc' => 'Astrological compatibility insights for marriage and relationships.',
        'icon' => '<circle cx="9" cy="12" r="6"/><circle cx="15" cy="12" r="6"/>',
        'tone' => 'indigo', 'mandala' => 'b', 'href' => '#',
    ],
    [
        'name' => 'Career & Business Guidance',
        'desc' => 'Explore career direction, professional opportunities and business-related astrological insights.',
        'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/>',
        'tone' => 'teal', 'mandala' => 'c', 'href' => '#',
        'bg' => 'https://i.pinimg.com/474x/06/10/f2/0610f283ff80c4efdc194260abd6adca.jpg',
    ],
    [
        'name' => 'Marriage & Relationship Guidance',
        'desc' => 'Understand relationship patterns, compatibility and important relationship questions.',
        'icon' => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
        'tone' => 'rose', 'mandala' => 'a', 'href' => '#',
    ],
    [
        'name' => 'Financial Astrology',
        'desc' => 'Explore astrological perspectives relating to financial matters and prosperity.',
        'icon' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 8h7M8.5 11.5h7M8.5 8c4.5 0 4.5 3.5 0 3.5l4.5 4.5"/>',
        'tone' => 'royal', 'mandala' => 'b', 'href' => '#',
    ],
    [
        'name' => 'Horoscope & Predictions',
        'desc' => 'Personalised horoscope insights and astrological interpretations.',
        'icon' => '<path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/><path d="M17 4v3M15.5 5.5h3"/>',
        'tone' => 'plum', 'mandala' => 'c', 'href' => '#',
    ],
    [
        'name' => 'Secret Partner Insights',
        'desc' => 'Understand your partner\'s nature, personality and relationship tendencies through astrological insights, discreetly and confidentially.',
        'icon' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3M12 15v2"/>',
        'tone' => 'burgundy', 'mandala' => 'a', 'href' => '#',
    ],
    [
        'name' => 'Rival & Opposition Insights',
        'desc' => 'Explore astrological perspectives on rivalry, opposition and challenging interpersonal situations.',
        'icon' => '<path d="M4 8h13l-3-3M20 16H7l3 3"/>',
        'tone' => 'slate', 'mandala' => 'b', 'href' => '#',
    ],
    [
        'name' => 'Shatru Shanti & Raksha Guidance',
        'desc' => 'Traditional Vedic guidance relating to protection, peace and dealing with adversarial situations.',
        'icon' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'tone' => 'emerald', 'mandala' => 'c', 'href' => '#',
    ],
];
?>

<section id="services" class="vi-services relative overflow-hidden px-5 py-20 sm:px-8 lg:py-28" aria-labelledby="vi-services-title">

    <!-- Shared mandala artwork (decorative, referenced by each card) -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <symbol id="vi-svc-m-a" viewBox="0 0 200 200">
                <g fill="none" stroke="currentColor" stroke-width="1.2">
                    <circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="30"/><circle cx="100" cy="100" r="8"/>
                    <g id="vi-svc-petal-a"><ellipse cx="100" cy="56" rx="12" ry="26"/></g>
                    <use href="#vi-svc-petal-a" transform="rotate(30 100 100)"/><use href="#vi-svc-petal-a" transform="rotate(60 100 100)"/>
                    <use href="#vi-svc-petal-a" transform="rotate(90 100 100)"/><use href="#vi-svc-petal-a" transform="rotate(120 100 100)"/>
                    <use href="#vi-svc-petal-a" transform="rotate(150 100 100)"/><use href="#vi-svc-petal-a" transform="rotate(180 100 100)"/>
                    <use href="#vi-svc-petal-a" transform="rotate(210 100 100)"/><use href="#vi-svc-petal-a" transform="rotate(240 100 100)"/>
                    <use href="#vi-svc-petal-a" transform="rotate(270 100 100)"/><use href="#vi-svc-petal-a" transform="rotate(300 100 100)"/>
                    <use href="#vi-svc-petal-a" transform="rotate(330 100 100)"/>
                </g>
            </symbol>
            <symbol id="vi-svc-m-b" viewBox="0 0 200 200">
                <g fill="none" stroke="currentColor" stroke-width="1.2">
                    <circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="68"/><circle cx="100" cy="100" r="22"/>
                    <rect x="46" y="46" width="108" height="108"/>
                    <rect x="46" y="46" width="108" height="108" transform="rotate(45 100 100)"/>
                    <path d="M100 4v192M4 100h192"/>
                </g>
            </symbol>
            <symbol id="vi-svc-m-c" viewBox="0 0 200 200">
                <g fill="none" stroke="currentColor" stroke-width="1.2">
                    <circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="74"/><circle cx="100" cy="100" r="40"/><circle cx="100" cy="100" r="12"/>
                    <path d="M100 4v192M4 100h192M32 32l136 136M168 32L32 168"/>
                    <path d="M100 26l14 40-14 8-14-8zM100 174l14-40-14-8-14 8z"/>
                </g>
            </symbol>
        </defs>
    </svg>

    <div class="vi-services__glow" aria-hidden="true"></div>

    <div class="vi-services__wrap">
        <header class="mx-auto max-w-3xl text-center">
            <p class="vi-services__eyebrow">OUR ASTROLOGY SERVICES</p>
            <h2 id="vi-services-title" class="font-heading mt-4 text-4xl font-semibold leading-tight text-champagne sm:text-5xl">
                Discover Guidance for Every Chapter of Life
            </h2>
            <div class="vi-services__divider" aria-hidden="true"><span></span></div>
            <p class="mx-auto max-w-2xl text-base leading-relaxed text-beige sm:text-lg">
                From understanding your birth chart to exploring relationships, career and finances, VedicInsight offers a range of Vedic astrology services to help you reflect on the different aspects of your life.
            </p>
        </header>

        <ul class="vi-services__grid" role="list">
            <?php foreach ($services as $i => $service): ?>
                <li class="vi-services__item">
                    <article class="vi-services__card vi-services__card--<?= esc($service['tone'], 'attr') ?>" aria-labelledby="vi-service-<?= $i + 1 ?>">
                        <?php if (! empty($service['bg'])): ?>
                            <div class="vi-services__bg" style="background-image:url('<?= esc(preg_match('#^https?://#i', $service['bg']) ? $service['bg'] : base_url($service['bg']), 'attr') ?>')" aria-hidden="true"></div>
                        <?php endif; ?>
                        <svg class="vi-services__mandala" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
                            <use href="#vi-svc-m-<?= esc($service['mandala'], 'attr') ?>"/>
                        </svg>
                        <span class="vi-services__corner vi-services__corner--tl" aria-hidden="true"></span>
                        <span class="vi-services__corner vi-services__corner--br" aria-hidden="true"></span>

                        <div class="vi-services__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <?= $service['icon'] /* static trusted SVG markup */ ?>
                            </svg>
                        </div>

                        <h3 id="vi-service-<?= $i + 1 ?>" class="vi-services__title font-heading">
                            <?= esc($service['name']) ?>
                        </h3>
                        <p class="vi-services__desc"><?= esc($service['desc']) ?></p>

                        <a href="<?= esc($service['href'], 'attr') ?>" class="vi-services__cta" aria-label="Explore Service: <?= esc($service['name'], 'attr') ?>">
                            <span>Explore Service</span>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<style>
    .vi-services {
        --vi-gold: #C5A15B;
        --vi-champagne: #E5CC91;
        background:
            radial-gradient(60% 40% at 50% 0%, rgba(197,161,91,.10), transparent 70%),
            linear-gradient(180deg, #0B1220 0%, #101c31 50%, #0B1220 100%);
        border-top: 1px solid rgba(197,161,91,.25);
    }
    .vi-services__glow {
        position: absolute; inset: auto 0 0 0; height: 40%;
        background: radial-gradient(50% 80% at 50% 100%, rgba(197,161,91,.07), transparent 70%);
        pointer-events: none;
    }
    .vi-services__eyebrow {
        font-size: .8rem; font-weight: 600; letter-spacing: .28em; color: var(--vi-gold);
    }
    .vi-services__divider {
        display: flex; align-items: center; justify-content: center; gap: .75rem; margin: 1.5rem auto 1.5rem; max-width: 220px;
    }
    .vi-services__divider::before, .vi-services__divider::after {
        content: ""; height: 1px; flex: 1;
        background: linear-gradient(90deg, transparent, var(--vi-gold));
    }
    .vi-services__divider::after { transform: scaleX(-1); }
    .vi-services__divider span {
        width: 8px; height: 8px; transform: rotate(45deg); border: 1px solid var(--vi-gold); background: rgba(197,161,91,.25);
    }

    .vi-services__wrap { position: relative; width: 100%; max-width: 80rem; margin: 0 auto; }
    .vi-services__grid {
        display: grid; grid-template-columns: 1fr; gap: 1.5rem; margin-top: 3.5rem;
        list-style: none; padding: 0;
    }
    @media (min-width: 640px)  { .vi-services__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .vi-services__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2rem; } }
    .vi-services__item { display: flex; min-width: 0; }

    /* Card geometry is identical for all nine; only tone variables change */
    .vi-services__card {
        --card-a: #14233B; --card-b: #0B1220; --card-edge: rgba(197,161,91,.45); --card-accent: #C5A15B;
        position: relative; isolation: isolate; overflow: hidden;
        display: flex; flex-direction: column; width: 100%; min-height: 21rem;
        padding: 2rem 1.75rem 1.75rem;
        border-radius: 1.25rem;
        border: 1px solid var(--card-edge);
        background: linear-gradient(155deg, var(--card-a), var(--card-b));
        box-shadow: inset 0 0 0 4px rgba(11,18,32,.55), inset 0 0 0 5px rgba(197,161,91,.12);
        transition: transform .3s ease, border-color .3s ease;
    }
    .vi-services__card:hover { transform: translateY(-4px); border-color: var(--card-accent); }

    .vi-services__card--navy     { --card-a:#16294a; --card-b:#0B1220; }
    .vi-services__card--indigo   { --card-a:#2a2a63; --card-b:#0f1230; --card-accent:#E5CC91; }
    .vi-services__card--teal     { --card-a:#0f4a52; --card-b:#07191f; --card-accent:#7fd6cd; --card-edge:rgba(127,214,205,.4); }
    .vi-services__card--rose     { --card-a:#6a1f4b; --card-b:#1d0f2e; --card-accent:#f0b8a0; --card-edge:rgba(240,184,160,.5); }
    .vi-services__card--royal    { --card-a:#1e3f7a; --card-b:#0a1730; --card-accent:#E5CC91; }
    .vi-services__card--plum     { --card-a:#4a1f5e; --card-b:#150d22; --card-accent:#d6b4ee; --card-edge:rgba(214,180,238,.4); }
    .vi-services__card--burgundy { --card-a:#5e1626; --card-b:#190a12; --card-accent:#E5CC91; }
    .vi-services__card--slate    { --card-a:#27364d; --card-b:#0c121c; --card-accent:#C5A15B; }
    .vi-services__card--emerald  { --card-a:#0f4535; --card-b:#07150f; --card-accent:#E5CC91; --card-edge:rgba(197,161,91,.5); }

    .vi-services__mandala {
        position: absolute; right: -2.5rem; bottom: -2.5rem; z-index: -1;
        width: 11rem; height: 11rem; color: var(--vi-gold); opacity: .16; pointer-events: none;
        animation: vi-services-spin 60s linear infinite;
    }
    .vi-services__bg {
        position: absolute; inset: 0; z-index: -2; pointer-events: none;
        background-size: cover; background-position: center; background-repeat: no-repeat;
    }
    .vi-services__bg::after {
        content: ""; position: absolute; inset: 0;
        background: linear-gradient(155deg, var(--card-a), var(--card-b)); opacity: .82;
    }
    .vi-services__corner {
        position: absolute; width: 1.25rem; height: 1.25rem; pointer-events: none;
        border-color: var(--card-accent); opacity: .7;
    }
    .vi-services__corner--tl { top: .7rem; left: .7rem; border-top: 1px solid; border-left: 1px solid; border-top-left-radius: .5rem; }
    .vi-services__corner--br { bottom: .7rem; right: .7rem; border-bottom: 1px solid; border-right: 1px solid; border-bottom-right-radius: .5rem; }

    .vi-services__icon {
        display: grid; place-items: center; flex: none;
        width: 3.5rem; height: 3.5rem; margin-bottom: 1.25rem;
        border-radius: 50%; color: var(--card-accent);
        border: 1px solid var(--card-accent);
        background: rgba(11,18,32,.45);
    }
    .vi-services__title {
        font-size: 1.6rem; font-weight: 600; line-height: 1.2; color: var(--vi-champagne);
        overflow-wrap: anywhere;
    }
    .vi-services__desc {
        margin-top: .75rem; font-size: .95rem; line-height: 1.65; color: #d9d3c6;
    }
    .vi-services__cta {
        margin-top: auto; align-self: flex-start;
        display: inline-flex; align-items: center; gap: .5rem;
        min-height: 2.75rem; padding: 0 1.25rem;
        border-radius: 999px; border: 1px solid var(--card-accent);
        font-size: .85rem; font-weight: 600; letter-spacing: .04em; color: var(--card-accent);
        transition: background .25s ease, color .25s ease;
    }
    .vi-services__desc { margin-bottom: 1.5rem; }
    .vi-services__cta:hover { background: var(--card-accent); color: #0B1220; }
    .vi-services__cta:active { transform: translateY(1px); }
    .vi-services__cta:focus-visible { outline: 2px solid var(--vi-champagne); outline-offset: 3px; }

    @media (max-width: 639px) {
        .vi-services__card { min-height: 0; padding: 1.75rem 1.5rem 1.5rem; }
        .vi-services__mandala { width: 9rem; height: 9rem; }
    }
    @keyframes vi-services-spin { to { transform: rotate(360deg); } }
    .vi-services__card:nth-child(even) .vi-services__mandala,
    .vi-services__item:nth-child(even) .vi-services__mandala { animation-direction: reverse; }
    .vi-services__card:hover .vi-services__mandala { opacity: .26; }
    @media (prefers-reduced-motion: reduce) {
        .vi-services__mandala { animation: none; }
        .vi-services__card, .vi-services__cta { transition: none; }
        .vi-services__card:hover { transform: none; }
    }
</style>