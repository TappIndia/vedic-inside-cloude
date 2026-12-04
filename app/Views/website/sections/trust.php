<!-- trust section placeholder -->
 <?php
/**
 * Trust Indicators section
 * File: app/Views/website/sections/trust.php
 *
 * Descriptive themes only. No statistics, ratings, certifications or guarantees.
 * Edit the $viTrustItems array to change wording later.
 */

$viTrustItems = [
    [
        'icon'  => 'tradition',
        'title' => 'Vedic Astrology Tradition',
        'text'  => 'Guidance drawn from the traditional Vedic framework.',
    ],
    [
        'icon'  => 'personal',
        'title' => 'Personalised Guidance',
        'text'  => 'Interpretations shaped around your own questions.',
    ],
    [
        'icon'  => 'confidential',
        'title' => 'Confidential Consultations',
        'text'  => 'Personal matters treated with discretion and respect.',
    ],
    [
        'icon'  => 'insight',
        'title' => 'Thoughtful Insights',
        'text'  => 'Clear, considered astrological perspectives.',
    ],
];

$viTrustIcons = [
    // Sun / mandala-like symbol
    'tradition'    => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1"/>',
    // User profile
    'personal'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
    // Lock
    'confidential' => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/><path d="M12 15v3"/>',
    // Star / sparkle
    'insight'      => '<path d="M12 3l2.4 5.6L20 9.5l-4.3 3.8L17 19l-5-3-5 3 1.3-5.7L4 9.5l5.6-.9z"/>',
];
?>

<section id="vi-trust" class="vi-trust" aria-labelledby="vi-trust-heading">
    <h2 id="vi-trust-heading" class="vi-trust__sr">Why visitors can feel at ease with VedicInsight</h2>

    <div class="vi-trust__inner">
        <ul class="vi-trust__list">
            <?php foreach ($viTrustItems as $item): ?>
                <li class="vi-trust__item">
                    <span class="vi-trust__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <?= $viTrustIcons[$item['icon']] ?>
                        </svg>
                    </span>
                    <span class="vi-trust__body">
                        <span class="vi-trust__title"><?= esc($item['title']) ?></span>
                        <span class="vi-trust__text"><?= esc($item['text']) ?></span>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<style>
    #vi-trust {
        position: relative;
        background: linear-gradient(180deg, #0B1220 0%, #14233B 100%);
        border-top: 1px solid rgba(197, 161, 91, 0.35);
        border-bottom: 1px solid rgba(197, 161, 91, 0.35);
        overflow: hidden;
    }

    #vi-trust .vi-trust__sr {
        position: absolute;
        width: 1px;
        height: 1px;
        margin: -1px;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    #vi-trust .vi-trust__inner {
        max-width: 80rem;
        margin: 0 auto;
        padding: 1.75rem 1rem;
    }

    #vi-trust .vi-trust__list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem 1rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    #vi-trust .vi-trust__item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.75rem;
        min-width: 0;
    }

    #vi-trust .vi-trust__icon {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3rem;
        height: 3rem;
        border-radius: 9999px;
        color: #C5A15B;
        border: 1px solid rgba(197, 161, 91, 0.55);
        background: radial-gradient(circle at 30% 30%, rgba(229, 204, 145, 0.12), rgba(11, 18, 32, 0.6));
    }

    #vi-trust .vi-trust__icon svg {
        width: 1.5rem;
        height: 1.5rem;
    }

    #vi-trust .vi-trust__body {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        min-width: 0;
    }

    #vi-trust .vi-trust__title {
        font-family: "Cormorant Garamond", serif;
        font-size: 1.125rem;
        font-weight: 600;
        line-height: 1.3;
        color: #E5CC91;
        overflow-wrap: anywhere;
    }

    #vi-trust .vi-trust__text {
        font-family: "Inter", sans-serif;
        font-size: 0.8125rem;
        line-height: 1.6;
        color: #B9B2A5;
        overflow-wrap: anywhere;
    }

    /* Tablet and up: icon beside text */
    @media (min-width: 640px) {
        #vi-trust .vi-trust__inner { padding: 2rem 1.5rem; }
        #vi-trust .vi-trust__list { gap: 1.75rem 1.5rem; }
        #vi-trust .vi-trust__item {
            flex-direction: row;
            align-items: center;
            text-align: left;
            gap: 1rem;
        }
        #vi-trust .vi-trust__title { font-size: 1.25rem; }
    }

    /* Desktop: one row with fine gold separators */
    @media (min-width: 1024px) {
        #vi-trust .vi-trust__inner { padding: 2rem 2rem; }
        #vi-trust .vi-trust__list {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
        }
        #vi-trust .vi-trust__item {
            position: relative;
            padding: 0 1.5rem;
        }
        #vi-trust .vi-trust__item + .vi-trust__item::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            height: 3rem;
            width: 1px;
            transform: translateY(-50%);
            background: linear-gradient(180deg, transparent, rgba(197, 161, 91, 0.6), transparent);
        }
    }
</style>