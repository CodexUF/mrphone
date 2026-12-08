<?php
declare(strict_types=1);

/** Reusable closing call-to-action band. */
$ctaTitle = $ctaTitle ?? 'Ready when you are.';
$ctaText = $ctaText ?? 'Walk into any MrPhone store for a free diagnosis, or send us the details and we will come back with a price and a time.';
$ctaPrimary = $ctaPrimary ?? 'Book a repair';
$ctaPrimaryHref = $ctaPrimaryHref ?? 'contact.php';
?>
<section class="pb-20 sm:pb-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="card card--accent relative overflow-hidden p-8 sm:p-12">
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-lime/15 blur-[80px]" aria-hidden="true"></div>
            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="eyebrow">Next step</p>
                    <h2 class="mt-4 text-3xl font-extrabold leading-[1.04] tracking-tightest sm:text-4xl"><?= e($ctaTitle) ?></h2>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-muted"><?= e($ctaText) ?></p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <a href="<?= e($ctaPrimaryHref) ?>" class="btn btn-primary px-6 py-4"><?= e($ctaPrimary) ?> <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
                    <a href="mrphone-shop.php" class="btn btn-ghost px-6 py-4">Find a store <?= icon('pin', 'h-4 w-4') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
