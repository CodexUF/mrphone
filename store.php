<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'stores';
$slug = isset($_GET['store']) ? trim((string) $_GET['store']) : '';
$store = find_store($slug);

if ($store === null) {
    http_response_code(404);
    $pageTitle = 'Store not found';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="py-24 sm:py-32">
        <div class="mx-auto max-w-3xl px-5 text-center sm:px-8">
            <p class="eyebrow justify-center">404</p>
            <h1 class="mt-5 text-4xl font-extrabold tracking-tightest sm:text-5xl">That store page<br><span class="serif-accent text-lime">isn't here.</span></h1>
            <p class="mx-auto mt-5 max-w-md text-sm leading-relaxed text-muted">The link may be out of date. Browse all eight MrPhone locations to find your nearest shop.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="mrphone-shop.php" class="btn btn-primary">All stores <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
                <a href="contact.php" class="btn btn-ghost">Contact us</a>
            </div>
        </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $store['name'];
$pageDescription = sprintf(
    'Visit %s at %s. Phone repairs, laptop and MacBook servicing, accessories, vapes and perfumes. Call %s or get directions.',
    $store['name'],
    $store['address'],
    $store['phone']
);

require __DIR__ . '/includes/header.php';
?>

<section class="relative overflow-hidden border-b border-line/70 pb-16 pt-12 sm:pb-20 sm:pt-16">
    <div class="pointer-events-none absolute inset-0 hero-grid" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 top-0 h-80 w-80 rounded-full bg-lime/10 blur-[110px]" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-[11px] uppercase tracking-[0.16em] text-muted" aria-label="Breadcrumb">
            <a href="index.php" class="transition hover:text-lime">Home</a>
            <span class="text-muted/40">/</span>
            <a href="mrphone-shop.php" class="transition hover:text-lime">Stores</a>
            <span class="text-muted/40">/</span>
            <span class="text-cream"><?= e($store['label']) ?></span>
        </nav>

        <div class="mt-8 grid gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-6">
                <p class="eyebrow"><?= e($store['area']) ?> · Est. MrPhone</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-[0.98] tracking-tightest sm:text-5xl lg:text-6xl">
                    <?= e($store['name']) ?>
                </h1>

                <ul class="mt-8 space-y-4">
                    <li class="flex gap-3.5">
                        <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('pin', 'h-4 w-4') ?></span>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Address</p>
                            <a href="<?= e(map_link($store['address'])) ?>" target="_blank" rel="noopener" class="mt-1 block text-sm font-semibold text-cream transition hover:text-lime"><?= e($store['address']) ?></a>
                        </div>
                    </li>
                    <li class="flex gap-3.5">
                        <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('call', 'h-4 w-4') ?></span>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Phone</p>
                            <a href="<?= e(tel_href($store['phone'])) ?>" class="mt-1 block text-sm font-semibold text-cream transition hover:text-lime"><?= e($store['phone']) ?></a>
                        </div>
                    </li>
                    <?php if (!empty($store['email'])): ?>
                        <li class="flex gap-3.5">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('mail', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Email</p>
                                <a href="mailto:<?= e($store['email']) ?>" class="mt-1 block text-sm font-semibold text-cream transition hover:text-lime"><?= e($store['email']) ?></a>
                            </div>
                        </li>
                    <?php endif; ?>
                    <li class="flex gap-3.5">
                        <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('clock', 'h-4 w-4') ?></span>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Opening hours</p>
                            <dl class="mt-1 w-full max-w-xs space-y-1 text-sm">
                                <?php foreach ($store['hours'] as $slot): ?>
                                    <div class="flex justify-between gap-6">
                                        <dt class="text-muted"><?= e($slot[0]) ?></dt>
                                        <dd class="font-semibold text-cream"><?= e($slot[1]) ?></dd>
                                    </div>
                                <?php endforeach; ?>
                                <div class="flex justify-between gap-6">
                                    <dt class="text-muted">Easter Sunday</dt>
                                    <dd class="text-muted">Closed</dd>
                                </div>
                            </dl>
                        </div>
                    </li>
                </ul>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="<?= e(tel_href($store['phone'])) ?>" class="btn btn-primary"><?= icon('call', 'h-4 w-4') ?> Call the shop</a>
                    <a href="<?= e(whatsapp_href('Hi ' . $store['name'] . ', I would like some help with a device.')) ?>" target="_blank" rel="noopener" class="btn btn-ghost"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp</a>
                    <a href="<?= e(map_link($store['address'])) ?>" target="_blank" rel="noopener" class="btn btn-ghost"><?= icon('pin', 'h-4 w-4') ?> Directions</a>
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-6">
                <?php if (!empty($store['images'])): ?>
                    <div class="store-gallery relative aspect-[4/3] overflow-hidden rounded-3xl border border-line bg-surface/60" data-gallery>
                        <?php foreach ($store['images'] as $i => $image): ?>
                            <img class="store-gallery__img<?= $i === 0 ? ' is-active' : '' ?>" src="<?= e($image) ?>" alt="<?= e($store['name']) ?> shop<?= $i > 0 ? ' - photo ' . ($i + 1) : '' ?>" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" decoding="async">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="flex-1 overflow-hidden rounded-3xl border border-line bg-surface/60">
                    <iframe class="map-frame min-h-[22rem]" src="<?= e(map_embed($store['address'])) ?>" title="Map showing <?= e($store['name']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Repair services -->
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="max-w-2xl">
            <p class="eyebrow reveal">Device repair services</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                What we fix at<br>
                <span class="serif-accent text-lime"><?= e($store['label']) ?>.</span>
            </h2>
            <p class="reveal mt-5 text-sm leading-relaxed text-muted" style="--delay:120ms">
                Our experienced technicians diagnose and fix hardware and software issues to get your devices working like new.
            </p>
        </div>

        <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($storeServices as $i => $service): ?>
                <div class="reveal rounded-2xl border border-line/80 bg-ink/[0.03] p-5 transition hover:border-lime/25" style="--delay: <?= 35 * $i ?>ms">
                    <span class="text-lime"><?= icon($service['icon'], 'h-5 w-5', 1.7) ?></span>
                    <h3 class="mt-4 text-sm font-bold"><?= e($service['title']) ?></h3>
                    <p class="mt-2 text-xs leading-relaxed text-muted"><?= e($service['copy']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Common issues -->
<section class="border-y border-line/70 bg-surface/30 py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">Common issues we fix</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Bring it in,<br>
                    we'll <span class="serif-accent text-lime">sort it.</span>
                </h2>
            </div>
            <a href="contact.php" class="reveal btn btn-ghost" style="--delay:140ms">Book a repair</a>
        </div>

        <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($commonIssues as $i => $issue): ?>
                <div class="reveal rounded-2xl border border-line/80 bg-surface/60 p-5" style="--delay: <?= 40 * $i ?>ms">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-lg border border-line bg-ink/[0.03] text-lime"><?= icon($issue['icon'], 'h-4 w-4', 1.7) ?></span>
                        <h3 class="text-sm font-bold"><?= e($issue['title']) ?></h3>
                    </div>
                    <p class="mt-3 text-xs leading-relaxed text-muted"><?= e($issue['copy']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- In store -->
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-4 lg:grid-cols-3">
            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7">
                <span class="icon-tile"><?= icon('plug', 'h-5 w-5', 1.7) ?></span>
                <h2 class="mt-5 text-xl font-bold">Mobile accessories</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">High-quality accessories that protect your devices and improve everyday convenience.</p>
                <ul class="mt-5 space-y-2 text-sm text-muted">
                    <?php foreach (['Charging cables', 'Power banks', 'Earphones & headphones', 'Phone cases', 'Screen protectors'] as $accessory): ?>
                        <li class="flex items-center gap-2"><span class="text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span><?= e($accessory) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>

            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7" style="--delay:70ms">
                <span class="icon-tile"><?= icon('vape', 'h-5 w-5', 1.7) ?></span>
                <h2 class="mt-5 text-xl font-bold">Vape products</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">A range of vape devices and accessories for adult customers, with guidance on hand.</p>
                <ul class="mt-5 space-y-2 text-sm text-muted">
                    <?php foreach (['Vape kits', 'Vape devices', 'Pods & coils', 'E-liquids', 'Refillable pods'] as $vape): ?>
                        <li class="flex items-center gap-2"><span class="text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span><?= e($vape) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-4 text-[11px] leading-relaxed text-lime/80">18+ only. Strict challenge-25 policy in store.</p>
            </article>

            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7" style="--delay:140ms">
                <span class="icon-tile"><?= icon('sparkle', 'h-5 w-5', 1.7) ?></span>
                <h2 class="mt-5 text-xl font-bold">Perfumes &amp; home</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">Discover premium long-lasting fragrances inspired by luxury Dubai scents.</p>
                <ul class="mt-5 space-y-2 text-sm text-muted">
                    <?php foreach (['Arabic & Dubai perfumes', 'Air fresheners', 'Gift sets', 'Travel sizes'] as $perfume): ?>
                        <li class="flex items-center gap-2"><span class="text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span><?= e($perfume) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- Other stores -->
<section class="border-t border-line/70 bg-surface/30 py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex items-end justify-between gap-4">
            <h2 class="text-xl font-bold tracking-tight">Other MrPhone stores</h2>
            <a href="mrphone-shop.php" class="text-xs font-semibold text-muted transition hover:text-lime">View all <?= count($stores) ?></a>
        </div>
        <div class="mt-6 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($stores as $other): ?>
                <?php if ($other['slug'] === $store['slug']) continue; ?>
                <a href="<?= e(store_url($other['slug'])) ?>" class="flex items-center justify-between gap-3 rounded-xl border border-line/80 bg-surface/50 px-4 py-3 text-sm transition hover:border-lime/30 hover:bg-ink/[0.04]">
                    <span class="font-medium"><?= e($other['label']) ?></span>
                    <?= icon('arrow-up-right', 'h-3.5 w-3.5 text-muted') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$ctaTitle = 'Book in at ' . $store['label'] . '.';
$ctaText = 'Call the shop directly or send us the details and we will confirm a time. Free diagnosis, honest pricing, guaranteed work.';
$ctaPrimary = 'Send an enquiry';
require __DIR__ . '/includes/cta-band.php';
require __DIR__ . '/includes/footer.php';
