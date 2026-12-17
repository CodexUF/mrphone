<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'home';
$pageTitle = 'Same-day phone & laptop repairs — nine UK stores';
$pageDescription = 'MrPhone repairs phones, laptops, MacBooks and tablets across nine UK stores — same-day screens, batteries and software fixes, with genuine parts and a 12-month warranty.';

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     Hero
     ====================================================================== -->
<section id="top" class="relative overflow-hidden pb-20 pt-8 sm:pt-14 lg:pb-28 lg:pt-20">
    <div class="pointer-events-none absolute inset-0 hero-grid" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 top-10 h-96 w-96 rounded-full bg-lime/10 blur-[110px]" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-16 px-5 sm:px-8 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-7">
            <p class="eyebrow reveal">Repair · Recycle · Buy &amp; Sell</p>

            <h1 class="reveal mt-6 text-[2.9rem] font-extrabold leading-[0.94] tracking-tightest sm:text-6xl lg:text-[4.6rem]" style="--delay:80ms">
                Broken tech,
                <br>
                <span class="serif-accent text-lime">beautifully</span>
                <br>
                fixed.
            </h1>

            <p class="reveal mt-7 max-w-xl text-base leading-relaxed text-muted sm:text-lg" style="--delay:160ms">
                Same-day phone, laptop and MacBook repairs in <?= e($site['city']) ?> — handled by people who actually care.
                Genuine or premium parts, an honest quote before we start, and a <?= e($site['warranty']) ?> warranty on every fix.
            </p>

            <div class="reveal mt-9 flex flex-wrap items-center gap-3" style="--delay:240ms">
                <a href="#contact" class="btn btn-primary px-6 py-4 text-[0.95rem]">
                    Book a repair
                    <?= icon('arrow-up-right', 'h-4 w-4') ?>
                </a>
                <a href="#services" class="btn btn-ghost px-6 py-4 text-[0.95rem]">
                    Explore services
                    <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </div>

            <div class="reveal mt-11 flex flex-wrap items-center gap-x-8 gap-y-5 border-t border-line/70 pt-7" style="--delay:320ms">
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2.5" aria-hidden="true">
                        <?php foreach (['JA' => 'bg-lime/20 text-lime', 'SJ' => 'bg-blue-100 text-blue-700', 'DM' => 'bg-amber-100 text-amber-800'] as $initials => $tone): ?>
                            <span class="grid h-9 w-9 place-items-center rounded-full border border-paper text-[10px] font-bold <?= $tone ?>"><?= e($initials) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div>
                        <div class="flex items-center gap-1 text-lime" aria-label="<?= e($site['review_score']) ?> out of 5 stars">
                            <?php for ($i = 0; $i < 5; $i++): ?><?= icon('star', 'h-3.5 w-3.5') ?><?php endfor; ?>
                            <span class="ml-1.5 text-xs font-semibold text-cream"><?= e($site['review_score']) ?></span>
                        </div>
                        <p class="mt-1 text-xs text-muted"><?= e($site['review_count']) ?>+ happy customers</p>
                    </div>
                </div>

                <div class="h-9 w-px bg-line" aria-hidden="true"></div>

                <div class="flex items-center gap-3">
                    <?= icon('shield', 'h-8 w-8 text-lime', 1.4) ?>
                    <div>
                        <p class="text-xs font-semibold text-cream"><?= e($site['warranty']) ?> warranty</p>
                        <p class="mt-1 text-xs text-muted">Parts &amp; workmanship</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <?= icon('clock', 'h-8 w-8 text-lime', 1.4) ?>
                    <div>
                        <p class="text-xs font-semibold text-cream">Mostly same-day</p>
                        <p class="mt-1 text-xs text-muted">Free diagnostics</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device composition -->
        <div class="reveal relative lg:col-span-5" style="--delay:200ms">
            <div class="relative mx-auto flex max-w-md items-center justify-center py-6 lg:max-w-none lg:py-10">
                <div class="pointer-events-none absolute h-[26rem] w-[26rem] rounded-full border border-dashed border-lime/25 dashed-ring" aria-hidden="true"></div>
                <div class="pointer-events-none absolute h-72 w-72 rounded-full bg-lime/15 blur-[70px]" aria-hidden="true"></div>

                <div class="phone">
                    <div class="phone-screen">
                        <div class="phone-notch" aria-hidden="true"></div>

                        <div class="flex items-center justify-between text-[10px] font-semibold text-white/70">
                            <span>9:41</span>
                            <span class="flex items-center gap-1">
                                <span class="h-1 w-3 rounded-sm bg-white/50"></span>
                                <span class="h-2 w-3 rounded-sm border border-white/40"></span>
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="text-[10px] uppercase tracking-[0.2em] text-white/45">MrPhone · Bench 02</p>
                            <p class="mt-1 text-base font-bold text-white">Repair status</p>
                        </div>

                        <div class="mt-2 flex items-center gap-3 rounded-2xl border border-lime/25 bg-lime/10 p-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-lime text-ink">
                                <?= icon('check', 'h-4 w-4', 2.4) ?>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-white">Diagnostics complete</p>
                                <p class="text-[10px] text-white/55">No hidden faults found</p>
                            </div>
                        </div>

                        <div class="mt-1 space-y-1.5">
                            <?php
                            $rows = [
                                ['Screen assembly', 'Replaced', true],
                                ['Battery health', '100%', true],
                                ['Software & data', 'Checked', true],
                            ];
                            foreach ($rows as $row): ?>
                                <div class="screen-row">
                                                                            <span class="grid h-6 w-6 shrink-0 place-items-center rounded-md bg-white/10 text-lime">
                                        <?= icon('check', 'h-3 w-3', 2.6) ?>
                                    </span>
                                    <span class="flex-1 text-[11px] text-white/75"><?= e($row[0]) ?></span>
                                    <span class="text-[11px] font-semibold text-lime"><?= e($row[1]) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-auto rounded-xl bg-lime py-2.5 text-center text-[11px] font-extrabold text-ink">
                            Ready for collection
                        </div>
                        <p class="pb-1 text-center text-[9px] text-white/40">Finished in 34 minutes</p>
                    </div>
                </div>
            </div>

            <div class="float-chip absolute -left-2 top-8 rounded-2xl border border-line bg-surface/90 px-3.5 py-2.5 shadow-2xl backdrop-blur sm:left-2">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-lime/15 text-lime"><?= icon('shield', 'h-3.5 w-3.5', 1.8) ?></span>
                    <div>
                        <p class="text-[10px] font-bold leading-none text-cream">12-month warranty</p>
                        <p class="mt-1 text-[9px] leading-none text-muted">On every repair</p>
                    </div>
                </div>
            </div>

            <div class="float-chip float-chip--slow absolute -right-1 bottom-10 rounded-2xl border border-line bg-surface/90 px-3.5 py-3 shadow-2xl backdrop-blur sm:right-0">
                <div class="flex items-center gap-1 text-lime">
                    <?php for ($i = 0; $i < 5; $i++): ?><?= icon('star', 'h-3 w-3') ?><?php endfor; ?>
                </div>
                <p class="mt-1.5 text-[10px] font-bold leading-none text-cream"><?= e($site['review_score']) ?> / 5 average</p>
                <p class="mt-1 text-[9px] leading-none text-muted"><?= e($site['review_count']) ?>+ verified reviews</p>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================
     Brands marquee
     ====================================================================== -->
