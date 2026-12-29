<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'stores';
$pageTitle = 'Store locator';
$pageDescription = 'Find your nearest MrPhone shop: eight stores across Reading, London, Watford, Rickmansworth, Abingdon, East Grinstead and Isleworth for repairs, devices, vapes and accessories.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Store locator';
$heroTitle = 'Eight stores.';
$heroAccent = 'One standard.';
$heroText = 'Repairs, devices, accessories, vapes and perfumes — find your nearest MrPhone and walk in for a free diagnosis.';
$heroCta = 'Book a repair';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Store grid -->
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-line/70 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow reveal">All locations</p>
                <h2 class="reveal mt-4 text-3xl font-extrabold tracking-tightest sm:text-4xl" style="--delay:80ms">Find a shop near you</h2>
            </div>
            <p class="reveal text-xs text-muted" style="--delay:120ms"><?= count($stores) ?> stores · London, Berkshire, Oxfordshire, Hertfordshire &amp; West Sussex</p>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($stores as $i => $store): ?>
                <article class="card reveal flex flex-col p-6 sm:p-7" style="--delay: <?= 45 * $i ?>ms">
                    <div class="card-glow" aria-hidden="true"></div>
                    <div class="relative flex h-full flex-col">
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted/60">0<?= $i + 1 ?> / <?= str_pad((string) count($stores), 2, '0', STR_PAD_LEFT) ?></span>
                            <span class="chip"><?= e($store['area']) ?></span>
                        </div>

                        <h3 class="mt-4 text-xl font-bold tracking-tight"><?= e($store['name']) ?></h3>
                        <p class="mt-3 flex items-start gap-2 text-sm leading-relaxed text-muted">
                            <?= icon('pin', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                            <span><?= e($store['address']) ?></span>
                        </p>
                        <p class="mt-2 flex items-center gap-2 text-sm text-muted">
                            <?= icon('call', 'h-4 w-4 shrink-0 text-lime') ?>
                            <a href="<?= e(tel_href($store['phone'])) ?>" class="transition hover:text-cream"><?= e($store['phone']) ?></a>
                        </p>

                        <dl class="mt-4 space-y-1.5 border-t border-line/70 pt-4 text-xs">
                            <?php foreach ($store['hours'] as $slot): ?>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-muted"><?= e($slot[0]) ?></dt>
                                    <dd class="font-semibold text-cream"><?= e($slot[1]) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>

                        <div class="mt-5 flex flex-wrap items-center gap-3 pt-1">
                            <a href="<?= e(store_url($store['slug'])) ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-cream transition hover:text-lime">
                                Store details <?= icon('arrow-right', 'h-3.5 w-3.5') ?>
                            </a>
                            <a href="<?= e(map_link($store['address'])) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted transition hover:text-lime">
                                <?= icon('pin', 'h-3.5 w-3.5') ?> Directions
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- What every store offers -->
<section class="border-y border-line/70 bg-surface/30 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-5">
                <p class="eyebrow reveal">In every shop</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Repairs and<br>
                    <span class="serif-accent text-lime">retail</span>, together.
                </h2>
            </div>
            <div class="lg:col-span-7">
                <div class="grid gap-3 sm:grid-cols-2">
                    <?php
                    $offers = [
                        ['phone', 'Phone & tablet repair', 'Screens, batteries, ports and software fixes, mostly same-day.'],
                        ['laptop', 'Laptop & MacBook care', 'Diagnostics, keyboards, screens, SSD and RAM upgrades.'],
                        ['vape', 'Premium vape range', 'Devices, pods, coils and e-liquids for adult customers.'],
                        ['tag', 'Accessories & perfumes', 'Cases, chargers, audio, Arabic perfumes and air fresheners.'],
                    ];
                    foreach ($offers as $i => $offer): ?>
                        <div class="reveal rounded-2xl border border-line/80 bg-surface/60 p-5" style="--delay: <?= 50 * $i ?>ms">
                            <div class="flex items-center gap-2 text-lime"><?= icon($offer[0], 'h-4 w-4', 1.7) ?><h3 class="text-sm font-bold text-cream"><?= e($offer[1]) ?></h3></div>
                            <p class="mt-2 text-xs leading-relaxed text-muted"><?= e($offer[2]) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-4 rounded-2xl border border-line/80 bg-surface/60 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <p class="flex items-start gap-3 text-xs leading-relaxed text-muted sm:items-center">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-lime/25 text-[10px] font-bold text-lime">18+</span>
                Vape products are sold in store to customers aged 18 or over. We operate a strict challenge-25 policy.
            </p>
            <a href="contact.php" class="btn btn-ghost shrink-0 justify-center">Ask a question</a>
        </div>
    </div>
</section>

<?php
$ctaTitle = 'Not sure which store to visit?';
$ctaText = 'Send us your postcode and what needs fixing. We will point you to the nearest shop with the right parts in stock.';
$ctaPrimary = 'Contact us';
require __DIR__ . '/includes/cta-band.php';
require __DIR__ . '/includes/footer.php';
