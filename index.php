<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'home';
$pageTitle = 'Expert device repair you can trust — MrPhone';
$pageDescription = 'MrPhone repairs phones, laptops and tablets across the UK — fast, reliable repairs for screens, batteries and power or boot issues, with genuine parts and a 12-month warranty.';

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     Hero
     ====================================================================== -->
<section id="top" class="relative bg-paper pb-16 pt-10 sm:pt-14 lg:pb-20 lg:pt-20">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-6">
            <h1 class="reveal text-[2rem] font-extrabold leading-[1.05] tracking-tightest text-cream sm:text-4xl lg:text-[3rem]">
                Expert Device Repair<br class="hidden sm:block">
                <span class="text-lime">You Can Trust.</span>
            </h1>

            <p class="reveal mt-6 max-w-xl text-base leading-relaxed text-muted sm:text-lg" style="--delay:80ms">
                Fast, reliable repairs for screens, batteries, and power or boot issues — handled by experienced
                technicians using genuine parts, with an honest price before any work starts.
            </p>

            <div class="reveal mt-8" style="--delay:160ms">
                <a href="contact.php" class="btn btn-primary px-6 py-4 text-[0.95rem]">
                    <?= icon('calendar', 'h-4 w-4') ?>
                    Book a repair
                </a>

                <div class="mt-6 max-w-xl rounded-2xl border border-line bg-surface p-4 sm:p-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">Find a store</p>
                    <ul class="mt-3 space-y-3">
                        <?php foreach (array_slice($stores, 0, 2) as $store): ?>
                            <li class="flex items-start gap-2.5 text-sm leading-snug">
                                <span class="mt-0.5 text-lime"><?= icon('pin', 'h-4 w-4', 2) ?></span>
                                <span>
                                    <a href="<?= e(store_url($store['slug'])) ?>" class="font-bold text-cream transition hover:text-lime"><?= e($store['name']) ?></a>
                                    <span class="block text-muted"><?= e($store['address']) ?></span>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="mrphone-shop.php" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-cream transition hover:text-lime">
                        More stores
                        <?= icon('arrow-right', 'h-3.5 w-3.5', 2.2) ?>
                    </a>
                </div>
            </div>

            <ul class="reveal mt-9 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-line pt-6 text-sm font-medium text-cream" style="--delay:240ms">
                <?php foreach (['Warranty on parts', 'No hidden charges', 'Free diagnostics'] as $point): ?>
                    <li class="flex items-center gap-2">
                        <span class="text-lime"><?= icon('check', 'h-4 w-4', 2.6) ?></span>
                        <?= e($point) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="reveal relative lg:col-span-6" style="--delay:160ms">
            <div class="relative overflow-hidden rounded-3xl border border-line bg-surface">
                <img
                    src="https://www.codebuff.com/api/v1/generate-image/25e12c1e-6017-4737-bde2-33c3f677393f.jpg"
                    alt="Technician repairing a device at a workbench"
                    class="h-[22rem] w-full object-cover sm:h-[28rem] lg:h-[31rem]"
                    loading="eager"
                >
            </div>

            <!-- Floating repair status card -->
            <div class="relative z-10 mx-3 -mt-16 rounded-2xl border border-line bg-paper p-5 shadow-xl sm:mx-6 sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">Live repair status</p>
                        <p class="mt-1 text-sm font-bold text-cream">iPhone 14 Pro · Screen replacement</p>
                    </div>
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-lime text-ink">
                        <?= icon('wrench', 'h-4 w-4', 2) ?>
                    </span>
                </div>

                <?php
                $stages = ['Diagnosing', 'Awaiting parts', 'Repairing', 'Testing', 'Ready'];
                $activeStage = 2;
                ?>
                <ol class="mt-5 grid grid-cols-5 gap-1.5" aria-label="Repair progress">
                    <?php foreach ($stages as $i => $stage): ?>
                        <li class="status-stage <?= $i === $activeStage ? 'is-active' : ($i < $activeStage ? 'is-done' : '') ?>">
                            <span class="status-stage__dot"><?= $i < $activeStage ? icon('check', 'h-2.5 w-2.5', 3) : '' ?></span>
                            <span class="status-stage__bar" aria-hidden="true"></span>
                            <span class="status-stage__label"><?= e($stage) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <p class="mt-4 text-xs text-muted">
                    Stage 3 of 5 — <span class="font-semibold text-cream">Repairing</span>. Most screen fixes finish the same day.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================================
     Stats strip
     ====================================================================== -->