<section class="border-y border-line/70 bg-surface/40 py-7" aria-label="Brands we repair">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 sm:px-8 md:flex-row md:items-center md:gap-10">
        <p class="shrink-0 text-[10px] font-bold uppercase tracking-[0.22em] text-muted md:max-w-[9rem]">
            Warranty-safe repairs for
        </p>
        <div class="marquee flex-1">
            <?php for ($pass = 0; $pass < 2; $pass++): ?>
                <div class="marquee__track" <?= $pass === 1 ? 'aria-hidden="true"' : '' ?>>
                    <?php foreach ($brands as $brand): ?>
                        <span class="whitespace-nowrap text-lg font-semibold tracking-tight text-ink/30 transition hover:text-ink/70"><?= e($brand) ?></span>
                        <span class="h-1 w-1 shrink-0 rounded-full bg-lime/40"></span>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ======================================================================
     Services
     ====================================================================== -->
<section id="services" class="relative py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">What we do</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    One shop. Every<br class="hidden sm:block">
                    <span class="serif-accent text-lime">tech</span> problem.
                </h2>
            </div>
            <p class="reveal max-w-sm text-sm leading-relaxed text-muted md:text-right" style="--delay:140ms">
                Repairs, genuine devices and accessories under one roof — so you never have to drive across town twice.
                <a href="#contact" class="link-underline mt-3 inline-block font-semibold text-cream">Tell us what's wrong</a>
            </p>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <?php foreach ($services as $i => $service): ?>
                <article class="card <?= e($service['span']) ?> <?= $service['accent'] ? 'card--accent' : '' ?> reveal p-7 sm:p-8" style="--delay: <?= 80 * $i ?>ms">
                    <div class="card-glow" aria-hidden="true"></div>
                    <div class="relative flex h-full flex-col">
                        <div class="flex items-start justify-between">
                            <?php
                            $iconMap = ['mobile' => 'phone', 'laptop' => 'laptop', 'software' => 'cpu', 'shop' => 'bag'];
                            ?>
                            <span class="icon-tile"><?= icon($iconMap[$service['slug']] ?? 'sparkle', 'h-5 w-5', 1.7) ?></span>
                            <span class="text-[11px] font-semibold text-muted/70">0<?= $i + 1 ?></span>
                        </div>

                        <h3 class="mt-6 text-xl font-bold tracking-tight"><?= e($service['title']) ?></h3>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-muted"><?= e($service['copy']) ?></p>

                        <div class="mt-6 flex flex-wrap gap-1.5">
                            <?php foreach ($service['tags'] as $tag): ?>
                                <span class="chip"><?= e($tag) ?></span>
                            <?php endforeach; ?>
                        </div>

                        <a href="#contact" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-cream transition hover:text-lime lg:mt-auto lg:pt-7">
                            Get a quote
                            <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================================================================
     Process
     ====================================================================== -->
