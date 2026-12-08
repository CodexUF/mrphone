<?php
declare(strict_types=1);

$flagship = $stores[0];
?>
</main>

<footer class="relative overflow-hidden border-t border-line bg-surface">
    <div class="pointer-events-none absolute -top-32 left-1/2 h-64 w-[36rem] -translate-x-1/2 rounded-full bg-lime/5 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 pb-10 pt-16 sm:px-8">
        <div class="grid gap-12 md:grid-cols-12">
            <div class="md:col-span-4">
                <a href="index.php" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-lime text-[15px] font-extrabold text-ink">MP</span>
                    <span class="text-lg font-extrabold tracking-tightest">MrPhone</span>
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-muted">
                    Independent tech repair and retail: phones, laptops and tablets fixed with care, plus devices, accessories, premium vapes and Arabic perfumes.
                </p>
                <div class="mt-6 flex items-center gap-2.5">
                    <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok'] as $key => $label): ?>
                        <a href="#" class="grid h-10 w-10 place-items-center rounded-full border border-line text-muted transition hover:border-lime/60 hover:text-lime" aria-label="<?= e($label) ?>">
                            <?= icon($key, 'h-4 w-4') ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center rounded-full border border-line text-muted transition hover:border-lime/60 hover:text-lime" aria-label="WhatsApp">
                        <?= icon('whatsapp', 'h-4 w-4') ?>
                    </a>
                </div>
            </div>

            <div class="md:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-cream">Our stores</h2>
                <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm text-muted">
                    <?php foreach ($stores as $store): ?>
                        <li><a href="<?= e(store_url($store['slug'])) ?>" class="transition hover:text-lime"><?= e($store['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="md:col-span-2">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-cream">Explore</h2>
                <ul class="mt-5 space-y-3 text-sm text-muted">
                    <li><a href="index.php" class="transition hover:text-lime">Home</a></li>
                    <li><a href="repairs-servicing.php" class="transition hover:text-lime">Repairs &amp; servicing</a></li>
                    <li><a href="mobile-phones.php" class="transition hover:text-lime">Mobile phones</a></li>
                    <li><a href="wholesale-deals.php" class="transition hover:text-lime">Wholesale deals</a></li>
                    <li><a href="about-us.php" class="transition hover:text-lime">About us</a></li>
                    <li><a href="contact.php" class="transition hover:text-lime">Contact us</a></li>
                    <li><a href="privacy-policy.php" class="transition hover:text-lime">Privacy policy</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.2em] text-cream">Flagship shop</h2>
                <ul class="mt-5 space-y-4 text-sm text-muted">
                    <li class="flex gap-3">
                        <?= icon('pin', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                        <a href="<?= e(map_link($flagship['address'])) ?>" target="_blank" rel="noopener" class="transition hover:text-cream"><?= e($flagship['address']) ?></a>
                    </li>
                    <li class="flex gap-3">
                        <?= icon('call', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                        <a href="<?= e(tel_href($flagship['phone'])) ?>" class="transition hover:text-cream"><?= e($flagship['phone']) ?></a>
                    </li>
                    <li class="flex gap-3">
                        <?= icon('mail', 'mt-0.5 h-4 w-4 shrink-0 text-lime') ?>
                        <a href="mailto:<?= e($flagship['email']) ?>" class="transition hover:text-cream"><?= e($flagship['email']) ?></a>
                    </li>
                    <?php foreach ($flagship['hours'] as $slot): ?>
                        <li class="flex justify-between gap-4 border-t border-line/70 pt-3 text-xs">
                            <span><?= e($slot[0]) ?></span>
                            <span class="text-cream"><?= e($slot[1]) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="border-t border-line/70 pt-3 text-xs">Easter Sunday: Closed</li>
                </ul>
            </div>
        </div>

        <div class="mt-14 select-none overflow-hidden" aria-hidden="true">
            <p class="whitespace-nowrap text-center font-extrabold leading-[0.8] tracking-tightest text-white/[0.045] text-[19vw] md:text-[15rem]">
                MRPHONE<span class="text-lime/20">.</span>
            </p>
        </div>

        <div class="mt-6 flex flex-col gap-4 border-t border-line pt-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= current_year() ?> <?= e($site['legal_name']) ?>. All rights reserved.</p>
            <p class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <span>Vape products sold to over 18s only.</span>
                <a href="privacy-policy.php" class="transition hover:text-cream">Privacy</a>
                <a href="contact.php" class="transition hover:text-cream">Contact</a>
            </p>
        </div>
    </div>
</footer>

<div class="fixed inset-x-0 bottom-0 z-40 border-t border-line/80 bg-ink/90 px-4 py-3 backdrop-blur-xl md:hidden" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom));">
    <div class="flex items-center gap-3">
        <a href="<?= e(whatsapp_href()) ?>" target="_blank" rel="noopener" class="btn btn-ghost flex-1 justify-center"><?= icon('whatsapp', 'h-4 w-4') ?> Chat</a>
        <a href="contact.php" class="btn btn-primary flex-[1.4] justify-center">Book a repair</a>
    </div>
</div>
<div class="h-16 md:hidden"></div>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
