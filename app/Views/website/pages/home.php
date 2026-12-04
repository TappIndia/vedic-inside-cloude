<?= $this->extend('website/layouts/main') ?>

<?= $this->section('content') ?>

<?= view('website/sections/announcement') ?>
<?= view('website/sections/navigation') ?>

<main id="main-content">
    <?= view('website/sections/hero') ?>
    <?= view('website/sections/trust') ?>
    <?= view('website/sections/about') ?>
    <?= view('website/sections/services') ?>
    <?= view('website/sections/pricing') ?>
    <?= view('website/sections/why-choose-us') ?>
    <?= view('website/sections/how-it-works') ?>
    <?= view('website/sections/testimonials') ?>
    <?= view('website/sections/faq') ?>
    <?= view('website/sections/final-cta') ?>
</main>

<?= view('website/sections/footer') ?>

<?= $this->endSection() ?>