<section id="process" class="border-y border-line/70 bg-surface/30 py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-14 px-5 sm:px-8 lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-32">
                <p class="eyebrow reveal">How it works</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.03] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Four steps.<br>
                    <span class="serif-accent text-lime">Zero</span> guesswork.
                </h2>
                <p class="reveal mt-6 max-w-md text-sm leading-relaxed text-muted" style="--delay:140ms">
                    No jargon, no upsells and no "we'll call you" that never happens. You'll always know what's wrong,
                    what it costs and when it will be ready.
                </p>

                <div class="reveal mt-8 flex items-center gap-3 rounded-2xl border border-line bg-surface/60 p-4" style="--delay:200ms">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-lime/15 text-lime">
                        <?= icon('call', 'h-4 w-4', 1.8) ?>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] uppercase tracking-[0.18em] text-muted">Prefer to talk?</p>
                        <a href="<?= e(tel_href($site['phone'])) ?>" class="text-sm font-bold text-cream transition hover:text-lime"><?= e($site['phone']) ?></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <ol class="relative space-y-3">
                <?php foreach ($process as $i => $step): ?>
                    <li class="reveal group relative flex gap-5 rounded-2xl border border-line/80 bg-ink/[0.03] p-5 transition hover:border-lime/30 hover:bg-ink/[0.05] sm:gap-7 sm:p-7" style="--delay: <?= 70 * $i ?>ms">
                        <span class="font-display text-3xl italic leading-none text-lime/50 transition group-hover:text-lime sm:text-4xl"><?= e($step['step']) ?></span>
                        <div>
                            <h3 class="text-base font-bold tracking-tight sm:text-lg"><?= e($step['title']) ?></h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted"><?= e($step['copy']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- ======================================================================
     About + stats
     ====================================================================== -->
