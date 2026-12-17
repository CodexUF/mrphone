<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'search';
$q = trim((string) ($_GET['q'] ?? ''));
$pageTitle = $q !== '' ? 'Search results for "' . $q . '"' : 'Search';
$pageDescription = 'Search MrPhone repairs, services, stores and products.';

require __DIR__ . '/includes/header.php';

$results = [];
if ($q !== '') {
    $needle = mb_strtolower($q);
    $match = static function (string $text) use ($needle): bool {
        return $needle !== '' && mb_stripos($text, $needle) !== false;
    };

    foreach ($services as $service) {
        if ($match($service['title'] . ' ' . $service['copy'] . ' ' . implode(' ', $service['tags']))) {
            $results[] = [
                'type' => 'Repair service',
                'title' => $service['title'],
                'copy' => $service['copy'],
                'href' => 'contact.php?service=' . rawurlencode($service['title']),
            ];
        }
    }

    foreach ($commonIssues as $issue) {
        if ($match($issue['title'] . ' ' . $issue['copy'])) {
            $results[] = [
                'type' => 'Common fault',
                'title' => $issue['title'],
                'copy' => $issue['copy'],
                'href' => 'repairs-servicing.php',
            ];
        }
    }

    foreach ($shopCategories as $category) {
        if ($match($category['title'] . ' ' . $category['copy'])) {
            $results[] = [
                'type' => 'Products store',
                'title' => $category['title'],
                'copy' => $category['copy'],
                'href' => 'mobile-phones.php',
            ];
        }
    }

    foreach ($stores as $store) {
        if ($match($store['name'] . ' ' . $store['area'] . ' ' . $store['address'])) {
            $results[] = [
                'type' => 'Store',
                'title' => $store['name'],
                'copy' => $store['address'],
                'href' => store_url($store['slug']),
            ];
        }
    }
}

$heroEyebrow = 'Search';
$heroTitle = $q !== '' ? 'Results for "' . $q . '"' : 'What are you looking for?';
$heroAccent = '';
$heroText = $q !== ''
    ? count($results) . ' result' . (count($results) === 1 ? '' : 's') . ' found. Search repairs, products or stores from the bar at the top.'
    : 'Use the search bar in the header to find a repair, a product or your nearest store.';
$heroCta = 'Book a repair';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="bg-surface py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <?php if ($q === ''): ?>
            <div class="flex flex-wrap gap-2">
                <?php foreach (['Screen repair', 'Battery', 'Laptop', 'Tablet', 'Charging port', 'Software'] as $suggestion): ?>
                    <a href="search.php?q=<?= rawurlencode($suggestion) ?>" class="chip border-line bg-paper px-3.5 py-2 text-xs text-cream transition hover:border-lime"><?= e($suggestion) ?></a>
                <?php endforeach; ?>
            </div>
        <?php elseif (!$results): ?>
            <div class="card p-8 text-center sm:p-12">
                <h2 class="text-2xl font-extrabold tracking-tight text-cream">No matches found</h2>
                <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                    Try a different word, or browse the repair shop and products store instead.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="repairs-servicing.php" class="btn btn-primary">Repair shop</a>
                    <a href="mobile-phones.php" class="btn btn-ghost">Products store</a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($results as $result): ?>
                    <a href="<?= e($result['href']) ?>" class="card group flex flex-col p-6">
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-lime-deep"><?= e($result['type']) ?></span>
                        <h2 class="mt-3 text-lg font-bold tracking-tight text-cream"><?= e($result['title']) ?></h2>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-muted"><?= e($result['copy']) ?></p>
                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-cream">
                            View <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
