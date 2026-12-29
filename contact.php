<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'contact';
$pageTitle = 'Contact us';
$pageDescription = 'Contact MrPhone about a repair, a device or a wholesale order. Call, WhatsApp or send an enquiry and we will reply with a price and a time.';

$flash = null;
if (!empty($_SESSION['form_flash'])) {
    $flash = $_SESSION['form_flash'];
    unset($_SESSION['form_flash']);
}

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Contact';
$heroTitle = 'Talk to a human.';
$heroAccent = 'Not a chatbot.';
$heroText = 'Tell us what is wrong with your device, ask about stock, or arrange a visit to your nearest shop. We reply with a real price and a real time.';
$heroCta = 'Find a store';
$heroCtaHref = 'mrphone-shop.php';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="py-20 sm:py-24">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 sm:px-8 lg:grid-cols-12 lg:gap-12">
        <!-- Details -->
        <div class="lg:col-span-5">
            <p class="eyebrow reveal">Get in touch</p>
            <h2 class="reveal mt-5 text-4xl font-extrabold leading-[1.02] tracking-tightest sm:text-5xl" style="--delay:80ms">
                Free diagnosis,<br>
                <span class="serif-accent text-lime">clear pricing.</span>
            </h2>
            <p class="reveal mt-5 max-w-md text-sm leading-relaxed text-muted" style="--delay:120ms">
                Walk into any of our eight stores or send a message below. For urgent jobs, calling the shop directly is
                always fastest.
            </p>

            <div class="reveal mt-8 space-y-3" style="--delay:160ms">
                <a href="<?= e(tel_href($stores[0]['phone'])) ?>" class="card flex items-center gap-4 p-4 transition hover:border-lime/30">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-lime/10 text-lime"><?= icon('call', 'h-4 w-4') ?></span>
                    <span>
                        <span class="block text-[10px] uppercase tracking-[0.18em] text-muted">Call the flagship shop</span>
                        <span class="mt-0.5 block text-sm font-semibold"><?= e($stores[0]['phone']) ?></span>
                    </span>
                    <?= icon('arrow-up-right', 'ml-auto h-4 w-4 text-muted') ?>
                </a>
                <a href="<?= e(whatsapp_href('Hi MrPhone, I would like some help with a device.')) ?>" target="_blank" rel="noopener" class="card flex items-center gap-4 p-4 transition hover:border-lime/30">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-lime/10 text-lime"><?= icon('whatsapp', 'h-4 w-4') ?></span>
                    <span>
                        <span class="block text-[10px] uppercase tracking-[0.18em] text-muted">WhatsApp</span>
                        <span class="mt-0.5 block text-sm font-semibold">Message the team</span>
                    </span>
                    <?= icon('arrow-up-right', 'ml-auto h-4 w-4 text-muted') ?>
                </a>
                <a href="mailto:<?= e($stores[0]['email']) ?>" class="card flex items-center gap-4 p-4 transition hover:border-lime/30">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-lime/10 text-lime"><?= icon('mail', 'h-4 w-4') ?></span>
                    <span class="min-w-0">
                        <span class="block text-[10px] uppercase tracking-[0.18em] text-muted">Email</span>
                        <span class="mt-0.5 block truncate text-sm font-semibold"><?= e($stores[0]['email']) ?></span>
                    </span>
                    <?= icon('arrow-up-right', 'ml-auto h-4 w-4 shrink-0 text-muted') ?>
                </a>
            </div>

            <div class="reveal mt-6 rounded-2xl border border-line/80 bg-ink/[0.03] p-5" style="--delay:200ms">
                <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.18em] text-cream"><?= icon('clock', 'h-3.5 w-3.5 text-lime') ?> Opening hours</p>
                <dl class="mt-3 space-y-2 text-xs">
                    <?php foreach ($hours as $slot): ?>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-muted"><?= e($slot['day']) ?></dt>
                            <dd class="font-semibold text-cream"><?= e($slot['time']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
                <p class="mt-3 text-[11px] leading-relaxed text-muted">Hours vary by store — check your local shop before travelling.</p>
            </div>
        </div>

        <!-- Form -->
        <div class="lg:col-span-7">
            <div class="card h-full p-7 sm:p-10">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="eyebrow">Send an enquiry</p>
                        <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Tell us about your device</h2>
                        <p class="mt-2 max-w-md text-sm leading-relaxed text-muted">We'll confirm a time and a price. Most repairs can be booked in the same day.</p>
                    </div>
                    <span class="chip border-lime/25 text-lime"><?= icon('sparkle', 'h-3.5 w-3.5') ?> Free diagnostics</span>
                </div>

                <?php if ($flash !== null): ?>
                    <div class="form-status is-visible mt-6 <?= !empty($flash['ok']) ? 'is-success' : 'is-error' ?>">
                        <?= e((string) ($flash['message'] ?? '')) ?>
                    </div>
                <?php endif; ?>

                <form class="mt-7 grid gap-4 sm:grid-cols-2" action="contact-handler.php" method="post" data-ajax-form novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="form_type" value="repair">

                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label for="website-contact">Website</label>
                        <input type="text" id="website-contact" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label class="field-label" for="contact-name">Your name <span class="text-lime">*</span></label>
                        <input class="field" type="text" id="contact-name" name="name" autocomplete="name" placeholder="Alex Morgan" required>
                    </div>
                    <div>
                        <label class="field-label" for="contact-phone">Phone <span class="text-lime">*</span></label>
                        <input class="field" type="tel" id="contact-phone" name="phone" autocomplete="tel" placeholder="07700 900123" required>
                    </div>
                    <div>
                        <label class="field-label" for="contact-email">Email</label>
                        <input class="field" type="email" id="contact-email" name="email" autocomplete="email" placeholder="alex@example.com">
                    </div>
                    <div>
                        <label class="field-label" for="contact-store">Preferred store <span class="text-lime">*</span></label>
                        <select class="field" id="contact-store" name="store" required>
                            <option value="">Select a store</option>
                            <?php foreach ($stores as $store): ?>
                                <option value="<?= e($store['name']) ?>"><?= e($store['label']) ?> — <?= e($store['area']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="contact-service">What do you need?</label>
                        <select class="field" id="contact-service" name="service">
                            <?php foreach ($services as $service): ?>
                                <option value="<?= e($service['title']) ?>"><?= e($service['title']) ?></option>
                            <?php endforeach; ?>
                            <option value="Something else">Something else</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="contact-device">Device &amp; problem <span class="text-lime">*</span></label>
                        <textarea class="field min-h-[7.5rem] resize-y" id="contact-device" name="device" rows="4" placeholder="e.g. iPhone 13 Pro — cracked screen, still turns on" required></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-muted">
                            <input class="mt-0.5 h-4 w-4 shrink-0 rounded border-line bg-transparent accent-lime" type="checkbox" name="consent" value="1" required>
                            <span>I'm happy for MrPhone to contact me about this enquiry. We never share your details.</span>
                        </label>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary w-full justify-center py-4">
                            <span data-submit-label>Send my request</span>
                            <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </button>
                        <p class="mt-3 text-center text-[11px] text-muted">Or call us on <a href="<?= e(tel_href($stores[0]['phone'])) ?>" class="font-semibold text-cream hover:text-lime"><?= e($stores[0]['phone']) ?></a></p>
                    </div>
                    <div class="form-status sm:col-span-2" data-form-status role="status" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Store phone list -->
<section class="border-y border-line/70 bg-surface/30 py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="eyebrow reveal">Eight shops</p>
                <h2 class="reveal mt-4 text-2xl font-extrabold tracking-tightest sm:text-3xl" style="--delay:80ms">Call your local store</h2>
            </div>
            <a href="mrphone-shop.php" class="text-xs font-semibold text-muted transition hover:text-lime">All details</a>
        </div>
        <div class="mt-7 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($stores as $store): ?>
                <a href="<?= e(tel_href($store['phone'])) ?>" class="flex items-center justify-between gap-3 rounded-xl border border-line/80 bg-surface/60 px-4 py-3 transition hover:border-lime/30">
                    <span>
                        <span class="block text-sm font-semibold text-cream"><?= e($store['label']) ?></span>
                        <span class="mt-0.5 block text-[11px] text-muted"><?= e($store['area']) ?></span>
                    </span>
                    <span class="text-xs font-semibold text-lime"><?= e($store['phone']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Map -->
<section class="py-16">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="overflow-hidden rounded-3xl border border-line/80">
            <iframe class="map-frame min-h-[24rem]" src="<?= e($site['map_embed']) ?>" title="Map showing MrPhone Reading" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
