<!-- faq section placeholder -->
 <?php
/**
 * FAQ section — app/Views/website/sections/faq.php
 *
 * CONTENT STATUS: No approved FAQ content exists yet (docs/01-business/pending-content.md).
 *
 * How to publish an FAQ:
 *   1. Write the approved answer into the entry below (or add a new entry).
 *   2. Set 'approved' => true.
 * Only entries with 'approved' => true AND a non-empty answer are ever rendered.
 * Everything with 'approved' => false is a draft and never reaches the page.
 *
 * The five draft questions below come from the design mockup. The mockup is a
 * visual reference only, so they stay unpublished until the business approves
 * both the question and its answer (several touch booking, charges and privacy).
 *
 * A controller may pass its own list as $faqItems with the same shape.
 * Translation-ready: swap strings for lang('Faq.key') once language files exist.
 */

$faqItems = $faqItems ?? [
    ['approved' => true, 'question' => 'What is Vedic astrology?',            'answer' => 'ASDF dsds'],
    ['approved' => true, 'question' => 'How do I book a consultation?',       'answer' => 'dsds dsdfgfg'],
    ['approved' => true, 'question' => 'Is my personal information safe?',    'answer' => 'fdf fggh jhjhj'],
    ['approved' => true, 'question' => 'What are the consultation charges?',  'answer' => 'fgfgfg ghhghg'],
    ['approved' => true, 'question' => 'Can I consult online?',               'answer' => ''],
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
            padding: clamp(3.5rem, 7vw, 6rem) 1.25rem;
            background:
                radial-gradient(50rem 24rem at 50% 0%, rgba(197, 161, 91, 0.10), transparent 70%),
                linear-gradient(180deg, #0B1220 0%, #0f1a2e 50%, #0B1220 100%);
            border-top: 1px solid rgba(197, 161, 91, 0.22);
        }

        /* Edge mandalas, half off-canvas, behind content */
        .vi-faq__wheel {
            position: absolute;
            top: 50%;
            width: clamp(11rem, 22vw, 20rem);
            height: clamp(11rem, 22vw, 20rem);
            color: var(--vi-faq-gold);
            opacity: 0.32;
            pointer-events: none;
            z-index: -1;
        }
        .vi-faq__wheel--l { left: 0; transform: translate(-52%, -50%); }
        .vi-faq__wheel--r { right: 0; transform: translate(52%, -50%); }

        .vi-faq__inner { width: 100%; max-width: 56rem; margin: 0 auto; }

        .vi-faq__head { text-align: center; margin-bottom: clamp(1.75rem, 4vw, 2.5rem); }

        .vi-faq__eyebrow {
            font-family: var(--font-body, "Inter", sans-serif);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--vi-faq-gold);
            margin: 0 0 0.75rem;
        }

        /* Title flanked by ornamental rules, as in the mockup */
        .vi-faq__titlebar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.85rem;
        }
        .vi-faq__titlebar::before,
        .vi-faq__titlebar::after {
            content: "";
            flex: 1 1 0;
            max-width: 12rem;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--vi-faq-gold));
        }
        .vi-faq__titlebar::after { transform: scaleX(-1); }
        .vi-faq__orn { flex: 0 0 auto; width: 0.95rem; height: 0.95rem; color: var(--vi-faq-gold); }

        .vi-faq__title {
            font-family: var(--font-heading, "Cormorant Garamond", serif);
            font-weight: 600;
            font-size: clamp(1.75rem, 4.2vw, 2.6rem);
            line-height: 1.2;
            color: var(--vi-faq-champagne);
            margin: 0;
            text-align: center;
        }

        .vi-faq__lead {
            font-family: var(--font-body, "Inter", sans-serif);
            font-size: 0.95rem;
            line-height: 1.7;
            color: var(--vi-faq-beige);
            max-width: 34rem;
            margin: 0.9rem auto 0;
        }

        /* ---------- Accordion: boxed rows ---------- */
        .vi-faq__list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.65rem;
            counter-reset: vi-faq;
        }

        .vi-faq__item {
            counter-increment: vi-faq;
            border: 1px solid rgba(197, 161, 91, 0.55);
            border-radius: 0.5rem;
            background: linear-gradient(180deg, rgba(20, 35, 59, 0.55), rgba(11, 18, 32, 0.75));
            transition: border-color 0.25s ease, background-color 0.25s ease;
        }
        .vi-faq__item:hover,
        .vi-faq__item:has(.vi-faq__btn[aria-expanded="true"]) { border-color: var(--vi-faq-champagne); }

        .vi-faq__q { margin: 0; }

        .vi-faq__btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            width: 100%;
            min-height: 3.25rem;
            padding: 0.85rem 1.1rem;
            background: transparent;
            border: 0;
            border-radius: 0.5rem;
            text-align: left;
            cursor: pointer;
            color: var(--vi-faq-ivory);
            font-family: var(--font-heading, "Cormorant Garamond", serif);
            font-size: clamp(1.05rem, 2.2vw, 1.25rem);
            font-weight: 600;
            line-height: 1.35;
            overflow-wrap: anywhere;
            transition: color 0.25s ease;
        }
        .vi-faq__btn:hover,
        .vi-faq__btn[aria-expanded="true"] { color: var(--vi-faq-champagne); }
        .vi-faq__btn:focus-visible { outline: 2px solid var(--vi-faq-champagne); outline-offset: 2px; }

        .vi-faq__label::before {
            content: counter(vi-faq) ".";
            display: inline-block;
            min-width: 1.6rem;
            color: var(--vi-faq-champagne);
        }

        /* Plain gold plus that becomes a minus */
        .vi-faq__icon { position: relative; flex: 0 0 auto; width: 1rem; height: 1rem; }
        .vi-faq__icon::before,
        .vi-faq__icon::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 2px;
            background: var(--vi-faq-gold);
            border-radius: 1px;
            transform: translate(-50%, -50%);
            transition: transform 0.3s ease;
        }
        .vi-faq__icon::after { transform: translate(-50%, -50%) rotate(90deg); }
        .vi-faq__btn[aria-expanded="true"] .vi-faq__icon::after { transform: translate(-50%, -50%) rotate(0deg); }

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
            font-size: 0.95rem;
            line-height: 1.75;
            color: var(--vi-faq-beige);
            margin: 0 1.1rem;
            padding: 0.85rem 0 1.1rem 1.6rem;
            border-top: 1px solid rgba(197, 161, 91, 0.22);
        }

        /* ---------- Pending state ---------- */
        .vi-faq__empty {
            position: relative;
            text-align: center;
            padding: clamp(2rem, 5vw, 3rem) 1.5rem;
            border: 1px solid rgba(197, 161, 91, 0.55);
            border-radius: 0.5rem;
            background: linear-gradient(180deg, rgba(20, 35, 59, 0.55), rgba(11, 18, 32, 0.75));
        }
        .vi-faq__empty::before {
            content: "";
            position: absolute;
            inset: 0.4rem;
            border: 1px solid rgba(197, 161, 91, 0.18);
            border-radius: 0.3rem;
            pointer-events: none;
        }
        .vi-faq__empty-icon { width: 2.5rem; height: 2.5rem; margin: 0 auto 0.9rem; color: var(--vi-faq-gold); }
        .vi-faq__empty-title {
            font-family: var(--font-heading, "Cormorant Garamond", serif);
            font-size: clamp(1.35rem, 3vw, 1.7rem);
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
            .vi-faq__titlebar::before, .vi-faq__titlebar::after { max-width: 3rem; }
            .vi-faq__btn { padding: 0.8rem 0.9rem; }
            .vi-faq__answer { margin: 0 0.9rem; padding-left: 0; }
            .vi-faq__wheel { opacity: 0.2; }
        }

        @media (prefers-reduced-motion: reduce) {
            .vi-faq__panel, .vi-faq__panel.is-open,
            .vi-faq__icon::before, .vi-faq__icon::after,
            .vi-faq__btn, .vi-faq__item { transition: none; }
        }
    </style>

    <!-- Decorative edge mandalas (behind content) -->
    <svg class="vi-faq__wheel vi-faq__wheel--l" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.8" aria-hidden="true" focusable="false">
        <circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="84"/><circle cx="100" cy="100" r="62"/><circle cx="100" cy="100" r="40"/>
        <path d="M100 4v192M4 100h192M32 32l136 136M168 32L32 168"/>
        <polygon points="100,30 160,135 40,135"/><polygon points="100,170 40,65 160,65"/>
        <path stroke-dasharray="1 5" d="M100 8a92 92 0 1 1-.1 0"/>
    </svg>
    <svg class="vi-faq__wheel vi-faq__wheel--r" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.8" aria-hidden="true" focusable="false">
        <circle cx="100" cy="100" r="96"/><circle cx="100" cy="100" r="84"/><circle cx="100" cy="100" r="62"/><circle cx="100" cy="100" r="40"/>
        <path d="M100 4v192M4 100h192M32 32l136 136M168 32L32 168"/>
        <polygon points="100,30 160,135 40,135"/><polygon points="100,170 40,65 160,65"/>
        <path stroke-dasharray="1 5" d="M100 8a92 92 0 1 1-.1 0"/>
    </svg>

    <div class="vi-faq__inner">
        <header class="vi-faq__head">
            <p class="vi-faq__eyebrow">Need clarity?</p>
            <div class="vi-faq__titlebar">
                <svg class="vi-faq__orn" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
                <h2 id="vi-faq-heading" class="vi-faq__title">Frequently Asked Questions</h2>
                <svg class="vi-faq__orn" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
            </div>
            <p class="vi-faq__lead">Find answers to common questions about VedicInsight and our astrology consultation services.</p>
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
                                <span class="vi-faq__label"><?= esc($faq['question']) ?></span>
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