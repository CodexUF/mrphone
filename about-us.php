<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'about';
$pageTitle = 'About us';
$pageDescription = 'Meet MrPhone: over 15 years of high-end tech repair, eight UK stores, and a team that treats your devices like their own. Read our mission, vision and customer promise.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'About MrPhone';
$heroTitle = 'More than a repair shop.';
$heroAccent = 'Your gadget\'s best friend.';
$heroText = 'With over 15 years of expertise in high-end tech, we specialise in everything from complex MacBook motherboard repairs to the latest accessories and premium vapes.';
$heroCta = 'Contact us';
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Story -->
<section class="py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-14 px-5 sm:px-8 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-7">
            <p class="eyebrow reveal">The essence of who we are</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                MR. PHONE &amp;<br>
                the <span class="serif-accent text-lime">tech store.</span>
            </h2>
            <div class="reveal mt-7 space-y-5 text-sm leading-relaxed text-muted sm:text-base" style="--delay:140ms">
                <p>
                    At MrPhone we are more than just a repair shop — we are your gadget's best friend. Our mission is to
                    provide top-quality parts, lightning-fast service and expert solutions that keep your digital life
                    running smoothly, whether you want to fix, buy or upgrade.
                </p>
                <p>
                    Since opening our first shop we have grown into a group of eight stores across London, Berkshire,
                    Oxfordshire, Hertfordshire and West Sussex. The same promise runs through every counter: honest advice,
                    premium parts and a repair you can rely on.
                </p>
            </div>

            <div class="mt-9 grid gap-4 sm:grid-cols-3">
                <?php foreach ([['15+', 'Years of experience'], ['8', 'UK stores'], ['100%', 'Customer satisfaction goal']] as $i => $fact): ?>
                    <div class="reveal rounded-2xl border border-line/80 bg-ink/[0.03] p-5" style="--delay: <?= 60 * $i ?>ms">
                        <p class="text-3xl font-extrabold tracking-tightest"><?= e($fact[0]) ?></p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-muted"><?= e($fact[1]) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="card card--accent relative h-full overflow-hidden p-8 sm:p-10">
                <div class="pointer-events-none absolute -right-12 -top-12 h-52 w-52 rounded-full bg-lime/15 blur-[70px]" aria-hidden="true"></div>
                <div class="relative">
                    <p class="eyebrow">Our promise</p>
                    <h3 class="mt-4 font-display text-3xl leading-tight text-cream">"We provide full support, fast and reliable service to every customer."</h3>
                    <ul class="mt-8 space-y-4">
                        <?php
                        $promiseList = [
                            'Most repairs delivered within 20 minutes where parts allow.',
                            'A warranty on all of our services.',
                            'The latest and most authentic tech and vape accessories.',
                            'Clear prices agreed before any work begins.',
                        ];
                        foreach ($promiseList as $line): ?>
                            <li class="flex gap-3 border-b border-line/60 pb-4 text-sm leading-relaxed text-muted last:border-0 last:pb-0">
                                <span class="mt-0.5 text-lime"><?= icon('check', 'h-4 w-4', 2.4) ?></span>
                                <?= e($line) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission / vision / goal -->
<section class="border-y border-line/70 bg-surface/30 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">What drives us</p>
                <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                    Mission, vision<br>
                    &amp; <span class="serif-accent text-lime">goal.</span>
                </h2>
            </div>
            <p class="reveal max-w-sm text-sm leading-relaxed text-muted md:text-right" style="--delay:140ms">
                With over 15 years of experience, we provide full support and reliable service to every customer who
                walks through the door.
            </p>
        </div>

        <div class="mt-12 grid gap-4 lg:grid-cols-3">
            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7 sm:p-8">
                <span class="icon-tile"><?= icon('heart', 'h-5 w-5', 1.7) ?></span>
                <h3 class="mt-6 text-xl font-bold">Our mission</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    To provide fast, reliable and high-quality tech repair solutions that keep our customers connected.
                    We restore devices to perfection using premium parts and expert craftsmanship, ensuring a hassle-free
                    experience for every gadget owner.
                </p>
            </article>
            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7 sm:p-8" style="--delay:80ms">
                <span class="icon-tile"><?= icon('sparkle', 'h-5 w-5', 1.7) ?></span>
                <h3 class="mt-6 text-xl font-bold">Our vision</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    To become the most trusted one-stop hub for digital care, premium vapes and high-end tech accessories.
                    We envision a world where tech issues never slow you down and quality service is just a click away.
                </p>
            </article>
            <article class="reveal rounded-2xl border border-line/80 bg-surface/60 p-7 sm:p-8" style="--delay:160ms">
                <span class="icon-tile"><?= icon('tag', 'h-5 w-5', 1.7) ?></span>
                <h3 class="mt-6 text-xl font-bold">Our goal</h3>
                <p class="mt-3 text-sm leading-relaxed text-muted">100% customer satisfaction, achieved by:</p>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <?php foreach (['Delivering most repairs within 20 minutes', 'Warranty on all services', 'Authentic tech and vape accessories'] as $goal): ?>
                        <li class="flex items-start gap-2"><span class="mt-1 text-lime"><?= icon('check', 'h-3.5 w-3.5', 2.6) ?></span><?= e($goal) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>
    </div>
</section>

