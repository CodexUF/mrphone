<?php
declare(strict_types=1);

/**
 * Handles repair, complaint and wholesale enquiries.
 * Responds with JSON for the fetch-powered forms, or redirects back with a
 * flash message when JavaScript is unavailable.
 */

require_once __DIR__ . '/config.php';

$wantsJson = isset($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'fetch';

$formType = (string) ($_POST['form_type'] ?? 'repair');
if (!in_array($formType, ['repair', 'complaint', 'wholesale'], true)) {
    $formType = 'repair';
}

$returnPages = [
    'repair' => 'contact.php',
    'complaint' => 'about-us.php#complaints',
    'wholesale' => 'wholesale-deals.php#wholesale-form',
];

/**
 * Send the response and stop.
 */
function respond(bool $ok, string $message, array $errors = []): void
{
    global $wantsJson, $formType, $returnPages;

    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($ok ? 200 : 422);
        echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => $errors]);
        exit;
    }

    $_SESSION['form_flash'] = ['ok' => $ok, 'message' => $message];
    header('Location: ' . ($returnPages[$formType] ?? 'contact.php'), true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Please submit the form from the website.');
}

/* ------------------------------------------------------------------
   Spam and abuse protection
   ------------------------------------------------------------------ */

$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    // Silently accept, but do nothing — bots get a success response.
    respond(true, 'Thanks — your request is in.');
}

$token = (string) ($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    respond(false, 'Your session expired. Please refresh the page and try again.');
}

$now = time();
$_SESSION['form_attempts'] = array_values(array_filter(
    (array) ($_SESSION['form_attempts'] ?? []),
    static fn (int $timestamp): bool => $timestamp > $now - 600
));

if (count($_SESSION['form_attempts']) >= 4) {
    respond(false, 'You\'ve sent a few requests already. Please call us on ' . $site['phone'] . ' and we\'ll help straight away.');
}
$_SESSION['form_attempts'][] = $now;

/* ------------------------------------------------------------------
   Collect and validate
   ------------------------------------------------------------------ */

