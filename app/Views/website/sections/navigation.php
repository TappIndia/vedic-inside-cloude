<!-- navigation section placeholder -->
 <?php
/**
 * SECTION: Navigation Bar
 * File:    app/Views/website/sections/navigation.php
 *
 * EDITABLE CONFIG (all content lives here so it is easy to change later)
 * ---------------------------------------------------------------------
 * - $logoSrc  : logo file is still pending (see docs/01-business/pending-content.md).
 *               When approved, set e.g. base_url('assets/images/logo/<file>') here.
 *               Until then a text wordmark placeholder is shown.
 * - Links     : only section anchors for sections that exist. "Home" uses the
 *               existing "/" route. "Contact" has no section/route yet -> '#'.
 * - Languages : presentation only. No switching is implemented; localisation
 *               files are not created yet (docs/04-architecture/localisation.md).
 * - CTA       : no booking route exists yet -> temporary '#'.
 */

$logoSrc = null; // PENDING: approved logo path

$navLinks = [
    ['key' => 'home',         'label' => 'Home',         'href' => site_url('/')],
    ['key' => 'about',        'label' => 'About Us',     'href' => '#about'],
    ['key' => 'services',     'label' => 'Services',     'href' => '#services'],
    ['key' => 'pricing',      'label' => 'Pricing',      'href' => '#pricing'],
    ['key' => 'how-it-works', 'label' => 'How It Works', 'href' => '#how-it-works'],
    ['key' => 'contact',      'label' => 'Contact',      'href' => '#'], // placeholder
];

$languages = [
    'en' => 'English',
    'hi' => 'हिन्दी',
    'mr' => 'मराठी',
    'kn' => 'ಕನ್ನಡ',
    'ta' => 'தமிழ்',
    'te' => 'తెలుగు',
    'ml' => 'മലയാളം',
];
$currentLang = 'en';

$ctaLabel = 'Book a Consultation';
$ctaHref  = '#'; // placeholder until a consultation route exists
?>