<!-- Stats + reviews -->
<section class="py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <p class="eyebrow reveal">By the numbers</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                Trusted by<br>
                <span class="serif-accent text-lime">thousands.</span>
            </h2>
            <div class="mt-9 grid grid-cols-2 gap-x-6 gap-y-8">
                <?php foreach ($stats as $stat): ?>
                    <div class="reveal">
                        <p class="text-4xl font-extrabold tracking-tightest">
                            <span class="stat-number" data-counter="<?= e((string) $stat['value']) ?>">0</span><span class="text-lime"><?= e($stat['suffix']) ?></span>
                        </p>
                        <p class="mt-2 text-[11px] uppercase tracking-[0.14em] text-muted"><?= e($stat['label']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="reveal mt-9 rounded-2xl border border-line/80 bg-ink/[0.03] p-5">
                <div class="flex items-center gap-2 text-lime"><?= icon('shield', 'h-5 w-5') ?><span class="text-sm font-bold text-cream">Why customers choose us</span></div>
                <p class="mt-2 text-xs leading-relaxed text-muted">
                    Wide selection, affordable prices, trusted brands and fast delivery — in store and across the UK.
                </p>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="space-y-3">
                <?php foreach ($testimonials as $i => $review): ?>
                    <article class="reveal rounded-2xl border border-line/80 bg-ink/[0.03] p-6 sm:p-7" style="--delay: <?= 60 * $i ?>ms">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex gap-1 text-lime">
                                <?php for ($s = 0; $s < $review['rating']; $s++): ?><?= icon('star', 'h-4 w-4') ?><?php endfor; ?>
                            </div>
                            <span class="text-[10px] uppercase tracking-[0.16em] text-lime"><?= e($review['title']) ?></span>
                        </div>
                        <blockquote class="mt-4 font-display text-xl leading-snug text-cream sm:text-2xl">"<?= e($review['quote']) ?>"</blockquote>
                        <p class="mt-4 text-xs text-muted"><?= e($review['name']) ?> · <?= e($review['place']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Complaints & advice -->
<section class="border-t border-line/70 bg-surface/30 py-20 sm:py-28" id="complaints">
    <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <p class="eyebrow reveal">We're listening</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.03] tracking-tightest sm:text-5xl" style="--delay:80ms">
                Have a complaint?<br>
                <span class="serif-accent text-lime">Tell us.</span>
            </h2>
            <p class="reveal mt-6 max-w-sm text-sm leading-relaxed text-muted" style="--delay:140ms">
                Advice and suggestions are always welcome — we will happily follow them up. Choose your store below and
                tell us what happened. Every message goes to the shop team.
            </p>
            <div class="reveal mt-7 flex flex-col gap-2 text-sm" style="--delay:200ms">
                <a href="<?= e(tel_href($stores[0]['phone'])) ?>" class="inline-flex items-center gap-2 font-semibold text-cream hover:text-lime"><?= icon('call', 'h-4 w-4 text-lime') ?> <?= e($stores[0]['phone']) ?></a>
                <a href="mailto:<?= e($stores[0]['email']) ?>" class="inline-flex items-center gap-2 font-semibold text-cream hover:text-lime"><?= icon('mail', 'h-4 w-4 text-lime') ?> <?= e($stores[0]['email']) ?></a>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="card p-7 sm:p-9">
                <?php if (!empty($_SESSION['form_flash'])): $flash = $_SESSION['form_flash']; unset($_SESSION['form_flash']); ?>
                    <div class="form-status is-visible mb-5 <?= !empty($flash['ok']) ? 'is-success' : 'is-error' ?>">
                        <?= e((string) ($flash['message'] ?? '')) ?>
                    </div>
                <?php endif; ?>

                <form class="grid gap-4 sm:grid-cols-2" action="contact-handler.php" method="post" data-ajax-form novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="form_type" value="complaint">

                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="website-about">Website</label>
                        <input type="text" id="website-about" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label class="field-label" for="about-name">Your name <span class="text-lime">*</span></label>
                        <input class="field" type="text" id="about-name" name="name" autocomplete="name" placeholder="Alex Morgan" required>
                    </div>
                    <div>
                        <label class="field-label" for="about-email">Email address <span class="text-lime">*</span></label>
                        <input class="field" type="email" id="about-email" name="email" autocomplete="email" placeholder="alex@example.com" required>
                    </div>
                    <div>
                        <label class="field-label" for="about-store">Store location <span class="text-lime">*</span></label>
                        <select class="field" id="about-store" name="store" required>
                            <option value="">Select a store</option>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?= e($store['name']) ?>"><?= e($store['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="about-phone">Phone</label>
                        <input class="field" type="tel" id="about-phone" name="phone" autocomplete="tel" placeholder="07700 900123">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="about-message">Your complaint or advice <span class="text-lime">*</span></label>
                        <textarea class="field min-h-[7rem] resize-y" id="about-message" name="message" rows="4" placeholder="Tell us what happened and how we can put it right." required></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-muted">
                            <input class="mt-0.5 h-4 w-4 shrink-0 rounded border-line bg-transparent accent-lime" type="checkbox" name="consent" value="1" required>
                            <span>I'm happy for MrPhone to contact me about this message.</span>
                        </label>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary w-full justify-center py-4">
                            <span data-submit-label>Send message</span>
                            <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </button>
                        <div class="form-status mt-4" data-form-status role="status" aria-live="polite"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
$ctaTitle = 'Come and meet the team.';
$ctaText = 'Eight stores, one standard. Pop into your nearest MrPhone for repairs, devices, accessories or a chat about your upgrade.';
$ctaPrimary = 'Find your store';
$ctaPrimaryHref = 'mrphone-shop.php';
require __DIR__ . '/includes/cta-band.php';
require __DIR__ . '/includes/footer.php';
