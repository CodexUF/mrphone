<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'status';
$pageTitle = 'Repair status';
$pageDescription = 'Check the progress of your MrPhone repair. Enter your repair reference or phone number to see the latest status.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Repair status';
$heroTitle = 'Where is my repair?';
$heroAccent = 'Right here.';
$heroText = 'Enter the reference on your repair receipt or the phone number you booked with. We will show the latest update from the bench.';
$heroCta = 'Book a repair';
require __DIR__ . '/includes/page-hero.php';

$stages = ['Diagnosing', 'Awaiting parts', 'Repairing', 'Testing', 'Ready'];
?>

<section class="bg-surface py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="reveal lg:col-span-5">
                <div class="card p-7 sm:p-9">
                    <p class="eyebrow">Check progress</p>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-cream sm:text-3xl">Look up your repair</h2>
                    <p class="mt-3 text-sm leading-relaxed text-muted">
                        This is a front-end placeholder form. Connect it to your repair booking system or database next,
                        then show the matching status card on the right.
                    </p>

                    <form class="mt-7 grid gap-4" action="repair-status.php" method="get">
                        <div>
                            <label class="field-label" for="reference">Repair reference</label>
                            <input class="field" type="text" id="reference" name="reference" placeholder="e.g. MP-10482" autocomplete="off">
                        </div>
                        <div>
                            <label class="field-label" for="status-phone">Or phone number</label>
                            <input class="field" type="tel" id="status-phone" name="phone" placeholder="07700 900123" autocomplete="tel">
                        </div>
                        <button type="submit" class="btn btn-primary w-full py-3.5">Check status</button>
                    </form>

                    <p class="mt-5 text-xs text-muted">
                        Need to speak to someone? Call
                        <a href="<?= e(tel_href($site['phone'])) ?>" class="font-semibold text-cream underline decoration-lime decoration-2 underline-offset-4"><?= e($site['phone']) ?></a>.
                    </p>
                </div>
            </div>

            <div class="reveal lg:col-span-7" style="--delay:100ms">
                <div class="card h-full p-7 sm:p-9">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">Example repair</p>
                            <h2 class="mt-1 text-xl font-bold tracking-tight text-cream">iPhone 14 Pro · Screen replacement</h2>
                        </div>
                        <span class="chip border-lime bg-lime/15 text-cream">Reference MP-10482</span>
                    </div>

                    <ol class="mt-8 space-y-4">
                        <?php foreach ($stages as $i => $stage): ?>
                            <li class="flex items-center gap-4 rounded-xl border border-line p-4 <?= $i === 2 ? 'border-lime bg-lime/10' : '' ?>">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full <?= $i <= 2 ? 'bg-lime text-ink' : 'bg-surface text-muted' ?>">
                                    <?= $i < 2 ? icon('check', 'h-4 w-4', 2.8) : '<span class="text-xs font-bold">' . ($i + 1) . '</span>' ?>
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-cream"><?= e($stage) ?></p>
                                    <p class="mt-0.5 text-xs text-muted">
                                        <?php if ($i < 2): ?>Completed
                                        <?php elseif ($i === 2): ?>In progress — most screen fixes finish the same day
                                        <?php else: ?>Pending
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
