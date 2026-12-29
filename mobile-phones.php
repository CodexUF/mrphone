<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'phones';
$pageTitle = 'Mobile phones';
$pageDescription = 'Shop new and certified refurbished mobile phones at MrPhone. iPhone, Samsung, Google Pixel, OnePlus and Xiaomi handsets with warranty, setup and trade-in across eight UK stores.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Mobile phones';
$heroTitle = 'The right phone,';
$heroAccent = 'honestly priced.';
$heroText = 'Brand new and certified refurbished handsets from the brands you actually want, with a warranty, free setup and a fair trade-in price for your old device.';
$heroCta = 'Check availability';
$heroCtaHref = 'contact.php';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Brands -->
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-line/70 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow reveal">Brands we stock</p>
                <h2 class="reveal mt-4 text-3xl font-extrabold tracking-tightest sm:text-4xl" style="--delay:80ms">Pick your next handset</h2>
            </div>
            <p class="reveal max-w-sm text-xs leading-relaxed text-muted sm:text-right" style="--delay:120ms">
                Stock changes daily and varies by store. Call your nearest shop and we will check what is on the shelf before you travel.
            </p>
        </div>

        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php
            $phoneBrands = [
                ['iPhone', 'Apple', 'The latest iPhone models plus refurbished options that still feel brand new.'],
                ['Galaxy', 'Samsung', 'Flagship Galaxy, A-series and foldables, new or certified refurbished.'],
                ['Pixel', 'Google', 'Clean Android, class-leading cameras and long-term update support.'],
                ['OnePlus', 'OnePlus', 'Fast charging, smooth displays and excellent value at every tier.'],
                ['Xiaomi', 'Xiaomi', 'Big batteries, sharp screens and phones for every budget.'],
                ['Accessories', 'All brands', 'Cases, screen protectors, chargers and power banks to go with it.'],
            ];
            foreach ($phoneBrands as $i => $brand): ?>
                <article class="card reveal p-6 sm:p-7" style="--delay: <?= 45 * $i ?>ms">
                    <div class="card-glow" aria-hidden="true"></div>
                    <div class="relative flex items-start justify-between">
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.18em] text-muted"><?= e($brand[1]) ?></p>
                            <h3 class="mt-2 text-2xl font-bold tracking-tight"><?= e($brand[0]) ?></h3>
                        </div>
                        <span class="grid h-10 w-10 place-items-center rounded-xl border border-line bg-ink/[0.03] text-lime"><?= icon('phone', 'h-4 w-4', 1.7) ?></span>
                    </div>
                    <p class="relative mt-4 text-sm leading-relaxed text-muted"><?= e($brand[2]) ?></p>
                    <a href="contact.php" class="relative mt-5 inline-flex items-center gap-1.5 text-xs font-semibold text-cream transition hover:text-lime">
                        Ask about stock <?= icon('arrow-up-right', 'h-3.5 w-3.5') ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Buying options -->
<section class="border-y border-line/70 bg-surface/30 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="max-w-2xl">
            <p class="eyebrow reveal">Ways to buy</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                New, refurbished<br>
                or <span class="serif-accent text-lime">trade in.</span>
            </h2>
        </div>

        <div class="mt-10 grid gap-3 lg:grid-cols-3">
            <?php
            $options = [
                ['tag', 'Brand new', 'Sealed, unlocked and covered by the manufacturer warranty. The latest models, straight from the box.'],
                ['recycle', 'Certified refurbished', 'Fully tested handsets at a lower price, wiped clean and backed by our own warranty.'],
                ['phone', 'Trade in or sell', 'Bring your old phone in for a fair valuation. Working or not, we will make an offer on the spot.'],
            ];
            foreach ($options as $i => $option): ?>
                <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7" style="--delay: <?= 70 * $i ?>ms">
                    <span class="icon-tile"><?= icon($option[0], 'h-5 w-5', 1.7) ?></span>
                    <h3 class="mt-5 text-xl font-bold"><?= e($option[1]) ?></h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted"><?= e($option[2]) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <?php
            $included = [
                ['shield', '12-month warranty', 'On refurbished handsets and all repair work.'],
                ['settings', 'Free setup', 'Accounts, apps and data moved across properly.'],
                ['check', 'Fully tested', 'Battery health, cameras, ports and network checked.'],
                ['heart', 'Aftercare', 'Help with settings and transfers after you leave.'],
            ];
            foreach ($included as $i => $item): ?>
                <div class="reveal flex items-start gap-3 rounded-2xl border border-line/70 bg-surface/50 p-4" style="--delay: <?= 40 * $i ?>ms">
                    <span class="mt-0.5 text-lime"><?= icon($item[0], 'h-4 w-4', 1.8) ?></span>
                    <div>
                        <p class="text-xs font-bold"><?= e($item[1]) ?></p>
                        <p class="mt-1 text-[11px] leading-relaxed text-muted"><?= e($item[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Availability -->
<section class="py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-6">
            <p class="eyebrow reveal">Before you travel</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                Check the shelf<br>
                <span class="serif-accent text-lime">first.</span>
            </h2>
            <p class="reveal mt-5 max-w-lg text-sm leading-relaxed text-muted" style="--delay:120ms">
                Every store carries a different mix of handsets. Give the shop a ring, tell us the model and colour you
                are after, and we will hold it for you if it is in stock.
            </p>
            <div class="reveal mt-7 flex flex-wrap gap-3" style="--delay:160ms">
                <a href="contact.php" class="btn btn-primary">Send an enquiry <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
                <a href="mrphone-shop.php" class="btn btn-ghost">All stores</a>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="overflow-hidden rounded-2xl border border-line/80 bg-surface/60">
                <div class="flex items-center justify-between border-b border-line/70 px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-muted">Call a shop directly</p>
                    <?= icon('call', 'h-4 w-4 text-lime') ?>
                </div>
                <ul class="divide-y divide-line/70">
                    <?php foreach (array_slice($stores, 0, 5) as $store): ?>
                        <li>
                            <a href="<?= e(tel_href($store['phone'])) ?>" class="flex items-center justify-between gap-4 px-5 py-3.5 transition hover:bg-ink/[0.04]">
                                <span>
                                    <span class="block text-sm font-semibold text-cream"><?= e($store['label']) ?></span>
                                    <span class="mt-0.5 block text-[11px] text-muted"><?= e($store['area']) ?></span>
                                </span>
                                <span class="text-xs font-semibold text-lime"><?= e($store['phone']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="mrphone-shop.php" class="flex items-center justify-between border-t border-line/70 px-5 py-3.5 text-xs font-semibold text-muted transition hover:text-lime">
                    See all <?= count($stores) ?> stores <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
$ctaTitle = 'Upgrade without the pushy sales pitch.';
$ctaText = 'Tell us your budget and what matters to you — battery, camera, size — and we will show you the options that actually fit.';
$ctaPrimary = 'Ask for a recommendation';
require __DIR__ . '/includes/cta-band.php';
require __DIR__ . '/includes/footer.php';
