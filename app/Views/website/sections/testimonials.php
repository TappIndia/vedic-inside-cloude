<!-- testimonials section placeholder -->
 <?php
/**
 * TESTIMONIALS SECTION — VedicInsight
 *
 * CONTENT GATE (see docs/01-business/pending-content.md):
 * No approved, permissioned testimonials exist yet, so this section shows a
 * premium "pending" state. No fictional reviews, names, portraits or ratings.
 *
 * TO PUBLISH A REAL TESTIMONIAL LATER:
 * Add an entry to $testimonials below with 'approved' => true.
 *   'quote'          => approved wording, exactly as supplied
 *   'name'           => only if the customer gave permission, otherwise ''
 *   'detail'         => optional approved context (e.g. service used), or ''
 *   'photo'          => only if permission granted (path under public/), or ''
 *   'photo_alt'      => alt text for the photo
 * Entries without 'approved' => true are never displayed.
 * Do not add ratings or review dates unless they are genuine and approved.
 */

$testimonials = $testimonials ?? [
    // Example shape (leave commented out until a real, permissioned testimonial exists):
    // [
    //     'approved'  => true,
    //     'quote'     => '',
    //     'name'      => '',
    //     'detail'    => '',
    //     'photo'     => '',
    //     'photo_alt' => '',
    // ],
];

$approved = array_values(array_filter(
    $testimonials,
    static fn ($t) => is_array($t) && ! empty($t['approved']) && trim((string) ($t['quote'] ?? '')) !== ''
));
$hasApproved = count($approved) > 0;

// Editable section copy (approved)
$eyebrow     = 'VOICES OF EXPERIENCE';
$heading     = 'Experiences That Matter';
$supporting  = 'Every consultation is an opportunity for reflection, understanding and meaningful guidance.';
$pendingText = 'Customer testimonials will be featured here once approved.';
?>

<section id="vi-testimonials" class="vi-tm relative overflow-hidden" aria-labelledby="vi-tm-heading">

    <!-- Decorative backdrop (behind content) -->
    <div class="vi-tm__bg" aria-hidden="true"></div>
    <svg class="vi-tm__mandala" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.8" aria-hidden="true" focusable="false">
        <circle cx="100" cy="100" r="96"/>
        <circle cx="100" cy="100" r="78"/>
        <circle cx="100" cy="100" r="52"/>
        <circle cx="100" cy="100" r="26"/>
        <g>
            <path d="M100 4 L108 40 L100 52 L92 40 Z"/>
            <path d="M100 196 L108 160 L100 148 L92 160 Z"/>
            <path d="M4 100 L40 92 L52 100 L40 108 Z"/>
            <path d="M196 100 L160 92 L148 100 L160 108 Z"/>
            <path d="M32 32 L58 54 L54 58 L32 32 Z"/>
            <path d="M168 32 L146 58 L142 54 L168 32 Z"/>
            <path d="M32 168 L54 142 L58 146 L32 168 Z"/>
            <path d="M168 168 L142 146 L146 142 L168 168 Z"/>
        </g>
    </svg>

    <div class="vi-tm__inner mx-auto w-full max-w-6xl px-5 sm:px-8 lg:px-10 py-16 sm:py-20 lg:py-24 relative">

        <!-- Heading -->
        <header class="vi-tm__head text-center mx-auto">
            <p class="vi-tm__eyebrow"><?= esc($eyebrow) ?></p>
            <h2 id="vi-tm-heading" class="vi-tm__title"><?= esc($heading) ?></h2>
            <div class="vi-tm__sep" aria-hidden="true">
                <span></span>
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" focusable="false"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
                <span></span>
            </div>
            <p class="vi-tm__lead"><?= esc($supporting) ?></p>
        </header>

        <?php if ($hasApproved): ?>

            <!-- Approved testimonials -->
            <ul class="vi-tm__grid" role="list">
                <?php foreach ($approved as $t): ?>
                    <li class="vi-tm__card">
                        <svg class="vi-tm__qmark" viewBox="0 0 32 32" width="26" height="26" fill="currentColor" aria-hidden="true" focusable="false">
                            <path d="M13 7C8 9 5 13 5 19v6h8v-8H9c0-3 1.5-5 4-6zm14 0c-5 2-8 6-8 12v6h8v-8h-4c0-3 1.5-5 4-6z"/>
                        </svg>
                        <blockquote class="vi-tm__quote">
                            <p><?= esc($t['quote']) ?></p>
                        </blockquote>
                        <?php
                            $name   = trim((string) ($t['name'] ?? ''));
                            $detail = trim((string) ($t['detail'] ?? ''));
                            $photo  = trim((string) ($t['photo'] ?? ''));
                        ?>
                        <?php if ($name !== '' || $detail !== '' || $photo !== ''): ?>
                            <footer class="vi-tm__who">
                                <?php if ($photo !== ''): ?>
                                    <img class="vi-tm__photo" src="<?= esc(base_url($photo), 'attr') ?>" alt="<?= esc($t['photo_alt'] ?? '', 'attr') ?>" width="48" height="48" loading="lazy">
                                <?php endif; ?>
                                <div>
                                    <?php if ($name !== ''): ?><cite class="vi-tm__name"><?= esc($name) ?></cite><?php endif; ?>
                                    <?php if ($detail !== ''): ?><span class="vi-tm__detail"><?= esc($detail) ?></span><?php endif; ?>
                                </div>
                            </footer>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        <?php else: ?>

            <!-- Pending state: intentional, premium, no invented reviews -->
            <div class="vi-tm__pending mx-auto" role="note">
                <span class="vi-tm__corner vi-tm__corner--tl" aria-hidden="true"></span>
                <span class="vi-tm__corner vi-tm__corner--tr" aria-hidden="true"></span>
                <span class="vi-tm__corner vi-tm__corner--bl" aria-hidden="true"></span>
                <span class="vi-tm__corner vi-tm__corner--br" aria-hidden="true"></span>

                <div class="vi-tm__orb" aria-hidden="true">
                    <svg viewBox="0 0 32 32" width="30" height="30" fill="currentColor" focusable="false">
                        <path d="M13 7C8 9 5 13 5 19v6h8v-8H9c0-3 1.5-5 4-6zm14 0c-5 2-8 6-8 12v6h8v-8h-4c0-3 1.5-5 4-6z"/>
                    </svg>
                </div>

                <p class="vi-tm__pending-text"><?= esc($pendingText) ?></p>
                <p class="vi-tm__pending-sub">We share experiences only with the customer's permission.</p>
            </div>

        <?php endif; ?>

    </div>