<section id="about" class="relative py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-14 px-5 sm:px-8 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-6">
            <p class="eyebrow reveal">About MrPhone</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.03] tracking-tightest sm:text-5xl" style="--delay:80ms">
                More than a<br>
                repair <span class="serif-accent text-lime">shop.</span>
            </h2>
            <p class="reveal mt-6 max-w-lg text-sm leading-relaxed text-muted sm:text-base" style="--delay:140ms">
                We bring you the latest mobiles, laptops and accessories from trusted global brands — and we keep them
                running. Since <?= e((string) $site['founded']) ?>, the goal has stayed the same: make technology accessible,
                reliable and affordable for everyone in <?= e($site['city']) ?>.
            </p>

            <div class="mt-9 grid gap-3 sm:grid-cols-2">
                <?php foreach ($promises as $i => $promise): ?>
                    <div class="reveal rounded-2xl border border-line/80 bg-ink/[0.03] p-5 transition hover:border-lime/25" style="--delay: <?= 60 * $i ?>ms">
                        <div class="flex items-center gap-2 text-lime">
                            <?= icon('check', 'h-4 w-4', 2.4) ?>
                            <h3 class="text-sm font-bold text-cream"><?= e($promise['title']) ?></h3>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-muted"><?= e($promise['copy']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="card card--accent relative h-full p-7 sm:p-10">
                <div class="card-glow opacity-100" aria-hidden="true"></div>
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <p class="eyebrow">The numbers</p>
                        <span class="chip border-lime/25 text-lime"><?= icon('sparkle', 'h-3.5 w-3.5') ?> Since <?= e((string) $site['founded']) ?></span>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-x-6 gap-y-9">
                        <?php foreach ($stats as $stat): ?>
                            <div>
                                <p class="text-4xl font-extrabold tracking-tightest sm:text-5xl">
                                    <span class="stat-number" data-counter="<?= e((string) $stat['value']) ?>">0</span><span class="text-lime"><?= e($stat['suffix']) ?></span>
                                </p>
                                <p class="mt-2 text-xs uppercase tracking-[0.14em] text-muted"><?= e($stat['label']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-10 rounded-2xl border border-line/80 bg-surface/60 p-5">
                        <div class="flex gap-1 text-lime">
                            <?php for ($i = 0; $i < 5; $i++): ?><?= icon('star', 'h-4 w-4') ?><?php endfor; ?>
                        </div>
                        <blockquote class="mt-3 font-display text-xl leading-snug text-cream sm:text-2xl">
                            "It's hard to find a tech shop you can actually trust — this is the one."
                        </blockquote>
                        <p class="mt-3 text-xs text-muted">David Miller · Reading, UK</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================
     Shop
     ====================================================================== -->
<section id="shop" class="relative overflow-hidden border-y border-line/70 bg-surface/40 py-20 sm:py-28">
    <div class="pointer-events-none absolute left-1/2 top-0 h-64 w-[45rem] -translate-x-1/2 rounded-full bg-lime/5 blur-[90px]" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">The shop</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Devices, audio<br>
                    &amp; a <span class="serif-accent text-lime">proper</span> vape range.
                </h2>
            </div>
            <p class="reveal max-w-sm text-sm leading-relaxed text-muted md:text-right" style="--delay:140ms">
                Genuine stock, honest advice and full warranties. Pop in to see the range in person — or call and we'll
                check availability for you.
            </p>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($shopCategories as $i => $category): ?>
                <article class="reveal group relative flex min-h-[19rem] flex-col justify-end overflow-hidden rounded-2xl border border-line/80 bg-surface/60 p-6 transition duration-500 hover:border-lime/30" style="--delay: <?= 60 * $i ?>ms">
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_10%,rgba(250,204,21,0.18),transparent_60%)] opacity-60 transition duration-500 group-hover:opacity-100" aria-hidden="true"></div>
                    <span class="absolute right-5 top-5 text-[10px] font-semibold uppercase tracking-[0.18em] text-muted/60">0<?= $i + 1 ?></span>

                    <div class="relative mb-auto mt-4 flex justify-center py-6">
                        <span class="grid h-24 w-24 place-items-center rounded-3xl border border-line bg-ink/[0.03] text-lime shadow-inner transition duration-500 group-hover:-translate-y-1 group-hover:bg-lime group-hover:text-ink">
                            <?= icon($category['icon'], 'h-9 w-9', 1.3) ?>
                        </span>
                    </div>

                    <div class="relative">
                        <h3 class="text-base font-bold tracking-tight"><?= e($category['title']) ?></h3>
                        <p class="mt-2 text-xs leading-relaxed text-muted"><?= e($category['copy']) ?></p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-cream transition group-hover:text-lime">
                            Ask in store <?= icon('arrow-up-right', 'h-3.5 w-3.5') ?>
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="reveal mt-4 flex flex-col gap-4 rounded-2xl border border-line/80 bg-surface/60 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <p class="flex items-start gap-3 text-xs leading-relaxed text-muted sm:items-center">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-lime/25 text-[10px] font-bold text-lime">18+</span>
                Vape products are sold in store to customers aged 18 or over. We operate a strict challenge-25 policy.
            </p>
            <a href="<?= e(tel_href($site['phone'])) ?>" class="btn btn-ghost shrink-0 justify-center">Check availability</a>
        </div>
    </div>
