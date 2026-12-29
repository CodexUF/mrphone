<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'repairs';
$pageTitle = 'Repairs & Servicing';
$pageDescription = 'Expert phone, laptop, MacBook and tablet repairs at MrPhone. Free diagnostics, premium parts, same-day service and a warranty on every repair across our eight UK stores.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Repairs & servicing';
$heroTitle = 'Repairs done right,';
$heroAccent = 'the first time.';
$heroText = 'From shattered screens to motherboard-level faults, our technicians fix phones, laptops, MacBooks and tablets with premium parts and a warranty on every job.';
$heroCta = 'Get a free quote';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Device types -->
<section class="border-b border-line/70 bg-surface/30 py-12">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <p class="eyebrow reveal shrink-0">We repair all brands</p>
            <div class="grid flex-1 grid-cols-3 gap-2 sm:grid-cols-6">
                <?php
                $deviceTypes = [
                    ['laptop', 'Laptop'],
                    ['phone', 'Mobile'],
                    ['plug', 'Mouse'],
                    ['audio', 'Headphones'],
                    ['tablet', 'Tablet'],
                    ['keyboard', 'Keyboard'],
                ];
                foreach ($deviceTypes as $i => $device): ?>
                    <div class="reveal flex flex-col items-center gap-2 rounded-xl border border-line/70 bg-surface/50 px-2 py-4 text-center transition hover:border-lime/30" style="--delay: <?= 40 * $i ?>ms">
                        <span class="text-lime"><?= icon($device[0], 'h-5 w-5', 1.6) ?></span>
                        <span class="text-[11px] font-semibold text-cream"><?= e($device[1]) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Phone repairs -->
<section class="py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-6">
            <p class="eyebrow reveal">Reliable tech experts</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                We repair mobile<br>
                phones <span class="serif-accent text-lime">fast</span> &amp; trusted.
            </h2>
            <p class="reveal mt-6 max-w-lg text-sm leading-relaxed text-muted sm:text-base" style="--delay:140ms">
                We understand how essential your devices are. Whether it's a shattered screen, a draining battery or a
                complex hardware issue, our technicians provide high-quality repairs with guaranteed results — using
                premium parts to restore your phone, tablet or laptop quickly and affordably.
            </p>

            <ul class="mt-8 space-y-3">
                <?php
                $phonePoints = [
                    ['Quick screen repairs', 'Cracked glass or unresponsive touch fixed in no time.'],
                    ['Battery & power fixes', 'Get your device\'s battery life back to 100%.'],
                    ['Water & liquid damage', 'Specialist recovery for soaked or damaged gadgets.'],
                    ['Charging & audio repairs', 'Port issues and speaker problems solved fast.'],
                ];
                foreach ($phonePoints as $i => $point): ?>
                    <li class="reveal flex gap-3 rounded-xl border border-line/60 bg-ink/[0.03] p-4" style="--delay: <?= 50 * $i ?>ms">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-lime/15 text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span>
                        <p class="text-sm leading-relaxed text-muted"><strong class="font-semibold text-cream"><?= e($point[0]) ?>:</strong> <?= e($point[1]) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>

            <a href="contact.php" class="btn btn-primary mt-8">Get a free quote <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
        </div>

        <div class="lg:col-span-6">
            <div class="card card--accent relative h-full overflow-hidden p-7 sm:p-9">
                <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-lime/15 blur-[60px]" aria-hidden="true"></div>
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <p class="eyebrow">Free diagnosis</p>
                        <span class="chip border-lime/25 text-lime"><?= icon('clock', 'h-3.5 w-3.5') ?> Mostly same-day</span>
                    </div>
                    <h3 class="mt-5 text-2xl font-bold tracking-tight">What happens when you walk in</h3>
                    <ol class="mt-6 space-y-4">
                        <?php foreach ($process as $step): ?>
                            <li class="flex gap-4 border-b border-line/60 pb-4 last:border-0 last:pb-0">
                                <span class="font-display text-2xl italic leading-none text-lime/60"><?= e($step['step']) ?></span>
                                <div>
                                    <p class="text-sm font-semibold text-cream"><?= e($step['title']) ?></p>
                                    <p class="mt-1 text-xs leading-relaxed text-muted"><?= e($step['copy']) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <div class="mt-7 grid grid-cols-2 gap-4 border-t border-line/70 pt-6">
                        <div>
                            <p class="text-3xl font-extrabold tracking-tightest"><?= e($site['warranty']) ?><span class="text-lime">.</span></p>
                            <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-muted">Repair warranty</p>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold tracking-tightest"><?= e($site['review_score']) ?><span class="text-lime">/5</span></p>
                            <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-muted">Customer rating</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Laptop + software -->