</section>

<style>
    /* All rules scoped to #vi-testimonials / .vi-tm* — nothing leaks to other sections. */
    #vi-testimonials {
        --vi-tm-navy: #0B1220;
        --vi-tm-royal: #14233B;
        --vi-tm-gold: #C5A15B;
        --vi-tm-champagne: #E5CC91;
        --vi-tm-ivory: #F7F3EA;
        --vi-tm-beige: #B9B2A5;
        background: var(--vi-tm-navy);
        color: var(--vi-tm-ivory);
        border-top: 1px solid rgba(197, 161, 91, 0.22);
        isolation: isolate;
    }

    #vi-testimonials .vi-tm__bg {
        position: absolute;
        inset: 0;
        z-index: -2;
        pointer-events: none;
        background:
            radial-gradient(ellipse 60% 55% at 50% 0%, rgba(197, 161, 91, 0.10), transparent 70%),
            linear-gradient(180deg, #0B1220 0%, #101c31 55%, #0B1220 100%);
    }

    #vi-testimonials .vi-tm__mandala {
        position: absolute;
        z-index: -1;
        right: -90px;
        bottom: -90px;
        width: min(420px, 70vw);
        height: auto;
        color: var(--vi-tm-gold);
        opacity: 0.10;
        pointer-events: none;
    }

    /* Heading */
    #vi-testimonials .vi-tm__head { max-width: 40rem; }

    #vi-testimonials .vi-tm__eyebrow {
        font-family: "Inter", sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.22em;
        color: var(--vi-tm-gold);
    }

    #vi-testimonials .vi-tm__title {
        margin-top: 0.75rem;
        font-family: "Cormorant Garamond", serif;
        font-weight: 600;
        font-size: clamp(2rem, 4.6vw, 3.1rem);
        line-height: 1.12;
        color: var(--vi-tm-champagne);
    }

    #vi-testimonials .vi-tm__sep {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin: 1.1rem auto 1.2rem;
        color: var(--vi-tm-gold);
    }
    #vi-testimonials .vi-tm__sep span {
        display: block;
        width: 64px;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--vi-tm-gold));
    }
    #vi-testimonials .vi-tm__sep span:last-child {
        background: linear-gradient(270deg, transparent, var(--vi-tm-gold));
    }

    #vi-testimonials .vi-tm__lead {
        font-family: "Inter", sans-serif;
        font-size: 1rem;
        line-height: 1.7;
        color: var(--vi-tm-beige);
    }

    /* Pending state */
    #vi-testimonials .vi-tm__pending {
        position: relative;
        margin-top: 3rem;
        max-width: 40rem;
        padding: 2.75rem 1.5rem 2.5rem;
        text-align: center;
        border-radius: 1.25rem;
        border: 1px solid rgba(197, 161, 91, 0.45);
        background:
            radial-gradient(ellipse 80% 70% at 50% 0%, rgba(197, 161, 91, 0.12), transparent 70%),
            linear-gradient(160deg, #14233B 0%, #0f1a2e 100%);
        box-shadow: inset 0 0 0 5px rgba(11, 18, 32, 0.9), inset 0 0 0 6px rgba(197, 161, 91, 0.18);
    }

    #vi-testimonials .vi-tm__orb {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: 1.25rem;
        border-radius: 999px;
        color: var(--vi-tm-gold);
        border: 1px solid rgba(197, 161, 91, 0.5);
        background: rgba(11, 18, 32, 0.7);
    }

    #vi-testimonials .vi-tm__pending-text {
        font-family: "Cormorant Garamond", serif;
        font-size: clamp(1.35rem, 3vw, 1.75rem);
        font-weight: 500;
        line-height: 1.35;
        color: var(--vi-tm-ivory);
        overflow-wrap: anywhere;
    }

    #vi-testimonials .vi-tm__pending-sub {
        margin-top: 0.75rem;
        font-family: "Inter", sans-serif;
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--vi-tm-beige);
    }

    #vi-testimonials .vi-tm__corner {
        position: absolute;
        width: 18px;
        height: 18px;
        border: 1px solid var(--vi-tm-gold);
        pointer-events: none;
    }
    #vi-testimonials .vi-tm__corner--tl { top: 12px; left: 12px; border-width: 1px 0 0 1px; }
    #vi-testimonials .vi-tm__corner--tr { top: 12px; right: 12px; border-width: 1px 1px 0 0; }
    #vi-testimonials .vi-tm__corner--bl { bottom: 12px; left: 12px; border-width: 0 0 1px 1px; }
    #vi-testimonials .vi-tm__corner--br { bottom: 12px; right: 12px; border-width: 0 1px 1px 0; }

    /* Approved testimonial cards (used only when approved content exists) */
    #vi-testimonials .vi-tm__grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
        margin-top: 3rem;
        padding: 0;
        list-style: none;
    }
    @media (min-width: 768px)  { #vi-testimonials .vi-tm__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1100px) { #vi-testimonials .vi-tm__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }

    #vi-testimonials .vi-tm__card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 1.1rem;
        padding: 1.75rem 1.5rem;
        border-radius: 1rem;
        border: 1px solid rgba(197, 161, 91, 0.35);
        background: linear-gradient(160deg, #14233B 0%, #0f1a2e 100%);
    }

    #vi-testimonials .vi-tm__qmark { color: var(--vi-tm-gold); opacity: 0.85; }

    #vi-testimonials .vi-tm__quote {
        flex: 1 1 auto;
        margin: 0;
        font-family: "Cormorant Garamond", serif;
        font-size: 1.2rem;
        line-height: 1.6;
        color: var(--vi-tm-ivory);
        overflow-wrap: anywhere;
    }

    #vi-testimonials .vi-tm__who {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(197, 161, 91, 0.25);
    }
    #vi-testimonials .vi-tm__photo {
        width: 48px;
        height: 48px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid var(--vi-tm-gold);
    }
    #vi-testimonials .vi-tm__name {
        display: block;
        font-family: "Inter", sans-serif;
        font-style: normal;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--vi-tm-champagne);
    }
    #vi-testimonials .vi-tm__detail {
        display: block;
        font-family: "Inter", sans-serif;
        font-size: 0.8rem;
        color: var(--vi-tm-beige);
    }

    @media (max-width: 480px) {
        #vi-testimonials .vi-tm__pending { padding: 2.25rem 1.1rem 2rem; }
        #vi-testimonials .vi-tm__mandala { right: -120px; bottom: -120px; }
    }
</style>