<section class="bg-ink text-white" aria-label="MrPhone by the numbers">
    <div class="mx-auto grid max-w-7xl grid-cols-2 divide-white/10 px-5 sm:px-8 lg:grid-cols-4 lg:divide-x">
        <?php foreach ($stats as $stat): ?>
            <div class="border-b border-white/10 px-2 py-7 text-center sm:px-6 lg:border-b-0 lg:py-9">
                <p class="text-3xl font-extrabold tracking-tightest text-white sm:text-4xl lg:text-[2.75rem]">
                    <span class="stat-number" data-counter="<?= e((string) $stat['value']) ?>"><?= e((string) $stat['value']) ?></span><span class="text-lime"><?= e($stat['suffix']) ?></span>
                </p>
                <p class="mt-1.5 text-xs font-medium text-white/60 sm:text-sm"><?= e($stat['label']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ======================================================================
     What we repair
     ====================================================================== -->
<section id="services" class="bg-surface py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <h2 class="reveal text-3xl font-extrabold leading-[1.05] tracking-tightest text-cream sm:text-4xl lg:text-[2.75rem]">
                    What we repair, and what we can fix <span class="text-lime">on the spot.</span>
                </h2>
                <p class="reveal mt-4 max-w-xl text-sm leading-relaxed text-muted sm:text-base" style="--delay:80ms">
                    From cracked screens to slow laptops, our technicians handle the most common faults every day —
                    with genuine parts and same-day turnaround on most jobs.
                </p>
            </div>
            <div class="reveal flex shrink-0 flex-wrap gap-3" style="--delay:140ms">
                <a href="contact.php" class="btn btn-primary px-5 py-3.5">Book a repair</a>
                <a href="repairs-servicing.php" class="btn btn-ghost px-5 py-3.5">View all services</a>
            </div>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-2" data-service-grid>
            <?php foreach ($services as $i => $service): ?>
                <article
                    class="service-card reveal <?= $i === 0 ? 'is-active' : '' ?>"
                    data-service-card
                    data-service-title="<?= e($service['title']) ?>"
                    data-service-slug="<?= e($service['slug']) ?>"
                    role="button"
                    tabindex="0"
                    aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                    style="--delay: <?= 70 * $i ?>ms"
                >
                    <div class="flex items-start justify-between gap-6">
                        <span class="service-card__icon"><?= icon($service['icon'] ?? 'wrench', 'h-5 w-5', 1.8) ?></span>
                        <span class="service-card__arrow" aria-hidden="true"><?= icon('arrow-up-right', 'h-5 w-5', 2) ?></span>
                    </div>

                    <h3 class="mt-6 text-xl font-bold tracking-tight text-cream sm:text-2xl"><?= e($service['title']) ?></h3>
                    <p class="mt-3 max-w-lg text-sm leading-relaxed text-muted"><?= e($service['copy']) ?></p>

                    <ul class="mt-5 space-y-2.5">
                        <?php foreach ($service['tags'] as $tag): ?>
                            <li class="flex items-center gap-2.5 text-sm font-medium text-cream">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-lime"></span>
                                <?= e($tag) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="reveal mt-6 flex flex-col gap-4 rounded-2xl border border-line bg-paper p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6" data-service-action>
            <p class="text-sm text-muted">
                Selected service:
                <span class="font-bold text-cream" data-service-action-label><?= e($services[0]['title']) ?></span>
                <span class="hidden text-muted sm:inline"> — free diagnostics before any work starts.</span>
            </p>
            <a href="contact.php?service=<?= rawurlencode($services[0]['title']) ?>" class="btn btn-primary shrink-0 justify-center" data-service-action-link>
                Book this service
            </a>
        </div>
    </div>
</section>

<!-- ======================================================================
     Dark feature section
     ====================================================================== -->
<section class="bg-ink py-20 text-white sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-end">
            <h2 class="reveal text-3xl font-extrabold leading-[1.05] tracking-tightest text-white sm:text-4xl lg:col-span-7 lg:text-[2.75rem]">
                Why people bring their phones, laptops and tablets to <span class="text-lime">MrPhone.</span>
            </h2>
            <p class="reveal max-w-md text-sm leading-relaxed text-white/65 sm:text-base lg:col-span-5" style="--delay:80ms">
                We combine honest advice with real technical skill. Every repair is diagnosed properly, priced up front
                and tested before it leaves the bench — so you can trust the result.
            </p>
        </div>

        <div class="mt-14 grid gap-x-10 gap-y-10 sm:grid-cols-2">
            <?php
            $features = [
                ['icon' => 'shield', 'title' => 'Genuine parts and products', 'copy' => 'We fit quality, genuine-grade parts and back every repair with a 12-month warranty.'],
                ['icon' => 'users', 'title' => 'Experienced technicians', 'copy' => 'Skilled hands who have fixed thousands of phones, laptops and tablets.'],
                ['icon' => 'clock', 'title' => 'Fast, dependable service', 'copy' => 'Most screen and battery repairs are done the same day, often while you wait.'],
                ['icon' => 'call', 'title' => 'Support when you need it', 'copy' => 'Talk to a real person before, during and after your repair — in store or by phone.'],
            ];
            foreach ($features as $i => $feature): ?>
                <div class="reveal border-t border-white/15 pt-6" style="--delay: <?= 60 * $i ?>ms">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-lime/15 text-lime">
                        <?= icon($feature['icon'], 'h-5 w-5', 1.9) ?>
                    </span>
                    <h3 class="mt-5 text-lg font-bold tracking-tight text-white"><?= e($feature['title']) ?></h3>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-white/65"><?= e($feature['copy']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="reveal mt-16 max-w-xl border-t border-white/15 pt-8">
            <h3 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Your device deserves proper care.</h3>
            <p class="mt-3 text-sm leading-relaxed text-white/65">
                Don't trust your tech to guesswork. Our team treats every device like their own and keeps you informed at every step.
            </p>
            <a href="about-us.php" class="btn btn-primary mt-6">About MrPhone</a>
        </div>
    </div>
</section>

<!-- ======================================================================
     Store showcase
     ====================================================================== -->
<section class="bg-paper py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-12 lg:gap-14">
        <div class="reveal lg:col-span-6">
            <div class="shop-photo-placeholder relative flex h-[22rem] items-center justify-center overflow-hidden rounded-3xl border border-line bg-surface sm:h-[28rem]">
                <div class="flex flex-col items-center gap-3 text-center">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-lime text-ink"><?= icon('building', 'h-6 w-6', 1.8) ?></span>
                    <p class="text-sm font-bold text-cream">MrPhone store interior</p>
                    <p class="max-w-xs text-xs text-muted">Placeholder — replace with a photo of your shop.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6">
            <h2 class="reveal text-3xl font-extrabold leading-[1.05] tracking-tightest text-cream sm:text-4xl lg:text-[2.6rem]">
                More than electronics. A partner you can <span class="text-lime">rely on.</span>
            </h2>
            <p class="reveal mt-5 text-sm leading-relaxed text-muted sm:text-base" style="--delay:80ms">
                Our stores are built around real people and real help. Come in to see the latest devices and accessories,
                or bring in a device that needs attention — you'll always get straight answers.
            </p>
            <p class="reveal mt-4 text-sm leading-relaxed text-muted sm:text-base" style="--delay:120ms">
                From your first question to the final handover, our team makes sure you understand what we found,
                what we fixed and how to take care of your device next.
            </p>

            <ul class="reveal mt-7 space-y-3" style="--delay:160ms">
                <?php foreach (['Quality parts and accessories', 'Clear diagnostics before work starts', 'Skilled technicians & honest support'] as $point): ?>
                    <li class="flex items-center gap-3 text-sm font-semibold text-cream">
                        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-lime text-ink"><?= icon('check', 'h-3.5 w-3.5', 2.8) ?></span>
                        <?= e($point) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <a href="about-us.php" class="btn mt-8 bg-ink px-6 py-3.5 text-white hover:bg-ink/85">
                More details
                <?= icon('arrow-up-right', 'h-4 w-4') ?>
            </a>
        </div>
    </div>
</section>

<!-- ======================================================================
     Mission banner
     ====================================================================== -->
<section class="bg-lime py-14 sm:py-16" aria-label="Our mission">
    <div class="mx-auto max-w-4xl px-5 text-center sm:px-8">
        <p class="reveal text-[11px] font-bold uppercase tracking-[0.24em] text-ink/70">Our mission</p>
        <p class="reveal mt-4 text-2xl font-extrabold leading-[1.2] tracking-tight text-ink sm:text-3xl lg:text-[2.35rem]" style="--delay:80ms">
            To make genuine technology products and professional repair services accessible and affordable for everyone.
        </p>
    </div>
</section>

<!-- ======================================================================
     Vision / values / promise
     ====================================================================== -->
<section class="bg-paper py-16 sm:py-20" aria-label="Our vision, values and promise">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 md:grid-cols-3 md:gap-0 md:divide-x md:divide-line">
        <?php foreach ($promises as $i => $promise): ?>
            <div class="reveal md:px-8 <?= $i === 0 ? 'md:pl-0' : '' ?> <?= $i === count($promises) - 1 ? 'md:pr-0' : '' ?>" style="--delay: <?= 70 * $i ?>ms">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-lime-deep">0<?= $i + 1 ?></p>
                <h2 class="mt-3 text-xl font-bold tracking-tight text-cream sm:text-2xl"><?= e($promise['title']) ?></h2>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-muted"><?= e($promise['copy']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ======================================================================
     Testimonials
     ====================================================================== -->
<section id="reviews" class="bg-surface py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="reveal max-w-2xl text-3xl font-extrabold leading-[1.05] tracking-tightest text-cream sm:text-4xl lg:text-[2.75rem]">
                What customers say <span class="text-lime">after their repair.</span>
            </h2>
            <a href="contact.php" class="btn btn-primary reveal shrink-0 self-start sm:self-auto" style="--delay:80ms">Book a repair</a>
        </div>

        <div class="reveal mt-12" data-slider style="--delay:120ms">
            <div class="slider border border-line bg-paper">
                <div class="slider__track" data-slider-track>
                    <?php foreach ($testimonials as $review): ?>
                        <article class="slide p-7 sm:p-12">
                            <div class="mx-auto max-w-3xl text-center">
                                <div class="flex justify-center gap-1 text-lime" aria-label="<?= e((string) $review['rating']) ?> out of 5 stars">
                                    <?php for ($s = 0; $s < (int) $review['rating']; $s++): ?><?= icon('star', 'h-5 w-5') ?><?php endfor; ?>
                                </div>
                                <blockquote class="mt-6 text-lg font-semibold leading-relaxed text-cream sm:text-2xl sm:leading-[1.45]">
                                    &ldquo;<?= e($review['quote']) ?>&rdquo;
                                </blockquote>
                                <div class="mt-8 flex flex-col items-center gap-3">
                                    <span class="grid h-12 w-12 place-items-center rounded-full bg-lime text-sm font-extrabold text-ink">
                                        <?= e($review['initials'] ?? '') ?>
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-cream"><?= e($review['name']) ?></p>
                                        <p class="mt-0.5 text-xs text-muted"><?= e($review['label'] ?? 'Verified customer') ?></p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="mt-7 flex items-center justify-between gap-4">
                <button type="button" class="slider-btn grid h-11 w-11 place-items-center rounded-full border border-line bg-paper text-cream transition hover:border-lime hover:bg-lime hover:text-ink" data-slider-prev aria-label="Previous testimonial">
                    <?= icon('chevron-left', 'h-4 w-4', 2) ?>
                </button>

                <div class="flex items-center gap-2" data-slider-dots aria-label="Choose testimonial"></div>

                <button type="button" class="slider-btn grid h-11 w-11 place-items-center rounded-full border border-line bg-paper text-cream transition hover:border-lime hover:bg-lime hover:text-ink" data-slider-next aria-label="Next testimonial">
                    <?= icon('chevron-right', 'h-4 w-4', 2) ?>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Floating WhatsApp button -->
<a href="<?= e(whatsapp_href('Hi MrPhone, I would like some help with a device.')) ?>" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Chat with MrPhone on WhatsApp">
    <?= icon('whatsapp', 'h-6 w-6', 1.9) ?>
</a>

<?php require __DIR__ . '/includes/footer.php'; ?>
