<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/icons.php';

$pageTitle = $pageTitle ?? 'Phone, laptop & MacBook repairs';
$pageDescription = $pageDescription ?? 'MrPhone is an independent tech repair and retail group with nine stores across London and the Home Counties. Same-day phone, laptop and MacBook repairs, devices, accessories and a premium vape range.';
$currentPage = $currentPage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en-GB" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e($site['name']) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#fbfaf3">
    <meta property="og:title" content="<?= e($pageTitle) ?> · <?= e($site['name']) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='15' fill='%23facc15'/%3E%3Ctext x='32' y='43' font-family='Helvetica,Arial,sans-serif' font-size='25' font-weight='700' text-anchor='middle' fill='%231b1810'%3EMP%3C/text%3E%3C/svg%3E">

    <script>document.documentElement.classList.add('js');</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#1b1810',
                        paper: '#fbfaf3',
                        surface: '#f4f1e4',
                        raised: '#ffffff',
                        line: '#e7e1d0',
                        lime: '#facc15',
                        'lime-deep': '#eab308',
                        cream: '#201c14',
                        muted: '#6b6656'
                    },
                    fontFamily: {
                        sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Instrument Serif', 'Georgia', 'serif']
                    },
                    letterSpacing: {
                        tightest: '-0.045em'
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= e(asset('assets/css/custom.css')) ?>">
</head>
<body class="bg-paper font-sans text-cream antialiased selection:bg-lime selection:text-ink">

<a href="#main" class="skip-link">Skip to content</a>

<div class="hidden border-b border-line/70 bg-surface/80 text-[11px] uppercase tracking-[0.14em] text-muted sm:block">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-2.5 sm:px-8">
        <p class="flex items-center gap-2">
            <span class="relative flex h-1.5 w-1.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-lime opacity-70"></span>
                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-lime"></span>
            </span>
            Nine stores across London &amp; the Home Counties
        </p>
        <div class="flex items-center gap-5">
            <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="flex items-center gap-2 transition hover:text-cream">
                <?= icon('whatsapp', 'h-3.5 w-3.5', 1.7) ?>
                <span class="hidden md:inline">WhatsApp us</span>
            </a>
            <a href="mrphone-shop.php" class="flex items-center gap-2 transition hover:text-cream">
                <?= icon('pin', 'h-3.5 w-3.5', 1.8) ?>
                Find a store
            </a>
            <a href="<?= e(tel_href($stores[0]['phone'])) ?>" class="flex items-center gap-2 transition hover:text-cream">
                <?= icon('call', 'h-3.5 w-3.5', 1.8) ?>
                <?= e($stores[0]['phone']) ?>
            </a>
        </div>
    </div>
</div>

<header id="site-header" class="sticky top-0 z-50 border-b border-transparent transition-all duration-300">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-4 sm:px-8">
        <a href="index.php" class="group flex items-center gap-3" aria-label="<?= e($site['name']) ?> — home">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-lime text-[15px] font-extrabold tracking-tight text-ink transition-transform duration-300 group-hover:-rotate-6">MP</span>
            <span class="leading-none">
                <span class="block text-lg font-extrabold tracking-tightest">MrPhone</span>
                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.24em] text-muted">Mobile &amp; Vape</span>
            </span>
        </a>

        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Primary">
            <?php foreach ($nav as $item): ?>
                <?php if (!empty($item['children'])): ?>
                    <div class="relative" data-dropdown>
                        <button type="button"
                                class="nav-link flex items-center gap-1.5 rounded-full px-3.5 py-2 text-sm font-medium text-muted transition hover:bg-ink/5 hover:text-cream <?= page_is($item['key']) ? 'is-active' : '' ?>"
                                aria-expanded="false"
                                aria-controls="stores-dropdown"
                                data-dropdown-toggle>
                            <?= e($item['label']) ?>
                            <span class="transition-transform duration-300" data-dropdown-chevron><?= icon('chevron-right', 'h-3.5 w-3.5 rotate-90') ?></span>
                        </button>

                        <div id="stores-dropdown" class="dropdown" data-dropdown-panel hidden>
                            <div class="flex items-center justify-between gap-4 px-2 pb-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">Find your nearest shop</p>
                                <span class="text-[10px] font-semibold text-lime"><?= count($stores) ?> locations</span>
                            </div>
                            <div class="grid grid-cols-2 gap-1">
                                <?php foreach ($stores as $store): ?>
                                    <a href="<?= e(store_url($store['slug'])) ?>" class="dropdown-link group">
                                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-line bg-ink/[0.03] text-[10px] font-bold text-lime transition group-hover:border-lime/40 group-hover:bg-lime group-hover:text-ink">
                                            <?= e(substr($store['label'], 0, 1)) ?>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-xs font-semibold text-cream"><?= e($store['label']) ?></span>
                                            <span class="block truncate text-[10px] text-muted"><?= e($store['area']) ?></span>
                                        </span>
                                        <?= icon('arrow-up-right', 'ml-auto h-3.5 w-3.5 shrink-0 text-muted/50 transition group-hover:text-lime') ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-3 flex items-center justify-between gap-3 border-t border-line/80 px-2 pt-3">
                                <a href="mrphone-shop.php" class="text-[11px] font-semibold text-cream transition hover:text-lime">View all stores</a>
                                <a href="contact.php" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-lime">
                                    Book a repair <?= icon('arrow-right', 'h-3.5 w-3.5') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= e($item['href']) ?>"
                       class="nav-link rounded-full px-3.5 py-2 text-sm font-medium text-muted transition hover:bg-ink/5 hover:text-cream <?= page_is($item['key']) ? 'is-active' : '' ?>"
                       <?= page_is($item['key']) ? 'aria-current="page"' : '' ?>>
                        <?= e($item['label']) ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-3">
            <a href="contact.php" class="btn btn-primary hidden sm:inline-flex">
                Book a repair
                <?= icon('arrow-up-right', 'h-4 w-4') ?>
            </a>
            <button type="button" id="menu-toggle" class="grid h-11 w-11 place-items-center rounded-full border border-line text-cream transition hover:border-lime/60 hover:text-lime lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <span class="menu-icon"><?= icon('menu', 'h-5 w-5') ?></span>
                <span class="menu-icon hidden"><?= icon('close', 'h-5 w-5') ?></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu lg:hidden" hidden>
        <nav class="mx-auto max-w-7xl px-5 pb-8 pt-2 sm:px-8" aria-label="Mobile">
            <a href="index.php" class="flex items-center justify-between border-b border-line/70 py-4 text-lg font-semibold <?= page_is('home') ? 'text-lime' : 'text-cream' ?>">
                Home
                <?= icon('arrow-up-right', 'h-4 w-4 text-muted') ?>
            </a>

            <details class="border-b border-line/70">
                <summary class="flex cursor-pointer list-none items-center justify-between py-4 text-lg font-semibold text-cream">
                    Our stores
                    <span class="text-xs font-medium text-muted"><?= str_pad((string) count($stores), 2, '0', STR_PAD_LEFT) ?></span>
                </summary>
                <div class="grid grid-cols-1 gap-1 pb-4 sm:grid-cols-2">
                    <?php foreach ($stores as $store): ?>
                        <a href="<?= e(store_url($store['slug'])) ?>" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm text-muted transition hover:bg-ink/5 hover:text-cream">
                            <span><?= e($store['label']) ?></span>
                            <span class="text-[10px] uppercase tracking-[0.14em] text-muted/60"><?= e($store['area']) ?></span>
                        </a>
                    <?php endforeach; ?>
                    <a href="mrphone-shop.php" class="flex items-center gap-2 px-3 py-2.5 text-sm font-semibold text-lime">All stores <?= icon('arrow-right', 'h-4 w-4') ?></a>
                </div>
            </details>

            <?php foreach ($nav as $item): ?>
                <?php if (empty($item['children']) && $item['key'] !== 'home'): ?>
                    <a href="<?= e($item['href']) ?>" class="flex items-center justify-between border-b border-line/70 py-4 text-lg font-semibold <?= page_is($item['key']) ? 'text-lime' : 'text-cream' ?>">
                        <?= e($item['label']) ?>
                        <?= icon('arrow-up-right', 'h-4 w-4 text-muted') ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="mt-6 grid gap-3">
                <a href="contact.php" class="btn btn-primary w-full justify-center">Book a repair <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
                <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="btn btn-ghost w-full justify-center"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp us</a>
            </div>
            <p class="mt-5 flex items-center gap-2 text-xs text-muted"><?= icon('pin', 'h-4 w-4') ?> <?= count($stores) ?> stores · London &amp; the Home Counties</p>
        </nav>
    </div>
</header>

<main id="main">
