<?php
declare(strict_types=1);

/**
 * Standard interior page masthead.
 *
 * Expects (all optional except $heroTitle):
 *   $heroEyebrow, $heroTitle, $heroAccent, $heroText, $heroCta, $heroCtaHref
 */
$heroEyebrow = $heroEyebrow ?? 'MrPhone';
$heroAccent = $heroAccent ?? '';
$heroText = $heroText ?? '';
$heroCta = $heroCta ?? 'Book a repair';
$heroCtaHref = $heroCtaHref ?? 'contact.php';
?>
<section class="relative overflow-hidden border-b border-line/70 pb-16 pt-12 sm:pb-20 sm:pt-16">
    <div class="pointer-events-none absolute inset-0 hero-grid" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-20 -top-16 h-80 w-80 rounded-full bg-lime/10 blur-[110px]" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
        <nav class="flex items-center gap-2 text-[11px] uppercase tracking-[0.16em] text-muted" aria-label="Breadcrumb">
            <a href="index.php" class="transition hover:text-lime">Home</a>
            <span class="text-muted/40">/</span>
            <span class="text-cream"><?= e($pageTitle ?? '') ?></span>
        </nav>

        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <p class="eyebrow"><?= e($heroEyebrow) ?></p>
                <h1 class="mt-5 text-[2.6rem] font-extrabold leading-[0.98] tracking-tightest sm:text-5xl lg:text-6xl">
                    <?= e($heroTitle) ?>
                    <?php if ($heroAccent !== ''): ?>
                        <span class="serif-accent block text-lime"><?= e($heroAccent) ?></span>
                    <?php endif; ?>
                </h1>
            </div>
            <div class="lg:col-span-4">
                <?php if ($heroText !== ''): ?>
                    <p class="max-w-md text-sm leading-relaxed text-muted sm:text-base"><?= e($heroText) ?></p>
                <?php endif; ?>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="<?= e($heroCtaHref) ?>" class="btn btn-primary"><?= e($heroCta) ?> <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
                    <a href="<?= e(whatsapp_href('Hi MrPhone, I would like some help with a device.')) ?>" target="_blank" rel="noopener" class="btn btn-ghost"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>