<section class="border-y border-line/70 bg-surface/30 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-4 lg:grid-cols-2">
            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7 transition hover:border-lime/25 sm:p-9">
                <span class="icon-tile"><?= icon('laptop', 'h-5 w-5', 1.7) ?></span>
                <h2 class="mt-6 text-2xl font-bold tracking-tight">Expert laptop repair services</h2>
                <p class="mt-4 text-sm leading-relaxed text-muted">
                    Broken screens, failing keyboards, overheating or slow performance — we diagnose and fix every issue
                    quickly so you can get back to work without hassle. We service Windows laptops, MacBooks and tablets,
                    from simple screen replacements to board-level repairs.
                </p>
                <ul class="mt-6 grid gap-2 sm:grid-cols-2">
                    <?php foreach (['Screen replacement', 'Keyboard & trackpad', 'SSD & RAM upgrades', 'Battery replacement', 'Overheating & fans', 'macOS & Windows recovery'] as $item): ?>
                        <li class="flex items-center gap-2 text-xs text-muted"><span class="text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>

            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7 transition hover:border-lime/25 sm:p-9" style="--delay:80ms">
                <span class="icon-tile"><?= icon('cpu', 'h-5 w-5', 1.7) ?></span>
                <h2 class="mt-6 text-2xl font-bold tracking-tight">Hardware &amp; software support</h2>
                <p class="mt-4 text-sm leading-relaxed text-muted">
                    Everything you need in one place. From faulty keyboards and overheating to system errors and data loss,
                    we offer complete hardware and software repair solutions using genuine parts and advanced diagnostics
                    for long-lasting performance.
                </p>
                <ul class="mt-6 grid gap-2 sm:grid-cols-2">
                    <?php foreach (['Software troubleshooting', 'Virus & malware removal', 'Data backup & recovery', 'Device unlocking', 'OS installation', 'Data transfer'] as $item): ?>
                        <li class="flex items-center gap-2 text-xs text-muted"><span class="text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- Common issues -->
<section class="py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="max-w-2xl">
            <p class="eyebrow reveal">Common problems</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                The faults we<br>
                <span class="serif-accent text-lime">fix</span> every day.
            </h2>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($commonIssues as $i => $issue): ?>
                <article class="card reveal p-6 sm:p-7" style="--delay: <?= 50 * $i ?>ms">
                    <div class="card-glow" aria-hidden="true"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="icon-tile"><?= icon($issue['icon'], 'h-5 w-5', 1.7) ?></span>
                            <span class="text-[11px] font-semibold text-muted/60">0<?= $i + 1 ?></span>
                        </div>
                        <h3 class="mt-5 text-lg font-bold tracking-tight"><?= e($issue['title']) ?></h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted"><?= e($issue['copy']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why us -->
<section class="border-t border-line/70 bg-surface/30 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">What makes us different</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Trust, quality and<br>
                    <span class="serif-accent text-lime">value</span>, every time.
                </h2>
            </div>
            <a href="about-us.php" class="reveal link-underline text-sm font-semibold text-cream" style="--delay:140ms">More about MrPhone</a>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php
            $whyUs = [
                ['tag', 'Affordable prices', 'The best deals and discounts without compromising on quality or authenticity.'],
                ['shield', 'Trusted brands', 'Genuine products and parts from leading global brands, with full peace of mind.'],
                ['truck', 'Fast turnaround', 'Most repairs finished the same day — and we will always confirm timing first.'],
                ['heart', 'Real aftercare', 'A warranty on every repair and a team that answers the phone afterwards.'],
            ];
            foreach ($whyUs as $i => $reason): ?>
                <div class="reveal rounded-2xl border border-line/80 bg-surface/60 p-6" style="--delay: <?= 50 * $i ?>ms">
                    <span class="icon-tile"><?= icon($reason[0], 'h-5 w-5', 1.7) ?></span>
                    <h3 class="mt-5 text-base font-bold"><?= e($reason[1]) ?></h3>
                    <p class="mt-2 text-xs leading-relaxed text-muted"><?= e($reason[2]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$ctaTitle = 'Tell us what\'s wrong.';
$ctaText = 'Send a few details or walk into your nearest store. Diagnosis is free, and you will always get a price before we start.';
$ctaPrimary = 'Get a free quote';
require __DIR__ . '/includes/cta-band.php';
require __DIR__ . '/includes/footer.php';