$name = trim((string) ($_POST['name'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$consent = isset($_POST['consent']);
$isWholesale = $formType === 'wholesale';
$needsEmail = $isWholesale || $formType === 'complaint';

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
    $errors['name'] = 'Please enter your name.';
}

$digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
if ($isWholesale || $formType === 'repair') {
    if (strlen($digits) < 10 || strlen($digits) > 15) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
} elseif ($phone !== '' && (strlen($digits) < 10 || strlen($digits) > 15)) {
    $errors['phone'] = 'Please enter a valid phone number.';
}

if (($needsEmail || $email !== '') && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (!$consent) {
    $errors['consent'] = 'Please confirm we may contact you about this enquiry.';
}

$storeName = trim((string) ($_POST['store'] ?? ''));
$matchedStore = null;
if ($storeName !== '') {
    foreach ($stores as $candidate) {
        if ($candidate['name'] === $storeName) {
            $matchedStore = $candidate;
            break;
        }
    }
}

$safe = static function (string $value): string {
    return str_replace(["\r", "\n", '%0a', '%0d'], ' ', $value);
};

/* ---------- Repair enquiry ---------- */
if ($formType === 'repair') {
    $service = trim((string) ($_POST['service'] ?? ''));
    $device = trim((string) ($_POST['device'] ?? ''));
    $allowedServices = array_merge(array_column($services, 'title'), ['Something else']);

    if ($service === '' || !in_array($service, $allowedServices, true)) {
        $service = 'General enquiry';
    }
    if (mb_strlen($device) < 6 || mb_strlen($device) > 2000) {
        $errors['device'] = 'Please tell us a little about the device and the problem.';
    }

    if ($errors) {
        respond(false, 'Please check the highlighted fields and try again.', $errors);
    }

    $subject = sprintf('Repair request: %s — %s', $service, $name);
    $body = implode("\n", [
        'New repair enquiry from mrphone.co.uk',
        '--------------------------------',
        'Name:     ' . $name,
        'Phone:    ' . $phone,
        'Email:    ' . ($email !== '' ? $email : 'Not provided'),
        'Store:    ' . ($storeName !== '' ? $storeName : 'No preference'),
        'Service:  ' . $service,
        'Consent:  yes',
        '',
        'Device / problem:',
        $device,
        '',
        'Received: ' . date('D j M Y, H:i'),
        'IP:       ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'),
    ]);
    $logFields = [
        'type' => 'repair',
        'store' => $storeName,
        'service' => $service,
        'device' => $device,
    ];
    $successMessage = 'Thanks, ' . $name . '. Your request is with the workshop — we\'ll be in touch shortly to confirm.';
}

/* ---------- Complaint / general message ---------- */
if ($formType === 'complaint') {
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($storeName === '' || $matchedStore === null) {
        $errors['store'] = 'Please choose the store you are contacting.';
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
        $errors['message'] = 'Please tell us a little more about your complaint or advice.';
    }

    if ($errors) {
        respond(false, 'Please check the highlighted fields and try again.', $errors);
    }

    $subject = sprintf('Store feedback: %s — %s', $storeName, $name);
    $body = implode("\n", [
        'New complaint / advice from mrphone.co.uk',
        '--------------------------------',
        'Name:     ' . $name,
        'Email:    ' . $email,
        'Phone:    ' . ($phone !== '' ? $phone : 'Not provided'),
        'Store:    ' . $storeName,
        'Consent:  yes',
        '',
        'Message:',
        $message,
        '',
        'Received: ' . date('D j M Y, H:i'),
        'IP:       ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'),
    ]);
    $logFields = [
        'type' => 'complaint',
        'store' => $storeName,
        'message' => $message,
    ];
    $successMessage = 'Thanks, ' . $name . '. Your message is on its way to the ' . $storeName . ' team.';
}

/* ---------- Wholesale enquiry ---------- */
if ($isWholesale) {
    $business = trim((string) ($_POST['business'] ?? ''));
    $city = trim((string) ($_POST['city'] ?? ''));
    $quantity = trim((string) ($_POST['quantity'] ?? ''));
    $condition = trim((string) ($_POST['condition'] ?? ''));
    $brands = trim((string) ($_POST['brands'] ?? ''));
    $budget = trim((string) ($_POST['budget'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    $allowedProducts = ['Mobile phones', 'Laptops', 'Tablets', 'Smart watches', 'Accessories', 'Bulk repair parts'];
    $allowedConditions = ['Brand new', 'Refurbished', 'Used / good condition', 'Mixed'];
    $products = array_values(array_intersect(
        array_map(
            static fn ($value): string => is_string($value) ? trim($value) : '',
            (array) ($_POST['products'] ?? [])
        ),
        $allowedProducts
    ));

    if (count($products) === 0) {
        $errors['products'] = 'Please choose at least one product category.';
    }
    if ($city === '' || mb_strlen($city) > 80) {
        $errors['city'] = 'Please enter your city or location.';
    }
    if ($quantity === '' || mb_strlen($quantity) > 80) {
        $errors['quantity'] = 'Please tell us the quantity you need.';
    }
    if (!in_array($condition, $allowedConditions, true)) {
        $errors['condition'] = 'Please choose the condition you require.';
    }

    if ($errors) {
        respond(false, 'Please check the highlighted fields and try again.', $errors);
    }

    $subject = 'Wholesale enquiry — ' . ($business !== '' ? $business : $name);
    $body = implode("\n", [
        'New wholesale enquiry from mrphone.co.uk',
        '--------------------------------',
        'Name:       ' . $name,
        'Business:   ' . ($business !== '' ? $business : 'Not provided'),
        'Email:      ' . $email,
        'Phone:      ' . $phone,
        'City:       ' . $city,
        'Products:   ' . implode(', ', $products),
        'Condition:  ' . $condition,
        'Quantity:   ' . $quantity,
        'Brands:     ' . ($brands !== '' ? $brands : 'No preference'),
        'Budget:     ' . ($budget !== '' ? $budget : 'Not specified'),
        'Consent:    yes',
        '',
        'Message:',
        ($message !== '' ? $message : 'No additional message.'),
        '',
        'Received: ' . date('D j M Y, H:i'),
        'IP:       ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'),
    ]);
    $logFields = [
        'type' => 'wholesale',
        'business' => $business,
        'city' => $city,
        'products' => $products,
        'condition' => $condition,
        'quantity' => $quantity,
        'budget' => $budget,
        'message' => $message,
    ];
    $successMessage = 'Thanks, ' . $name . '. Your wholesale request is in — our trade team will come back with pricing within one working day.';
}

/* ------------------------------------------------------------------
   Deliver and log
   ------------------------------------------------------------------ */

$recipient = $matchedStore['email'] ?? '';
if ($recipient === '') {
    $recipient = $site['email'];
}

$subject = $safe($subject);
$replyTo = $email !== '' ? $safe($email) : 'no-reply@mrphone.co.uk';

$headers = [
    'From: MrPhone website <no-reply@mrphone.co.uk>',
    'Reply-To: ' . $replyTo,
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . phpversion(),
];

$mailSent = false;
try {
    $mailSent = mail($recipient, $subject, $body, implode("\r\n", $headers));
} catch (Throwable $e) {
    $mailSent = false;
}

/* Always keep a local copy so an enquiry is never lost if mail delivery
   is not configured on the host. */
$storageDir = __DIR__ . '/storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0775, true);
}

$written = false;
if (is_dir($storageDir) && is_writable($storageDir)) {
    $entry = '[' . date('Y-m-d H:i:s') . '] ' . json_encode(array_merge([
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'consent' => true,
        'mail_sent' => $mailSent,
        'recipient' => $recipient,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    ], $logFields), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;

    $written = (bool) @file_put_contents($storageDir . '/enquiries.log', $entry, FILE_APPEND | LOCK_EX);
}

if (!$mailSent && !$written) {
    respond(false, 'Our form is having a moment. Please call us on ' . $site['phone'] . ' — we\'ll get you sorted.');
}

if (!$mailSent) {
    error_log('MrPhone enquiry saved to storage/enquiries.log but mail() failed.');
}

respond(true, $successMessage);