<style>
    /* All rules scoped to #vi-nav */
    #vi-nav {
        position: sticky;
        top: 0;
        z-index: 50;
        background: linear-gradient(180deg, #0B1220 0%, #101b30 100%);
        border-bottom: 1px solid rgba(197, 161, 91, .45);
        font-family: var(--font-body, "Inter", sans-serif);
        color: #F7F3EA;
    }
    #vi-nav *, #vi-nav *::before, #vi-nav *::after { box-sizing: border-box; }
    #vi-nav a { text-decoration: none; }

    #vi-nav .vi-nav__bar {
        max-width: 80rem;
        margin: 0 auto;
        padding: .75rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    /* Logo */
    #vi-nav .vi-nav__logo { display: inline-flex; align-items: center; gap: .6rem; flex-shrink: 0; }
    #vi-nav .vi-nav__logo img { height: 2.75rem; width: auto; max-width: 100%; }
    #vi-nav .vi-nav__mark { width: 2rem; height: 2rem; color: #C5A15B; flex-shrink: 0; }
    #vi-nav .vi-nav__word {
        font-family: var(--font-heading, "Cormorant Garamond", serif);
        font-size: 1.65rem;
        font-weight: 600;
        line-height: 1;
        letter-spacing: .02em;
        color: #E5CC91;
    }

    /* Desktop links */
    #vi-nav .vi-nav__links { display: none; align-items: center; gap: .25rem; margin: 0; padding: 0; list-style: none; }
    #vi-nav .vi-nav__link {
        position: relative;
        display: block;
        padding: .5rem .8rem;
        font-size: .9rem;
        font-weight: 500;
        letter-spacing: .02em;
        color: #F7F3EA;
        transition: color .25s ease;
    }
    #vi-nav .vi-nav__link::after {
        content: "";
        position: absolute;
        left: .8rem; right: .8rem; bottom: .15rem;
        height: 1px;
        background: linear-gradient(90deg, transparent, #C5A15B, transparent);
        transform: scaleX(0);
        transition: transform .3s ease;
    }
    #vi-nav .vi-nav__link:hover,
    #vi-nav .vi-nav__link.is-active { color: #E5CC91; }
    #vi-nav .vi-nav__link:hover::after,
    #vi-nav .vi-nav__link.is-active::after { transform: scaleX(1); }

    /* Right cluster */
    #vi-nav .vi-nav__right { display: none; align-items: center; gap: 1rem; }

    /* Language selector */
    #vi-nav .vi-nav__lang { position: relative; display: inline-flex; align-items: center; }
    #vi-nav .vi-nav__lang select {
        appearance: none;
        -webkit-appearance: none;
        background: rgba(20, 35, 59, .8);
        color: #E5CC91;
        border: 1px solid rgba(197, 161, 91, .45);
        border-radius: .5rem;
        padding: .45rem 1.8rem .45rem .7rem;
        font-size: .82rem;
        font-family: inherit;
        cursor: pointer;
        transition: border-color .25s ease;
    }
    #vi-nav .vi-nav__lang select:hover { border-color: #C5A15B; }
    #vi-nav .vi-nav__lang select option { background: #0B1220; color: #F7F3EA; }
    #vi-nav .vi-nav__lang svg {
        position: absolute; right: .55rem; width: .8rem; height: .8rem;
        color: #C5A15B; pointer-events: none;
    }

    /* CTA */
    #vi-nav .vi-nav__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: .65rem 1.3rem;
        border-radius: .5rem;
        border: 1px solid #C5A15B;
        background: linear-gradient(135deg, #E5CC91 0%, #C5A15B 100%);
        color: #0B1220;
        font-size: .88rem;
        font-weight: 600;
        letter-spacing: .02em;
        white-space: nowrap;
        transition: transform .25s ease, box-shadow .25s ease, filter .25s ease;
    }
    #vi-nav .vi-nav__cta:hover {
        transform: translateY(-1px);
        filter: brightness(1.06);
        box-shadow: 0 6px 16px rgba(197, 161, 91, .25);
    }
    #vi-nav .vi-nav__cta:active { transform: translateY(0); }

    /* Hamburger */
    #vi-nav .vi-nav__toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.75rem; height: 2.75rem;
        background: rgba(20, 35, 59, .8);
        border: 1px solid rgba(197, 161, 91, .45);
        border-radius: .5rem;
        color: #E5CC91;
        cursor: pointer;
        transition: border-color .25s ease;
    }
    #vi-nav .vi-nav__toggle:hover { border-color: #C5A15B; }
    #vi-nav .vi-nav__toggle span,
    #vi-nav .vi-nav__toggle span::before,
    #vi-nav .vi-nav__toggle span::after {
        display: block;
        width: 1.2rem; height: 2px;
        background: currentColor;
        border-radius: 2px;
        transition: transform .3s ease, background .3s ease;
    }
    #vi-nav .vi-nav__toggle span { position: relative; }
    #vi-nav .vi-nav__toggle span::before,
    #vi-nav .vi-nav__toggle span::after { content: ""; position: absolute; left: 0; }
    #vi-nav .vi-nav__toggle span::before { top: -6px; }
    #vi-nav .vi-nav__toggle span::after  { top: 6px; }
    #vi-nav .vi-nav__toggle[aria-expanded="true"] span { background: transparent; }
    #vi-nav .vi-nav__toggle[aria-expanded="true"] span::before { transform: translateY(6px) rotate(45deg); }
    #vi-nav .vi-nav__toggle[aria-expanded="true"] span::after  { transform: translateY(-6px) rotate(-45deg); }

    /* Mobile panel */
    #vi-nav .vi-nav__panel {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows .3s ease;
        border-top: 1px solid transparent;
    }
    #vi-nav .vi-nav__panel.is-open { grid-template-rows: 1fr; border-top-color: rgba(197, 161, 91, .25); }
    #vi-nav .vi-nav__panel-inner { overflow: hidden; min-height: 0; }
    #vi-nav .vi-nav__panel-body { max-width: 80rem; margin: 0 auto; padding: 1rem 1.25rem 1.5rem; }
    #vi-nav .vi-nav__mlist { list-style: none; margin: 0 0 1.25rem; padding: 0; }
    #vi-nav .vi-nav__mlink {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .9rem .25rem;
        border-bottom: 1px solid rgba(197, 161, 91, .18);
        font-family: var(--font-heading, "Cormorant Garamond", serif);
        font-size: 1.25rem;
        font-weight: 600;
        color: #F7F3EA;
        transition: color .25s ease, padding-left .25s ease;
    }
    #vi-nav .vi-nav__mlink::after { content: "✦"; font-size: .7rem; color: #C5A15B; opacity: .6; }
    #vi-nav .vi-nav__mlink:hover,
    #vi-nav .vi-nav__mlink.is-active { color: #E5CC91; padding-left: .6rem; }
    #vi-nav .vi-nav__mrow { display: flex; flex-direction: column; gap: .85rem; }
    #vi-nav .vi-nav__mrow .vi-nav__lang select { width: 100%; padding: .7rem 1.8rem .7rem .8rem; font-size: .9rem; }
    #vi-nav .vi-nav__mrow .vi-nav__lang { width: 100%; }
    #vi-nav .vi-nav__mrow .vi-nav__cta { width: 100%; padding: .85rem 1.3rem; }

    /* Focus */
    #vi-nav a:focus-visible,
    #vi-nav button:focus-visible,
    #vi-nav select:focus-visible {
        outline: 2px solid #E5CC91;
        outline-offset: 2px;
    }

    /* Desktop layout */
    @media (min-width: 1024px) {
        #vi-nav .vi-nav__bar { padding: .85rem 2rem; }
        #vi-nav .vi-nav__links,
        #vi-nav .vi-nav__right { display: flex; }
        #vi-nav .vi-nav__toggle,
        #vi-nav .vi-nav__panel { display: none; }
    }
    @media (min-width: 1024px) and (max-width: 1180px) {
        #vi-nav .vi-nav__link { padding: .5rem .55rem; font-size: .85rem; }
        #vi-nav .vi-nav__right { gap: .6rem; }
        #vi-nav .vi-nav__cta { padding: .6rem 1rem; font-size: .82rem; }
    }

    @media (prefers-reduced-motion: reduce) {
        #vi-nav *, #vi-nav *::before, #vi-nav *::after { transition: none !important; }
    }
