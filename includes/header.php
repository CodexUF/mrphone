<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/icons.php';

$pageTitle = $pageTitle ?? 'Phone, laptop & MacBook repairs';
$pageDescription = $pageDescription ?? 'MrPhone is an independent tech repair and retail group with eight stores across London and the Home Counties. Same-day phone, laptop and MacBook repairs, devices and accessories.';
$currentPage = $currentPage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en-GB" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e($site['name']) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#ffffff">
    <meta property="og:title" content="<?= e($pageTitle) ?> · <?= e($site['name']) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='15' fill='%23facc15'/%3E%3Ctext x='32' y='43' font-family='Helvetica,Arial,sans-serif' font-size='25' font-weight='800' text-anchor='middle' fill='%23111111'%3EMP%3C/text%3E%3C/svg%3E">

    <script>document.documentElement.classList.add('js');</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#111111',
                        paper: '#ffffff',
                        surface: '#f8f9fa',
                        raised: '#ffffff',
                        line: '#e5e7eb',
                        lime: '#facc15',
                        'lime-deep': '#eab308',
                        cream: '#111111',
                        muted: '#52525b'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    letterSpacing: {
                        tightest: '-0.04em'
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= e(asset('assets/css/custom.css')) ?>">
</head>
<body class="bg-paper font-sans text-cream antialiased selection:bg-lime selection:text-ink">

<a href="#main" class="skip-link">Skip to content</a>

<header id="site-header" class="sticky top-0 z-50 border-b border-line/80 bg-paper/95 backdrop-blur transition-all duration-300">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3.5 sm:px-8">
        <a href="index.php" class="group flex shrink-0 items-center gap-2.5" aria-label="<?= e($site['name']) ?> — home">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-lime text-[14px] font-extrabold tracking-tight text-ink transition-transform duration-300 group-hover:-rotate-6">MP</span>
            <span class="text-xl font-extrabold tracking-tightest text-cream">Mr<span class="text-lime">Phone</span></span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary">
            <?php foreach ($nav as $item): ?>
                <a href="<?= e($item['href']) ?>"
                   class="nav-link rounded-full px-3.5 py-2 text-sm font-semibold text-muted transition hover:bg-ink/[0.04] hover:text-cream <?= page_is($item['key']) ? 'is-active' : '' ?>"
                   <?= page_is($item['key']) ? 'aria-current="page"' : '' ?>>
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <form action="search.php" method="get" role="search" class="hidden items-center rounded-full border border-line bg-surface px-3 transition focus-within:border-lime xl:flex">
                <span class="text-muted"><?= icon('search', 'h-4 w-4') ?></span>
                <label for="site-search" class="sr-only">Search devices or repairs</label>
                <input id="site-search" type="search" name="q" placeholder="Search devices or repairs..." class="w-48 bg-transparent px-2.5 py-2 text-sm text-cream placeholder:text-muted/80 focus:outline-none">
            </form>
            <a href="contact.php" class="btn btn-primary hidden sm:inline-flex">
                Book a repair
            </a>
            <button type="button" id="menu-toggle" class="grid h-10 w-10 place-items-center rounded-full border border-line text-cream transition hover:border-lime lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span class="menu-icon"><?= icon('menu', 'h-5 w-5') ?></span>
                <span class="menu-icon hidden"><?= icon('close', 'h-5 w-5') ?></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu lg:hidden" hidden>
        <nav class="mx-auto max-w-7xl px-5 pb-8 pt-2 sm:px-8" aria-label="Mobile">
            <form action="search.php" method="get" role="search" class="mb-4 flex items-center rounded-full border border-line bg-surface px-4">
                <span class="text-muted"><?= icon('search', 'h-4 w-4') ?></span>
                <label for="mobile-search" class="sr-only">Search devices or repairs</label>
                <input id="mobile-search" type="search" name="q" placeholder="Search devices or repairs..." class="w-full bg-transparent px-2.5 py-3 text-sm text-cream placeholder:text-muted/80 focus:outline-none">
            </form>

            <?php foreach ($nav as $item): ?>
                <a href="<?= e($item['href']) ?>" class="flex items-center justify-between border-b border-line/80 py-4 text-base font-semibold <?= page_is($item['key']) ? 'text-cream' : 'text-muted' ?>">
                    <?= e($item['label']) ?>
                    <?= icon('arrow-up-right', 'h-4 w-4 text-muted/60') ?>
                </a>
            <?php endforeach; ?>

            <div class="mt-6 grid gap-3">
                <a href="contact.php" class="btn btn-primary w-full justify-center">Book a repair</a>
                <a href="mrphone-shop.php" class="btn btn-ghost w-full justify-center"><?= icon('pin', 'h-4 w-4') ?> Find a store</a>
            </div>
        </nav>
    </div>
</header>

<main id="main">
