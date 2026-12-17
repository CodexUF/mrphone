<?php
declare(strict_types=1);

$flagship = $stores[0];
?>
</main>

<footer class="relative overflow-hidden bg-ink text-white">
    <div class="footer-top-line" aria-hidden="true"></div>
    <div class="footer-glow pointer-events-none absolute -top-32 left-1/2 h-64 w-[36rem] -translate-x-1/2 rounded-full bg-lime/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 pb-10 pt-16 sm:px-8">
        <div class="grid gap-12 md:grid-cols-12">
            <div class="md:col-span-4">
                <a href="index.php" class="flex items-center gap-2.5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-lime text-[15px] font-extrabold text-ink">MP</span>
                    <span class="text-lg font-extrabold tracking-tightest text-white">Mr<span class="text-lime">Phone</span></span>
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/60">
                    Independent tech repair and retail: phones, laptops and tablets fixed with care, plus devices, accessories and honest advice.
                </p>
                <div class="mt-6 flex items-center gap-2.5">
                    <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok'] as $key => $label): ?>
                        <a href="#" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white/60 transition hover:border-lime hover:text-lime" aria-label="<?= e($label) ?>">
                            <?= icon($key, 'h-4 w-4') ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white/60 transition hover:border-lime hover:text-lime" aria-label="WhatsApp">
                        <?= icon('whatsapp', 'h-4 w-4') ?>
                    </a>
                </div>
            </div>

            <div class="md:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-white">Our stores</h2>
                <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm text-white/60">
                    <?php foreach ($stores as $store): ?>
                        <li><a href="<?= e(store_url($store['slug'])) ?>" class="transition hover:text-lime"><?= e($store['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="md:col-span-2">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-white">Explore</h2>
                <ul class="mt-5 space-y-3 text-sm text-white/60">
                    <li><a href="index.php" class="transition hover:text-lime">Home</a></li>
                    <li><a href="repairs-servicing.php" class="transition hover:text-lime">Repair shop</a></li>
                    <li><a href="repair-status.php" class="transition hover:text-lime">Repair status</a></li>
                    <li><a href="mobile-phones.php" class="transition hover:text-lime">Products store</a></li>
                    <li><a href="wholesale-deals.php" class="transition hover:text-lime">Wholesale deals</a></li>
                    <li><a href="about-us.php" class="transition hover:text-lime">About us</a></li>
                    <li><a href="contact.php" class="transition hover:text-lime">Contact us</a></li>
                    <li><a href="privacy-policy.php" class="transition hover:text-lime">Privacy policy</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-white">Flagship shop</h2>
                <ul class="mt-5 space-y-4 text-sm text-white/60">
                    <li class="flex gap-3">
                        <?= icon('pin', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                        <a href="<?= e(map_link($flagship['address'])) ?>" target="_blank" rel="noopener" class="transition hover:text-white"><?= e($flagship['address']) ?></a>
                    </li>
                    <li class="flex gap-3">
                        <?= icon('call', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                        <a href="<?= e(tel_href($flagship['phone'])) ?>" class="transition hover:text-white"><?= e($flagship['phone']) ?></a>
                    </li>
                    <li class="flex gap-3">
                        <?= icon('mail', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                        <a href="mailto:<?= e($flagship['email']) ?>" class="transition hover:text-white"><?= e($flagship['email']) ?></a>
                    </li>
                    <?php foreach ($flagship['hours'] as $slot): ?>
                        <li class="flex justify-between gap-4 border-t border-white/10 pt-3 text-xs">
                            <span><?= e($slot[0]) ?></span>
                            <span class="text-white"><?= e($slot[1]) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="border-t border-white/10 pt-3 text-xs">Easter Sunday: Closed</li>
                </ul>
            </div>
        </div>

        <div class="footer-marquee mt-14 select-none" aria-hidden="true">
            <?php for ($pass = 0; $pass < 2; $pass++): ?>
                <div class="footer-marquee__track">
                    <?php foreach (['MRPHONE', 'REPAIR', 'RECYCLE', 'BUY & SELL'] as $word): ?>
                        <span class="footer-marquee__word"><?= e($word) ?></span>
                        <span class="footer-marquee__dot"></span>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>

        <div class="mt-6 flex flex-col gap-4 border-t border-white/10 pt-6 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= current_year() ?> <?= e($site['legal_name']) ?>. All rights reserved.</p>
            <p class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <span>Vape products sold to over 18s only.</span>
                <a href="privacy-policy.php" class="transition hover:text-white">Privacy</a>
                <a href="contact.php" class="transition hover:text-white">Contact</a>
            </p>
        </div>
    </div>
</footer>

<div class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-ink/95 px-4 py-3 backdrop-blur-xl md:hidden" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom));">
    <div class="flex items-center gap-3">
        <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="btn flex-1 justify-center border border-white/20 bg-transparent text-white hover:bg-white/10"><?= icon('whatsapp', 'h-4 w-4') ?> Chat</a>
        <a href="contact.php" class="btn btn-primary flex-[1.4] justify-center">Book a repair</a>
    </div>
</div>
<div class="h-16 bg-ink md:hidden"></div>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
