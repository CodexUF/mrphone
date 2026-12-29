<?php
declare(strict_types=1);

/**
 * MrPhone — site configuration and content.
 *
 * Everything a shop owner is likely to change (phone numbers, addresses,
 * opening hours, services, reviews, FAQs) lives here so the templates
 * stay clean. Store details power the header dropdown, store locator and
 * each individual store page.
 */

session_start();

$site = [
    'name'        => 'MrPhone',
    'legal_name'  => 'MrPhone',
    'tagline'     => 'Repair, recycle, buy & sell all tech devices.',
    'phone'       => '020 3355 6090',
    'phone_href'  => '+442033556090',
    'email'       => 'Mpreading@mrphone.co.uk',
    'address'     => '523 Oxford Road, Reading, RG30 1HF',
    'maps_url'    => 'https://www.google.com/maps/search/?api=1&query=523+Oxford+Road+Reading+RG30+1HF',
    'map_embed'   => 'https://maps.google.com/maps?q=523%20Oxford%20Road%20Reading%20RG30%201HF&t=&z=15&ie=UTF8&iwloc=&output=embed',
    'city'        => 'Reading',
    'whatsapp'    => 'https://wa.me/447470748252',
    'founded'     => 2012,
    'review_score' => '4.9',
    'review_count' => '600',
    'warranty'    => '12-month',
];

$stores = [
    [
        'slug'    => 'reading',
        'name'    => 'MrPhone Reading',
        'label'   => 'Reading',
        'area'    => 'Berkshire',
        'phone'   => '020 3355 6090',
        'email'   => 'Mpreading@mrphone.co.uk',
        'address' => '523 Oxford Road, Reading, RG30 1HF',
        'hours'   => [['Mon – Sat', '09:00 – 18:00'], ['Sunday', '10:00 – 17:00']],
        'images'  => ['assets/imgs/OxfordRoadReading-1.jpeg', 'assets/imgs/OxfordRoadReading-2.jpeg'],
    ],
    [
        'slug'    => 'union-street',
        'name'    => 'MrPhone Union Street',
        'label'   => 'Union Street',
        'area'    => 'Reading',
        'phone'   => '07400 117777',
        'email'   => 'Mpunionstreet@mrphone.co.uk',
        'address' => '22 Union Street, Reading, RG1 1EU',
        'hours'   => [['Mon – Sat', '09:00 – 19:00'], ['Sunday', '10:00 – 17:00']],
    ],
    [
        'slug'    => 'neasden',
        'name'    => 'MrPhone Neasden',
        'label'   => 'Neasden',
        'area'    => 'London',
        'phone'   => '020 4568 5952',
        'email'   => 'mpneasden@mrphone.co.uk',
        'address' => '201 High Road, London, NW10 2SB',
        'hours'   => [['Mon – Sat', '09:00 – 19:00'], ['Sunday', '10:00 – 17:00']],
        'images'  => ['assets/imgs/NeasdenShop-1.jpeg', 'assets/imgs/NeasdenShop-2.jpeg'],
    ],
    [
        'slug'    => 'east-grinstead',
        'name'    => 'MrPhone East Grinstead',
        'label'   => 'East Grinstead',
        'area'    => 'West Sussex',
        'phone'   => '07488 416151',
        'email'   => '',
        'address' => '17 Queens Walk, East Grinstead, RH19 4DW',
        'hours'   => [['Mon – Sat', '09:00 – 18:00'], ['Sunday', '10:00 – 17:00']],
    ],
    [
        'slug'    => 'watford',
        'name'    => 'MrPhone Watford',
        'label'   => 'Watford',
        'area'    => 'Hertfordshire',
        'phone'   => '07405 869111',
        'email'   => 'Mpwatford@mrphone.co.uk',
        'address' => '217 St Albans Road, Watford, WD24 5BH',
        'hours'   => [['Mon – Sat', '09:00 – 19:00'], ['Sunday', '10:00 – 17:00']],
        'images'  => ['assets/imgs/Watford-1.jpeg', 'assets/imgs/Watford-2.jpeg'],
    ],
    [
        'slug'    => 'abingdon',
        'name'    => 'MrPhone Abingdon',
        'label'   => 'Abingdon',
        'area'    => 'Oxfordshire',
        'phone'   => '01235 634649',
        'email'   => 'Mpabingdon@mrphone.co.uk',
        'address' => '4 The Square, Abingdon, OX14 5AR',
        'hours'   => [['Mon – Sat', '09:30 – 18:00'], ['Sunday', '10:00 – 16:00']],
        'images'  => ['assets/imgs/AbingdonShop-1.jpeg', 'assets/imgs/AbingdonShop-2.jpeg'],
    ],
    [
        'slug'    => 'rickmansworth',
        'name'    => 'MrPhone Rickmansworth',
        'label'   => 'Rickmansworth',
        'area'    => 'Hertfordshire',
        'phone'   => '01923 946464',
        'email'   => 'MpRickmansworth@mrphone.co.uk',
        'address' => '106 High Street, Rickmansworth, WD3 1AQ',
        'hours'   => [['Mon – Sat', '09:00 – 18:00'], ['Sunday', '10:00 – 16:00']],
        'images'  => ['assets/imgs/Rickmansworth-1.jpeg', 'assets/imgs/Rickmansworth-2.jpeg', 'assets/imgs/Rickmansworth-3.jpeg'],
    ],
    [
        'slug'    => 'food-wine',
        'name'    => 'MrPhone Food & Wine',
        'label'   => 'Food & Wine',
        'area'    => 'Isleworth',
        'phone'   => '020 3518 0212',
        'email'   => 'Mpfoodandwine@mrphone.co.uk',
        'address' => '420A London Road, Isleworth, TW7 5AD',
        'hours'   => [['Mon – Thu', '08:00 – 22:00'], ['Fri – Sat', '08:00 – 23:00'], ['Sunday', '09:00 – 21:00']],
    ],
];

