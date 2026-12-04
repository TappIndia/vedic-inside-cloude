<!-- announcement section placeholder -->
<?php
/**
 * Announcement Bar
 *
 * EDIT HERE: message and optional link.
 * Pass $announcementMessage / $announcementLinkText / $announcementLinkUrl
 * from the controller or edit the defaults below.
 *
 * PLACEHOLDER: the message below is the approved brand tagline, used as a neutral
 * stand-in. Real announcement copy is pending approval (see docs/01-business/pending-content.md).
 * No link is shown until $announcementLinkUrl is set. No destination is invented.
 */
$announcementMessage  = $announcementMessage  ?? 'Welcome to VedicInsight. Discover • Understand • Transform.';
$announcementLinkText = $announcementLinkText ?? '';
$announcementLinkUrl  = $announcementLinkUrl  ?? '';
$showAnnouncementLink = ($announcementLinkText !== '' && $announcementLinkUrl !== '');
?>
<div id="vi-announcement" role="region" aria-label="Announcement"
     class="relative w-full bg-midnight">
    <div class="vi-announcement__inner mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-3 gap-y-1 px-4 py-2 text-center sm:px-6 lg:px-8">

        <!-- Gold announcement icon (decorative) -->
        <svg class="vi-announcement__icon h-4 w-4 shrink-0 text-gold" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1z"/>
            <path d="M15.5 8.5a5 5 0 0 1 0 7"/>
            <path d="M18.5 6a9 9 0 0 1 0 12"/>
        </svg>

        <p class="vi-announcement__text min-w-0 text-xs leading-snug tracking-wide text-champagne sm:text-sm">
            <?= esc($announcementMessage) ?>
        </p>

        <?php if ($showAnnouncementLink): ?>
            <a href="<?= esc($announcementLinkUrl, 'attr') ?>"
               class="vi-announcement__link shrink-0 text-xs font-medium text-ivory underline decoration-gold/60 underline-offset-4 transition-colors hover:text-champagne hover:decoration-champagne sm:text-sm">
                <?= esc($announcementLinkText) ?>
            </a>
        <?php endif; ?>
    </div>
</div>

<style>
    #vi-announcement {
        border-bottom: 1px solid rgba(197, 161, 91, 0.45);
        background-image: linear-gradient(90deg, #0B1220 0%, #14233B 50%, #0B1220 100%);
        overflow: hidden;
    }
    /* Fine gold accent: small diamonds flanking the content on wide screens */
    #vi-announcement::before,
    #vi-announcement::after {
        content: "";
        position: absolute;
        top: 50%;
        width: 5px;
        height: 5px;
        background: #C5A15B;
        opacity: 0.7;
        transform: translateY(-50%) rotate(45deg);
        pointer-events: none;
        display: none;
    }
    #vi-announcement::before { left: 1.5rem; }
    #vi-announcement::after  { right: 1.5rem; }
    @media (min-width: 1024px) {
        #vi-announcement::before,
        #vi-announcement::after { display: block; }
    }
    #vi-announcement .vi-announcement__text { overflow-wrap: anywhere; }
    #vi-announcement .vi-announcement__link:focus-visible {
        outline: 2px solid #E5CC91;
        outline-offset: 3px;
        border-radius: 2px;
    }
</style>