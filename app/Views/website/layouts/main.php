<!DOCTYPE html>
<html lang="<?= esc(service('request')->getLocale(), 'attr') ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'VedicInsight') ?></title>
    <meta name="description" content="<?= esc($description ?? '', 'attr') ?>">
    <meta name="theme-color" content="#0B1220">

    <!-- Fonts (loaded once, here only) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Compiled Tailwind CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/website/css/website.css') ?>">
</head>
<body class="bg-midnight text-ivory antialiased overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-gold focus:text-midnight focus:px-4 focus:py-2">Skip to content</a>

    <?= $this->renderSection('content') ?>

    <!-- Global website JavaScript -->
    <script src="<?= base_url('assets/website/js/app.js') ?>" defer></script>
</body>
</html>