$nav = [
    ['label' => 'Home', 'href' => 'index.php', 'key' => 'home'],
    ['label' => 'Repair ', 'href' => 'repairs-servicing.php', 'key' => 'repairs'],
    ['label' => 'Sale and Purchase', 'href' => 'mobile-phones.php', 'key' => 'phones'],
    ['label' => 'About us', 'href' => 'about-us.php', 'key' => 'about'],
];

$brands = ['Apple', 'Samsung', 'Google Pixel', 'OnePlus', 'MacBook', 'Dell', 'Sony', 'Honor', 'Xiaomi'];

$storeServices = [
    ['icon' => 'phone', 'title' => 'Mobile phone repair', 'copy' => 'Screens, batteries, charging ports and board-level faults for every major brand.'],
    ['icon' => 'laptop', 'title' => 'Laptop repair', 'copy' => 'Diagnostics, keyboards, screens, SSD and RAM upgrades for all makes.'],
    ['icon' => 'apple', 'title' => 'iPhone repair', 'copy' => 'Genuine-grade screens, batteries and rear glass, usually while you wait.'],
    ['icon' => 'monitor', 'title' => 'MacBook repair', 'copy' => 'Displays, batteries, logic board work and macOS recovery by experienced hands.'],
    ['icon' => 'tablet', 'title' => 'Tablet repair', 'copy' => 'Cracked glass, touch faults, charging issues and battery replacement.'],
    ['icon' => 'keyboard', 'title' => 'Keyboard repair', 'copy' => 'Sticky keys, spills and replacement keyboards for laptops and desktops.'],
    ['icon' => 'settings', 'title' => 'Software troubleshooting', 'copy' => 'OS reinstallation, virus removal, unlocking and data transfer.'],
];

