<!-- faq section placeholder -->
 <?php
/**
 * FAQ section — app/Views/website/sections/faq.php
 *
 * CONTENT STATUS: No approved FAQ content exists yet (docs/01-business/pending-content.md).
 *
 * How to publish an FAQ:
 *   1. Add the approved question and answer to $faqItems below.
 *   2. Set 'approved' => true for that entry.
 * Only entries with 'approved' => true are ever rendered. Entries with
 * 'approved' => false are drafts and never reach the page.
 *
 * Optionally, a controller may pass its own list as $faqItems with the same shape.
 *
 * Translation-ready: swap the strings for lang('Faq.key') once language files exist.
 */

$faqItems = $faqItems ?? [
    // Template entry. Copy, fill in approved wording, then set 'approved' => true.
    [
        'approved' => false,
        'question' => '[PENDING APPROVAL] Question text',
        'answer'   => '[PENDING APPROVAL] Answer text',
    ],
];

$publishedFaqs = array_values(array_filter(
    $faqItems,
    static fn ($item) => ! empty($item['approved']) && ! empty($item['question']) && ! empty($item['answer'])
));
$hasFaqs = $publishedFaqs !== [];
?>

<section id="faq" class="vi-faq relative isolate overflow-hidden bg-midnight text-ivory" aria-labelledby="vi-faq-heading">
    <style>
        .vi-faq {
            --vi-faq-gold: #C5A15B;
            --vi-faq-champagne: #E5CC91;
            --vi-faq-ivory: #F7F3EA;
            --vi-faq-beige: #B9B2A5;
            --vi-faq-navy: #0B1220;
            --vi-faq-royal: #14233B;
            padding: clamp(4rem, 8vw, 7rem) 1.25rem;
            background:
                radial-gradient(60rem 28rem at 50% -8%, rgba(197, 161, 91, 0.10), transparent 70%),
                linear-gradient(180deg, #0B1220 0%, #101c31 55%, #0B1220 100%);
            border-top: 1px solid rgba(197, 161, 91, 0.22);
        }

        .vi-faq__yantra {
            position: absolute;
            right: -9rem;
            bottom: -9rem;
            width: 26rem;
            height: 26rem;
            opacity: 0.07;
            color: var(--vi-faq-gold);
            pointer-events: none;
            z-index: -1;
        }

        .vi-faq__inner {
            width: 100%;
            max-width: 52rem;
            margin: 0 auto;
        }

        .vi-faq__head {
            text-align: center;
            margin-bottom: clamp(2.25rem, 5vw, 3.5rem);
        }

        .vi-faq__eyebrow {
            font-family: var(--font-body, "Inter", sans-serif);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--vi-faq-gold);
            margin: 0 0 0.9rem;
        }

        .vi-faq__title {
            font-family: var(--font-heading, "Cormorant Garamond", serif);
            font-weight: 600;
            font-size: clamp(2.1rem, 5vw, 3.25rem);
            line-height: 1.15;
            color: var(--vi-faq-champagne);
            margin: 0;
        }

        .vi-faq__lead {
            font-family: var(--font-body, "Inter", sans-serif);
            font-size: 1rem;
            line-height: 1.7;
            color: var(--vi-faq-beige);
            max-width: 36rem;
            margin: 1rem auto 0;
        }

        .vi-faq__rule {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }
        .vi-faq__rule::before,
        .vi-faq__rule::after {
            content: "";
            height: 1px;
            width: 4.5rem;
            background: linear-gradient(90deg, transparent, var(--vi-faq-gold));
        }
        .vi-faq__rule::after { transform: scaleX(-1); }
        .vi-faq__rule svg { width: 0.9rem; height: 0.9rem; color: var(--vi-faq-gold); }

        /* ---------- Accordion ---------- */
        .vi-faq__list {
            list-style: none;
            margin: 0;
            padding: 0;
            border-top: 1px solid rgba(197, 161, 91, 0.35);
        }

        .vi-faq__item {
            border-bottom: 1px solid rgba(197, 161, 91, 0.35);
        }

        .vi-faq__q {
            margin: 0;
        }

        .vi-faq__btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            width: 100%;
            min-height: 3.5rem;
            padding: 1.25rem 0.25rem;
            background: transparent;
            border: 0;
            text-align: left;
            cursor: pointer;
            color: var(--vi-faq-ivory);
            font-family: var(--font-heading, "Cormorant Garamond", serif);
            font-size: clamp(1.2rem, 2.6vw, 1.5rem);
            font-weight: 600;
            line-height: 1.35;
            overflow-wrap: anywhere;
            transition: color 0.25s ease;
        }
        .vi-faq__btn:hover,
        .vi-faq__btn[aria-expanded="true"] { color: var(--vi-faq-champagne); }

        .vi-faq__btn:focus-visible {
            outline: 2px solid var(--vi-faq-champagne);
            outline-offset: 3px;
            border-radius: 0.375rem;
        }

        .vi-faq__icon {
            position: relative;
            flex: 0 0 auto;
            width: 2rem;
            height: 2rem;
            border: 1px solid rgba(197, 161, 91, 0.6);
            border-radius: 9999px;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .vi-faq__icon::before,
        .vi-faq__icon::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0.8rem;
            height: 1.5px;
            background: var(--vi-faq-gold);
            transform: translate(-50%, -50%);
            transition: transform 0.3s ease, background-color 0.25s ease;
        }
        .vi-faq__icon::after { transform: translate(-50%, -50%) rotate(90deg); }

        .vi-faq__btn[aria-expanded="true"] .vi-faq__icon {
            background: var(--vi-faq-gold);
            border-color: var(--vi-faq-gold);
        }
        .vi-faq__btn[aria-expanded="true"] .vi-faq__icon::before,
        .vi-faq__btn[aria-expanded="true"] .vi-faq__icon::after { background: var(--vi-faq-navy); }
        .vi-faq__btn[aria-expanded="true"] .vi-faq__icon::after {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        /* Panel: grid-rows trick animates height without measuring it. */
        .vi-faq__panel {
            display: grid;
            grid-template-rows: 0fr;
            visibility: hidden;
            transition: grid-template-rows 0.3s ease, visibility 0s linear 0.3s;
        }
        .vi-faq__panel.is-open {
            grid-template-rows: 1fr;
            visibility: visible;
            transition: grid-template-rows 0.3s ease, visibility 0s;
        }
        .vi-faq__panel-inner { overflow: hidden; min-height: 0; }
        .vi-faq__answer {
            font-family: var(--font-body, "Inter", sans-serif);
            font-size: 1rem;
            line-height: 1.75;
            color: var(--vi-faq-beige);
            padding: 0 3.25rem 1.5rem 0.25rem;
            max-width: 46rem;
        }

        /* ---------- Pending state (shown when no approved FAQs exist) ---------- */
        .vi-faq__empty {
            position: relative;
            text-align: center;
            padding: clamp(2rem, 5vw, 3rem) 1.5rem;
            border: 1px solid rgba(197, 161, 91, 0.45);
            border-radius: 1rem;
            background: linear-gradient(160deg, rgba(20, 35, 59, 0.85), rgba(11, 18, 32, 0.9));
        }
        .vi-faq__empty::before {
            content: "";
            position: absolute;
            inset: 0.5rem;
            border: 1px solid rgba(197, 161, 91, 0.18);
            border-radius: 0.65rem;
            pointer-events: none;
        }
        .vi-faq__empty-icon { width: 2.75rem; height: 2.75rem; margin: 0 auto 1rem; color: var(--vi-faq-gold); }
        .vi-faq__empty-title {
            font-family: var(--font-heading, "Cormorant Garamond", serif);
            font-size: clamp(1.4rem, 3vw, 1.75rem);
            font-weight: 600;
            color: var(--vi-faq-champagne);
            margin: 0 0 0.5rem;
        }
        .vi-faq__empty-text {
            font-family: var(--font-body, "Inter", sans-serif);
            color: var(--vi-faq-beige);
            line-height: 1.7;
            margin: 0 auto;
            max-width: 30rem;
        }

        @media (max-width: 40rem) {
            .vi-faq { padding-left: 1rem; padding-right: 1rem; }
            .vi-faq__answer { padding-right: 0.25rem; }
            .vi-faq__yantra { width: 18rem; height: 18rem; right: -7rem; bottom: -7rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .vi-faq__panel,
            .vi-faq__panel.is-open,
            .vi-faq__icon,
            .vi-faq__icon::before,
            .vi-faq__icon::after,
            .vi-faq__btn { transition: none; }
        }
    </style>

    <!-- Decorative yantra, behind content -->
    <svg class="vi-faq__yantra" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false">
        <circle cx="100" cy="100" r="96"/>
        <circle cx="100" cy="100" r="78"/>
        <circle cx="100" cy="100" r="54"/>
        <polygon points="100,22 168,140 32,140"/>
        <polygon points="100,178 32,60 168,60"/>
        <circle cx="100" cy="100" r="8"/>
    </svg>

    <div class="vi-faq__inner">
        <header class="vi-faq__head">
            <p class="vi-faq__eyebrow">Need clarity?</p>
            <h2 id="vi-faq-heading" class="vi-faq__title">Frequently Asked Questions</h2>
            <p class="vi-faq__lead">Find answers to common questions about VedicInsight and our astrology consultation services.</p>
            <div class="vi-faq__rule" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
            </div>
        </header>

        <?php if ($hasFaqs) : ?>
            <ul class="vi-faq__list" data-vi-faq-list>
                <?php foreach ($publishedFaqs as $i => $faq) : ?>
                    <?php
                    $n       = $i + 1;
                    $btnId   = 'vi-faq-btn-' . $n;
                    $panelId = 'vi-faq-panel-' . $n;
                    ?>
                    <li class="vi-faq__item">
                        <h3 class="vi-faq__q">
                            <button type="button"
                                    id="<?= esc($btnId, 'attr') ?>"
                                    class="vi-faq__btn"
                                    aria-expanded="false"
                                    aria-controls="<?= esc($panelId, 'attr') ?>">
                                <span><?= esc($faq['question']) ?></span>
                                <span class="vi-faq__icon" aria-hidden="true"></span>
                            </button>
                        </h3>
                        <div id="<?= esc($panelId, 'attr') ?>"
                             class="vi-faq__panel"
                             role="region"
                             aria-labelledby="<?= esc($btnId, 'attr') ?>">
                            <div class="vi-faq__panel-inner">
                                <p class="vi-faq__answer"><?= esc($faq['answer']) ?></p>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <div class="vi-faq__empty">
                <svg class="vi-faq__empty-icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <circle cx="24" cy="24" r="19"/>
                    <path d="M18.5 19a5.5 5.5 0 1 1 8.2 4.8c-1.6.9-2.7 1.9-2.7 3.7"/>
                    <circle cx="24" cy="33" r="0.9" fill="currentColor"/>
                </svg>
                <p class="vi-faq__empty-title">Answers are on their way</p>
                <p class="vi-faq__empty-text">We are preparing clear answers to the questions we hear most. They will be published here soon.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($hasFaqs) : ?>
    <script>
        (function () {
            var root = document.querySelector('#faq [data-vi-faq-list]');
            if (!root) { return; }

            var buttons = Array.prototype.slice.call(root.querySelectorAll('.vi-faq__btn'));

            function setOpen(btn, open) {
                var panel = document.getElementById(btn.getAttribute('aria-controls'));
                if (!panel) { return; }
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                panel.classList.toggle('is-open', open);
            }

            buttons.forEach(function (btn, i) {
                btn.addEventListener('click', function () {
                    setOpen(btn, btn.getAttribute('aria-expanded') !== 'true');
                });

                // Arrow/Home/End move focus between questions (Enter/Space are native on buttons).
                btn.addEventListener('keydown', function (e) {
                    var next = null;
                    if (e.key === 'ArrowDown') { next = buttons[(i + 1) % buttons.length]; }
                    else if (e.key === 'ArrowUp') { next = buttons[(i - 1 + buttons.length) % buttons.length]; }
                    else if (e.key === 'Home') { next = buttons[0]; }
                    else if (e.key === 'End') { next = buttons[buttons.length - 1]; }
                    if (next) { e.preventDefault(); next.focus(); }
                });
            });
        })();
    </script>
    <?php endif; ?>
</section>