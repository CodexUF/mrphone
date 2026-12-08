<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'wholesale';
$pageTitle = 'Wholesale deals';
$pageDescription = 'Wholesale mobile phones, laptops, tablets, smartwatches, vapes and repair parts from MrPhone. Competitive bulk pricing, certified stock and dedicated trade support for UK businesses.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Wholesale partnership';
$heroTitle = 'Trade prices on';
$heroAccent = 'the good stuff.';
$heroText = 'Premium wholesale rates on mobile phones, laptops, tablets, vapes and a complete accessories and repair parts ecosystem — backed by dedicated trade support.';
$heroCta = 'Get a wholesale quote';
$heroCtaHref = '#wholesale-form';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Benefits -->
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">Wholesale benefits</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Built for shops<br>
                    that <span class="serif-accent text-lime">move stock.</span>
                </h2>
            </div>
            <p class="reveal max-w-sm text-sm leading-relaxed text-muted md:text-right" style="--delay:140ms">
                Premium wholesale solutions designed to grow your business with unbeatable prices and top-tier products.
            </p>
        </div>

        <div class="mt-12 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php
            $benefits = [
                ['tag', 'Competitive pricing', 'Industry-leading wholesale rates across every category we carry.'],
                ['bag', 'Bulk discounts', 'Greater savings on large orders and repeat weekly stock.'],
                ['call', 'Dedicated support', 'A named contact for trade accounts — not a generic inbox.'],
                ['users', 'Flexible terms', 'Custom payment and delivery options that fit your cash flow.'],
                ['truck', 'Fast processing', 'Quick order fulfilment and shipping so shelves stay full.'],
                ['shield', 'Certified products', 'Verified, warranted inventory with transparent grading.'],
            ];
            foreach ($benefits as $i => $benefit): ?>
                <article class="reveal rounded-2xl border border-line/80 bg-white/[0.015] p-6 transition hover:border-lime/25" style="--delay: <?= 40 * $i ?>ms">
                    <span class="icon-tile"><?= icon($benefit[0], 'h-5 w-5', 1.7) ?></span>
                    <h3 class="mt-5 text-base font-bold"><?= e($benefit[1]) ?></h3>
                    <p class="mt-2 text-xs leading-relaxed text-muted"><?= e($benefit[2]) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stat -->
<section class="border-y border-line/70 bg-surface/30 py-14">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 sm:px-8 lg:flex-row lg:items-center lg:justify-between">
        <div class="reveal">
            <p class="text-5xl font-extrabold tracking-tightest sm:text-6xl">50<span class="text-lime">%+</span></p>
            <p class="mt-2 text-[11px] uppercase tracking-[0.18em] text-muted">Average wholesale discount</p>
        </div>
        <div class="reveal hidden h-16 w-px bg-line lg:block" style="--delay:60ms" aria-hidden="true"></div>
        <div class="reveal max-w-xl" style="--delay:100ms">
            <h2 class="text-xl font-bold tracking-tight sm:text-2xl">Improve your margins without compromising on quality.</h2>
            <p class="mt-2 text-sm leading-relaxed text-muted">Every unit is checked before dispatch, so you spend your time selling rather than handling returns.</p>
        </div>
        <a href="#wholesale-form" class="reveal btn btn-primary shrink-0" style="--delay:140ms">Start a trade account</a>
    </div>
</section>

<!-- Categories -->
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <p class="eyebrow reveal">What we supply</p>
        <h2 class="reveal mt-5 text-3xl font-extrabold tracking-tightest sm:text-4xl" style="--delay:80ms">One supplier for the whole shop</h2>

        <div class="mt-9 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php
            $categories = [
                ['phone', 'Mobile phones', 'New, refurbished and graded handsets across every major brand.'],
                ['laptop', 'Laptops & MacBooks', 'Business-grade laptops, Ultrabooks and refurbished MacBooks.'],
                ['tablet', 'Tablets', 'iPad, Galaxy Tab and Android tablets in mixed condition grades.'],
                ['monitor', 'Smart watches', 'Apple Watch, Galaxy Watch and fitness wearables.'],
                ['plug', 'Accessories', 'Cases, cables, chargers, power banks, audio and screen protection.'],
                ['cpu', 'Repair parts', 'Screens, batteries, charging ports, tools and board-level components.'],
            ];
            foreach ($categories as $i => $category): ?>
                <div class="reveal flex items-start gap-4 rounded-2xl border border-line/80 bg-ink/50 p-5" style="--delay: <?= 40 * $i ?>ms">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/[0.04] text-lime"><?= icon($category[0], 'h-4 w-4', 1.7) ?></span>
                    <div>
                        <h3 class="text-sm font-bold"><?= e($category[1]) ?></h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-muted"><?= e($category[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Form -->