$commonIssues = [
    ['icon' => 'screen', 'title' => 'Screen replacement', 'copy' => 'Cracked or damaged screens replaced with high-quality parts to restore clear display and touch.'],
    ['icon' => 'battery', 'title' => 'Battery replacement', 'copy' => 'Fast-draining or failing batteries swapped for reliable replacements.'],
    ['icon' => 'water', 'title' => 'Water damage repair', 'copy' => 'Careful diagnosis and treatment of components affected by liquid.'],
    ['icon' => 'plug', 'title' => 'Charging port repair', 'copy' => 'Loose or damaged ports repaired or replaced so your device charges reliably.'],
    ['icon' => 'wrench', 'title' => 'Hardware faults', 'copy' => 'Overheating, faulty components and intermittent faults traced and fixed.'],
    ['icon' => 'cpu', 'title' => 'Software issues', 'copy' => 'System crashes, slow performance, updates and data recovery handled properly.'],
];

/** Keyed by a slug used to pick the inline SVG icon in the template. */
$services = [
    [
        'slug'  => 'mobile',
        'icon'  => 'phone',
        'title' => 'Mobile repair',
        'copy'  => 'Cracked screens, battery replacements, charging and camera issues — fixed fast with genuine parts.',
        'tags'  => ['Screen & battery replacement', 'Charging and camera fixes'],
        'span'  => 'lg:col-span-4',
        'accent' => true,
    ],
    [
        'slug'  => 'laptop',
        'icon'  => 'laptop',
        'title' => 'Laptop repair',
        'copy'  => 'Displays, batteries, keyboards, hinges and cooling or fan service for every make and model.',
        'tags'  => ['Screen, battery & keyboard', 'Cooling and fan service'],
        'span'  => 'lg:col-span-2',
        'accent' => false,
    ],
    [
        'slug'  => 'tablet',
        'icon'  => 'tablet',
        'title' => 'Tablet repair',
        'copy'  => 'Glass and digitizer replacements, power and charging ports, and display issues of every kind.',
        'tags'  => ['Glass & digitizer replacement', 'Power and charging ports'],
        'span'  => 'lg:col-span-2',
        'accent' => false,
    ],
    [
        'slug'  => 'software',
        'icon'  => 'settings',
        'title' => 'Software solutions',
        'copy'  => 'OS troubleshooting, data and backup help, and performance tuning that makes your device feel new.',
        'tags'  => ['OS troubleshooting & data help', 'Performance tuning'],
        'span'  => 'lg:col-span-4',
        'accent' => true,
    ],
];

$process = [
    [
        'step'  => '01',
        'title' => 'Tell us what\'s wrong',
        'copy'  => 'Call, message or walk in. A quick chat is usually enough to narrow down the fault.',
    ],
    [
        'step'  => '02',
        'title' => 'Free, honest diagnosis',
        'copy'  => 'We inspect the device and quote before any work starts. No surprises on the bill.',
    ],
    [
        'step'  => '03',
        'title' => 'Repaired with care',
        'copy'  => 'Most screen and battery jobs are finished within 30–60 minutes.',
    ],
    [
        'step'  => '04',
        'title' => 'Tested & guaranteed',
        'copy'  => 'Every repair leaves fully tested with a 12-month workmanship warranty.',
    ],
];

$promises = [
    ['title' => 'Our vision', 'copy' => 'To be the most trusted independent tech repair and retail brand in every community we serve.'],
    ['title' => 'Our values', 'copy' => 'Honesty, reliability and real care for every customer who walks through our door.'],
    ['title' => 'Our promise', 'copy' => 'Genuine parts, clear prices and support that answers when you need it most.'],
];

$stats = [
    ['value' => 165489, 'suffix' => '+', 'label' => 'Devices repaired'],
    ['value' => 769, 'suffix' => 'K+', 'label' => 'Happy customers'],
    ['value' => 254, 'suffix' => '+', 'label' => 'Parts in stock'],
    ['value' => 578, 'suffix' => '+', 'label' => 'Service centers'],
];

$shopCategories = [
    ['title' => 'Phones & tablets', 'copy' => 'New and refurbished handsets from every major brand.', 'icon' => 'phone'],
    ['title' => 'Vapes & e-liquids', 'copy' => 'A premium, carefully chosen range for adult customers.', 'icon' => 'vape'],
    ['title' => 'Audio & wearables', 'copy' => 'Earbuds, headphones, smartwatches and speakers.', 'icon' => 'audio'],
    ['title' => 'Accessories', 'copy' => 'Cases, chargers, cables, power banks and screen protection.', 'icon' => 'bag'],
];