</section>

<!-- ======================================================================
     Reviews
     ====================================================================== -->
<section id="reviews" class="py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">Reviews</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Kind words from<br>
                    <span class="serif-accent text-lime">real</span> customers.
                </h2>
            </div>
            <div class="reveal flex items-center gap-2" style="--delay:140ms">
                <button type="button" class="slider-btn grid h-11 w-11 place-items-center rounded-full border border-line text-cream transition hover:border-lime/60 hover:text-lime" data-slider-prev aria-label="Previous review">
                    <?= icon('chevron-left', 'h-4 w-4') ?>
                </button>
                <button type="button" class="slider-btn grid h-11 w-11 place-items-center rounded-full border border-line text-cream transition hover:border-lime/60 hover:text-lime" data-slider-next aria-label="Next review">
                    <?= icon('chevron-right', 'h-4 w-4') ?>
                </button>
            </div>
        </div>

        <div class="reveal mt-12" data-slider style="--delay:120ms">
            <div class="slider card border-line/80">
                <div class="slider__track" data-slider-track>
                    <?php foreach ($testimonials as $i => $review): ?>
                        <article class="slide p-7 sm:p-12 lg:p-14">
                            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                                <div class="lg:col-span-8">
                                    <div class="flex items-center gap-1 text-lime" aria-label="<?= e((string) $review['rating']) ?> out of 5 stars">
                                        <?php for ($s = 0; $s < $review['rating']; $s++): ?><?= icon('star', 'h-4 w-4') ?><?php endfor; ?>
                                    </div>
                                    <blockquote class="mt-6 font-display text-2xl leading-[1.35] text-cream sm:text-3xl lg:text-[2.1rem]">
                                        "<?= e($review['quote']) ?>"
                                    </blockquote>
                                    <p class="mt-7 text-[11px] font-bold uppercase tracking-[0.2em] text-lime"><?= e($review['title']) ?></p>
                                </div>

                                <div class="flex items-end justify-between gap-6 border-t border-line pt-6 lg:col-span-4 lg:flex-col lg:items-start lg:justify-end lg:border-l lg:border-t-0 lg:pl-10 lg:pt-0">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-12 w-12 place-items-center rounded-full border border-lime/25 bg-lime/10 text-sm font-bold text-lime">
                                            <?php
                                            $parts = preg_split('/\s+/', $review['name']) ?: [];
                                            echo e(substr((string) ($parts[0] ?? ''), 0, 1) . substr((string) ($parts[1] ?? ''), 0, 1));
                                            ?>
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold"><?= e($review['name']) ?></p>
                                            <p class="mt-0.5 text-xs text-muted"><?= e($review['place']) ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right lg:text-left">
                                        <p class="text-3xl font-extrabold tracking-tightest"><?= e($site['review_score']) ?><span class="text-lime">/5</span></p>
                                        <p class="mt-1 text-[11px] text-muted"><?= e($site['review_count']) ?>+ reviews</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <div class="flex items-center gap-2" data-slider-dots aria-label="Choose review"></div>
                <p class="text-[11px] uppercase tracking-[0.18em] text-muted"><span data-slider-current>01</span> / <?= str_pad((string) count($testimonials), 2, '0', STR_PAD_LEFT) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================
     FAQ
     ====================================================================== -->