<section id="wholesale-form" class="border-t border-line/70 bg-surface/30 py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <p class="eyebrow reveal">Wholesale partnership</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                Let's talk<br>
                <span class="serif-accent text-lime">trade.</span>
            </h2>
            <p class="reveal mt-5 text-sm leading-relaxed text-muted" style="--delay:120ms">
                Fill in the form for dedicated support, bulk pricing and access to our certified wholesale inventory.
                Start your partnership with MrPhone today.
            </p>

            <ul class="reveal mt-8 space-y-4 text-sm" style="--delay:160ms">
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('call', 'h-3.5 w-3.5') ?></span>
                    <span>
                        <span class="block text-[10px] uppercase tracking-[0.16em] text-muted">Trade enquiries</span>
                        <a href="<?= e(tel_href($stores[0]['phone'])) ?>" class="mt-1 block font-semibold hover:text-lime"><?= e($stores[0]['phone']) ?></a>
                    </span>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('mail', 'h-3.5 w-3.5') ?></span>
                    <span>
                        <span class="block text-[10px] uppercase tracking-[0.16em] text-muted">Email</span>
                        <a href="mailto:<?= e($stores[0]['email']) ?>" class="mt-1 block font-semibold hover:text-lime"><?= e($stores[0]['email']) ?></a>
                    </span>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full border border-line text-lime"><?= icon('clock', 'h-3.5 w-3.5') ?></span>
                    <span>
                        <span class="block text-[10px] uppercase tracking-[0.16em] text-muted">Response time</span>
                        <span class="mt-1 block font-semibold">Within one working day</span>
                    </span>
                </li>
            </ul>
        </div>

        <div class="lg:col-span-8">
            <div class="card p-7 sm:p-9">
                <?php if (!empty($_SESSION['form_flash'])): $flash = $_SESSION['form_flash']; unset($_SESSION['form_flash']); ?>
                    <div class="form-status is-visible mb-5 <?= !empty($flash['ok']) ? 'is-success' : 'is-error' ?>">
                        <?= e((string) ($flash['message'] ?? '')) ?>
                    </div>
                <?php endif; ?>

                <form class="grid gap-4 sm:grid-cols-2" action="contact-handler.php" method="post" data-ajax-form novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="form_type" value="wholesale">

                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="website-wholesale">Website</label>
                        <input type="text" id="website-wholesale" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label class="field-label" for="wholesale-name">Full name <span class="text-lime">*</span></label>
                        <input class="field" type="text" id="wholesale-name" name="name" autocomplete="name" placeholder="Alex Morgan" required>
                    </div>
                    <div>
                        <label class="field-label" for="wholesale-business">Business / shop name</label>
                        <input class="field" type="text" id="wholesale-business" name="business" autocomplete="organization" placeholder="Morgan Mobile Ltd">
                    </div>
                    <div>
                        <label class="field-label" for="wholesale-email">Email address <span class="text-lime">*</span></label>
                        <input class="field" type="email" id="wholesale-email" name="email" autocomplete="email" placeholder="alex@example.com" required>
                    </div>
                    <div>
                        <label class="field-label" for="wholesale-phone">Phone <span class="text-lime">*</span></label>
                        <input class="field" type="tel" id="wholesale-phone" name="phone" autocomplete="tel" placeholder="07700 900123" required>
                    </div>
                    <div>
                        <label class="field-label" for="wholesale-city">City / location <span class="text-lime">*</span></label>
                        <input class="field" type="text" id="wholesale-city" name="city" autocomplete="address-level2" placeholder="Reading" required>
                    </div>
                    <div>
                        <label class="field-label" for="wholesale-quantity">Quantity required <span class="text-lime">*</span></label>
                        <input class="field" type="text" id="wholesale-quantity" name="quantity" placeholder="e.g. 50 units" required>
                    </div>

                    <div class="sm:col-span-2" data-required-group>
                        <span class="field-label">What products are you looking for? <span class="text-lime">*</span></span>
                        <div class="grid gap-2 sm:grid-cols-3">
                            <?php foreach (['Mobile phones', 'Laptops', 'Tablets', 'Smart watches', 'Accessories', 'Bulk repair parts'] as $product): ?>
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-line bg-white/[0.02] px-3 py-2.5 text-xs text-muted transition hover:border-lime/30 hover:text-cream">
                                    <input class="h-3.5 w-3.5 shrink-0 rounded border-line bg-transparent accent-lime" type="checkbox" name="products[]" value="<?= e($product) ?>">
                                    <?= e($product) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div>
                        <label class="field-label" for="wholesale-condition">Condition required <span class="text-lime">*</span></label>
                        <select class="field" id="wholesale-condition" name="condition" required>
                            <option value="">Select condition</option>
                            <option value="Brand new">Brand new</option>
                            <option value="Refurbished">Refurbished</option>
                            <option value="Used / good condition">Used / good condition</option>
                            <option value="Mixed">Mixed</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="wholesale-brands">Preferred brands</label>
                        <input class="field" type="text" id="wholesale-brands" name="brands" placeholder="Apple, Samsung, Google…">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="wholesale-budget">Expected wholesale price range</label>
                        <input class="field" type="text" id="wholesale-budget" name="budget" placeholder="e.g. £200–£350 per handset">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="wholesale-message">Message / special requirements</label>
                        <textarea class="field min-h-[6.5rem] resize-y" id="wholesale-message" name="message" rows="3" placeholder="Tell us about your shop, delivery needs or anything else."></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-muted">
                            <input class="mt-0.5 h-4 w-4 shrink-0 rounded border-line bg-transparent accent-lime" type="checkbox" name="consent" value="1" required>
                            <span>I'm happy for MrPhone to contact me about this wholesale enquiry.</span>
                        </label>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary w-full justify-center py-4">
                            <span data-submit-label>Get wholesale quote</span>
                            <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </button>
                        <div class="form-status mt-4" data-form-status role="status" aria-live="polite"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