$testimonials = [
    [
        'quote'  => 'My iPhone screen was shattered and I thought it was gone. MrPhone fixed it in under 30 minutes — the quality is amazing and it feels brand new. Truly the best repair service in town.',
        'title'  => 'The fastest tech repair around',
        'name'   => 'James Anderson',
        'initials' => 'JA',
        'place'  => 'Reading, UK',
        'label'  => 'Verified customer',
        'rating' => 5,
    ],
    [
        'quote'  => 'I brought my MacBook in with a complicated software issue. They fixed it quickly and the price was more than fair. It\'s hard to find a tech shop you can actually trust — this is the one.',
        'title'  => 'Honest and professional',
        'name'   => 'Sarah Mitchell',
        'initials' => 'SM',
        'place'  => 'London, UK',
        'label'  => 'Verified customer',
        'rating' => 5,
    ],
    [
        'quote'  => 'Cracked the screen on my tablet and they had the part in stock. Clear price up front, no hidden charges, and it was ready the same afternoon. Highly recommended.',
        'title'  => 'Clear price, same-day fix',
        'name'   => 'David Miller',
        'initials' => 'DM',
        'place'  => 'Abingdon, UK',
        'label'  => 'Verified customer',
        'rating' => 5,
    ],
];

$faqs = [
    [
        'q' => 'How long does a phone screen repair take?',
        'a' => 'Most popular iPhone, Samsung and Pixel screens are in stock and fitted in 30–60 minutes. We will confirm the exact timing — and price — before we start.',
    ],
    [
        'q' => 'Do you use genuine parts?',
        'a' => 'We use genuine or premium-grade parts depending on the model and your budget, and we always tell you which one you are getting. Every repair carries a 12-month workmanship warranty.',
    ],
    [
        'q' => 'Can you recover data from a phone that won\'t turn on?',
        'a' => 'Often, yes. Bring the device in for a free assessment and we will explain what is recoverable before any work is carried out.',
    ],
    [
        'q' => 'Do you buy or recycle old devices?',
        'a' => 'We do. We buy working phones, tablets and laptops, and responsibly recycle anything beyond repair, wiping all data securely first.',
    ],
    [
        'q' => 'Is there an age limit on vape products?',
        'a' => 'Yes. Vape products are sold in store to customers aged 18 or over, and we operate a strict challenge-25 policy on all age-restricted sales.',
    ],
];

$hours = [
    ['day' => 'Monday – Saturday', 'time' => '09:00 – 18:00'],
    ['day' => 'Sunday', 'time' => '10:00 – 17:00'],
    ['day' => 'Easter Sunday', 'time' => 'Closed'],
];

/* ------------------------------------------------------------------ */
/* Helpers                                                             */
/* ------------------------------------------------------------------ */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Cache-busting asset URL. */
function asset(string $path): string
{
    $file = __DIR__ . '/' . ltrim($path, '/');
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return $path . '?v=' . $version;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function current_year(): string
{
    return date('Y');
}

/** Formats a UK phone number for tel: links. */
function tel_href(string $number): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $number);
}

/** Public URL for a store page. */
function store_url(string $slug): string
{
    return 'store.php?store=' . rawurlencode($slug);
}

/** Look up a store by slug; returns null when unknown. */
function find_store(string $slug): ?array
{
    global $stores;

    foreach ($stores as $store) {
        if ($store['slug'] === $slug) {
            return $store;
        }
    }

    return null;
}

/** True when the current page matches one of the supplied nav keys. */
function page_is(string ...$keys): bool
{
    global $currentPage;

    return in_array($currentPage ?? '', $keys, true);
}

/** Builds a Google Maps embed URL for an address. */
function map_embed(string $address): string
{
    return 'https://maps.google.com/maps?q=' . rawurlencode($address) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
}

function map_link(string $address): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
}

function whatsapp_href(string $message = ''): string
{
    $number = '447470748252';
    return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}