</style>

<header id="vi-nav" aria-label="Main navigation">
    <div class="vi-nav__bar">

        <!-- Logo -->
        <a class="vi-nav__logo" href="<?= esc(site_url('/'), 'attr') ?>" aria-label="VedicInsight home">
            <?php if (! empty($logoSrc)): ?>
                <img src="<?= esc($logoSrc, 'attr') ?>" alt="VedicInsight">
            <?php else: ?>
                <!-- Placeholder wordmark until approved logo asset is supplied -->
                <svg class="vi-nav__mark" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true" focusable="false">
                    <circle cx="16" cy="16" r="14"/>
                    <path d="M16 4l3 9 9 3-9 3-3 9-3-9-9-3 9-3z"/>
                </svg>
                <span class="vi-nav__word">VedicInsight</span>
            <?php endif; ?>
        </a>

        <!-- Desktop links -->
        <nav aria-label="Primary">
            <ul class="vi-nav__links">
                <?php foreach ($navLinks as $link): ?>
                    <li>
                        <a class="vi-nav__link<?= $link['key'] === 'home' ? ' is-active' : '' ?>"
                           href="<?= esc($link['href'], 'attr') ?>"
                           data-nav="<?= esc($link['key'], 'attr') ?>"><?= esc($link['label']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- Desktop right cluster -->
        <div class="vi-nav__right">
            <div class="vi-nav__lang">
                <label for="vi-nav-lang" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;">Language</label>
                <select id="vi-nav-lang" data-vi-lang>
                    <?php foreach ($languages as $code => $name): ?>
                        <option value="<?= esc($code, 'attr') ?>" lang="<?= esc($code, 'attr') ?>"<?= $code === $currentLang ? ' selected' : '' ?>><?= esc($name) ?></option>
                    <?php endforeach; ?>
                </select>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M5 8l5 5 5-5"/></svg>
            </div>
            <a class="vi-nav__cta" href="<?= esc($ctaHref, 'attr') ?>"><?= esc($ctaLabel) ?></a>
        </div>

        <!-- Mobile toggle -->
        <button type="button" class="vi-nav__toggle" aria-expanded="false" aria-controls="vi-nav-panel" aria-label="Open menu">
            <span></span>
        </button>
    </div>

    <!-- Mobile panel -->
    <div class="vi-nav__panel" id="vi-nav-panel">
        <div class="vi-nav__panel-inner">
            <div class="vi-nav__panel-body">
                <ul class="vi-nav__mlist">
                    <?php foreach ($navLinks as $link): ?>
                        <li>
                            <a class="vi-nav__mlink<?= $link['key'] === 'home' ? ' is-active' : '' ?>"
                               href="<?= esc($link['href'], 'attr') ?>"
                               data-nav="<?= esc($link['key'], 'attr') ?>"><?= esc($link['label']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="vi-nav__mrow">
                    <div class="vi-nav__lang">
                        <label for="vi-nav-lang-m" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;">Language</label>
                        <select id="vi-nav-lang-m" data-vi-lang>
                            <?php foreach ($languages as $code => $name): ?>
                                <option value="<?= esc($code, 'attr') ?>" lang="<?= esc($code, 'attr') ?>"<?= $code === $currentLang ? ' selected' : '' ?>><?= esc($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M5 8l5 5 5-5"/></svg>
                    </div>
                    <a class="vi-nav__cta" href="<?= esc($ctaHref, 'attr') ?>"><?= esc($ctaLabel) ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
(function () {
    var nav = document.getElementById('vi-nav');
    if (!nav) return;

    var toggle = nav.querySelector('.vi-nav__toggle');
    var panel  = document.getElementById('vi-nav-panel');
    var mqDesktop = window.matchMedia('(min-width: 1024px)');

    function setOpen(open) {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        panel.classList.toggle('is-open', open);
        // Keep hidden links out of the tab order while closed
        panel.querySelectorAll('a, select').forEach(function (el) {
            el.tabIndex = open ? 0 : -1;
        });
    }
    setOpen(false);

    toggle.addEventListener('click', function () {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    panel.addEventListener('click', function (e) {
        if (e.target.closest('a')) setOpen(false);
    });
    nav.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });
    document.addEventListener('click', function (e) {
        if (!nav.contains(e.target) && toggle.getAttribute('aria-expanded') === 'true') setOpen(false);
    });
    var onMq = function (e) { if (e.matches) setOpen(false); };
    if (mqDesktop.addEventListener) mqDesktop.addEventListener('change', onMq);
    else if (mqDesktop.addListener) mqDesktop.addListener(onMq);

    // Keep the two language selectors in sync (presentation only, no switching yet)
    var selects = nav.querySelectorAll('[data-vi-lang]');
    selects.forEach(function (s) {
        s.addEventListener('change', function () {
            selects.forEach(function (o) { o.value = s.value; });
        });
    });

    // Active link: highlight the section currently in view
    var links = nav.querySelectorAll('[data-nav]');
    var map = {};
    links.forEach(function (a) {
        var h = a.getAttribute('href') || '';
        var i = h.indexOf('#');
        if (i > -1 && h.length > i + 1) {
            var t = document.getElementById(h.slice(i + 1));
            if (t) map[a.getAttribute('data-nav')] = t;
        }
    });

    function setActive(key) {
        links.forEach(function (a) {
            a.classList.toggle('is-active', a.getAttribute('data-nav') === key);
        });
    }

    var keys = Object.keys(map);
    if (keys.length && 'IntersectionObserver' in window) {
        var visible = {};
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { visible[en.target.id] = en.isIntersecting; });
            var current = 'home';
            keys.forEach(function (k) { if (visible[map[k].id]) current = k; });
            setActive(current);
        }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 });
        keys.forEach(function (k) { io.observe(map[k]); });
    }

    // Keep anchored sections from hiding under the sticky bar
    document.documentElement.style.scrollPaddingTop = nav.offsetHeight + 'px';
    window.addEventListener('resize', function () {
        document.documentElement.style.scrollPaddingTop = nav.offsetHeight + 'px';
    });
})();
</script>