<section class="border-t border-line/70 bg-surface/30 py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <p class="eyebrow reveal">Good to know</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.03] tracking-tightest sm:text-5xl" style="--delay:80ms">
                Questions,<br>
                <span class="serif-accent text-lime">answered.</span>
            </h2>
            <p class="reveal mt-6 max-w-sm text-sm leading-relaxed text-muted" style="--delay:140ms">
                Anything else on your mind? Give the shop a ring — a real person will pick up during opening hours.
            </p>

            <a href="<?= e(tel_href($site['phone'])) ?>" class="reveal mt-7 inline-flex items-center gap-3 rounded-2xl border border-line bg-surface/60 p-4 pr-5 transition hover:border-lime/40" style="--delay:200ms">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-lime text-ink"><?= icon('call', 'h-4 w-4', 2) ?></span>
                <span>
                    <span class="block text-[10px] uppercase tracking-[0.18em] text-muted">Call the shop</span>
                    <span class="block text-sm font-bold"><?= e($site['phone']) ?></span>
                </span>
            </a>
        </div>

        <div class="lg:col-span-7">
            <div class="divide-y divide-line/80 border-y border-line/80">
                <?php foreach ($faqs as $i => $faq): ?>
                    <details class="faq-item reveal group py-5" <?= $i === 0 ? 'open' : '' ?> style="--delay: <?= 50 * $i ?>ms">
                        <summary class="flex items-start justify-between gap-6">
                            <h3 class="faq-question text-base font-semibold leading-snug transition group-hover:text-lime sm:text-lg"><?= e($faq['q']) ?></h3>
                            <span class="faq-plus mt-0.5 shrink-0 text-muted"><?= icon('plus', 'h-5 w-5', 1.8) ?></span>
                        </summary>
                        <p class="faq-answer mt-3 max-w-2xl pr-8 text-sm leading-relaxed text-muted"><?= e($faq['a']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================
     Contact / booking
     ====================================================================== -->
<!-- <section id="contact" class="relative overflow-hidden py-20 sm:py-28">
    <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-lime/10 blur-[100px]" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-4 lg:grid-cols-12">
            
            <div class="reveal relative overflow-hidden rounded-3xl border border-line bg-surface/70 p-7 sm:p-9 lg:col-span-5">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-40 bg-[radial-gradient(ellipse_at_top,rgba(250,204,21,0.18),transparent_65%)]" aria-hidden="true"></div>

                <div class="relative">
                    <p class="eyebrow">Visit us</p>
                    <h2 class="mt-5 text-3xl font-extrabold leading-[1.05] tracking-tightest sm:text-4xl">
                        Bring it in.<br>
                        <span class="serif-accent text-lime">We'll take it</span> from here.
                    </h2>

                    <ul class="mt-8 space-y-4 text-sm">
                        <li class="flex gap-3.5">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('pin', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Flagship shop</p>
                                <a href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener" class="mt-1 block font-semibold transition hover:text-lime"><?= e($site['address']) ?></a>
                                <a href="mrphone-shop.php" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-lime">All <?= count($stores) ?> stores <?= icon('arrow-right', 'h-3.5 w-3.5') ?></a>
                            </div>
                        </li>
                        <li class="flex gap-3.5">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('call', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Call or text</p>
                                <a href="<?= e(tel_href($site['phone'])) ?>" class="mt-1 block font-semibold transition hover:text-lime"><?= e($site['phone']) ?></a>
                            </div>
                        </li>
                        <li class="flex gap-3.5">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('mail', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.18em] text-muted">Email</p>
                                <a href="mailto:<?= e($site['email']) ?>" class="mt-1 block font-semibold transition hover:text-lime"><?= e($site['email']) ?></a>
                            </div>
                        </li>
                    </ul>

                    <div class="mt-8 rounded-2xl border border-line/80 bg-surface/60 p-4">
                        <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.18em] text-cream">
                            <?= icon('clock', 'h-3.5 w-3.5 text-lime') ?> Opening hours
                        </p>
                        <dl class="mt-3 space-y-2 text-xs">
                            <?php foreach ($hours as $slot): ?>
                                <div class="flex items-center justify-between gap-4">
                                    <dt class="text-muted"><?= e($slot['day']) ?></dt>
                                    <dd class="font-semibold text-cream"><?= e($slot['time']) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>

                    <div class="mt-4 h-48 overflow-hidden rounded-2xl border border-line/80">
                        <iframe class="map-frame" src="<?= e($site['map_embed']) ?>" title="Map showing MrPhone in <?= e($site['city']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            
            <div class="reveal lg:col-span-7" style="--delay:100ms">
                <div class="card h-full p-7 sm:p-10">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="eyebrow">Book a repair</p>
                            <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Tell us about your device</h2>
                            <p class="mt-2 max-w-md text-sm leading-relaxed text-muted">
                                Send the details and we'll confirm a time and a price. Most repairs can be booked in for the same day.
                            </p>
                        </div>
                        <span class="chip border-lime/25 text-lime"><?= icon('sparkle', 'h-3.5 w-3.5') ?> Free diagnostics</span>
                    </div>

                    <?php if (!empty($_SESSION['form_flash'])): $flash = $_SESSION['form_flash']; unset($_SESSION['form_flash']); ?>
                        <div class="form-status is-visible mt-6 <?= !empty($flash['ok']) ? 'is-success' : 'is-error' ?>">
                            <?= e((string) ($flash['message'] ?? '')) ?>
                        </div>
                    <?php endif; ?>

                    <form id="booking-form" class="mt-7 grid gap-4 sm:grid-cols-2" action="contact-handler.php" method="post" data-ajax-form novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="form_type" value="repair">

                        <div class="absolute -left-[9999px]" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label class="field-label" for="name">Your name <span class="text-lime">*</span></label>
                            <input class="field" type="text" id="name" name="name" autocomplete="name" placeholder="Alex Morgan" required>
                        </div>
                        <div>
                            <label class="field-label" for="phone">Phone <span class="text-lime">*</span></label>
                            <input class="field" type="tel" id="phone" name="phone" autocomplete="tel" placeholder="07700 900123" required>
                        </div>
                        <div>
                            <label class="field-label" for="email">Email</label>
                            <input class="field" type="email" id="email" name="email" autocomplete="email" placeholder="alex@example.com">
                        </div>
                        <div>
                            <label class="field-label" for="store">Preferred store</label>
                            <select class="field" id="store" name="store">
                                <option value="">Nearest store</option>
                                <?php foreach ($stores as $storeOption): ?>
                                    <option value="<?= e($storeOption['name']) ?>"><?= e($storeOption['label']) ?> — <?= e($storeOption['area']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="field-label" for="service">What do you need?</label>
                            <select class="field" id="service" name="service">
                                <?php foreach ($services as $service): ?>
                                    <option value="<?= e($service['title']) ?>"><?= e($service['title']) ?></option>
                                <?php endforeach; ?>
                                <option value="Something else">Something else</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label" for="device">Device &amp; problem <span class="text-lime">*</span></label>
                            <textarea class="field min-h-[7.5rem] resize-y" id="device" name="device" rows="4" placeholder="e.g. iPhone 13 Pro — cracked screen, still turns on" required></textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-muted">
                                <input class="mt-0.5 h-4 w-4 shrink-0 rounded border-line bg-transparent accent-lime" type="checkbox" name="consent" value="1" required>
                                <span>I'm happy for MrPhone to contact me about this enquiry. We never share your details.</span>
                            </label>
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="btn btn-primary w-full justify-center py-4 text-[0.95rem]">
                                <span data-submit-label>Send my request</span>
                                <?= icon('arrow-up-right', 'h-4 w-4') ?>
                            </button>
                            <p class="mt-3 text-center text-[11px] text-muted">Or call us on <a href="<?= e(tel_href($site['phone'])) ?>" class="font-semibold text-cream hover:text-lime"><?= e($site['phone']) ?></a></p>
                        </div>

                        <div class="form-status sm:col-span-2" data-form-status role="status" aria-live="polite"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section> -->

<?php require __DIR__ . '/includes/footer.php'; ?>
