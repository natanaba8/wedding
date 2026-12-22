<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['ok' => false, 'error' => t('err_method')]);
}

// The guest must have opened the private invitation link first.
if (!invite_session_valid()) {
    json_response(403, ['ok' => false, 'error' => t('err_open_link')]);
}

if (!csrf_valid($_POST['csrf'] ?? null)) {
    json_response(419, ['ok' => false, 'error' => t('err_session')]);
}

if (invite_closed_reason() !== null) {
    json_response(403, ['ok' => false, 'error' => t('err_link_closed')]);
}

if (setting('rsvp_open') !== '1') {
    json_response(403, ['ok' => false, 'error' => t('err_closed')]);
}

$name = trim(preg_replace('/\s+/u', ' ', (string)($_POST['name'] ?? '')) ?? '');
if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
    json_response(422, ['ok' => false, 'error' => t('err_name')]);
}

$phone = normalize_phone((string)($_POST['phone'] ?? ''));
if ($phone === null) {
    json_response(422, ['ok' => false, 'error' => t('err_phone')]);
}

// Other people attending with the guest: one name per line, optional, up to 10.
$companions = [];
foreach (preg_split('/\r\n|\r|\n/', (string)($_POST['companions'] ?? '')) ?: [] as $line) {
    $line = trim(preg_replace('/\s+/u', ' ', $line) ?? '');
    if ($line === '') {
        continue;
    }
    if (mb_strlen($line) < 2 || mb_strlen($line) > 80) {
        json_response(422, ['ok' => false, 'error' => t('err_companion')]);
    }
    $companions[] = $line;
}
if (count($companions) > 10) {
    json_response(422, ['ok' => false, 'error' => t('err_companion')]);
}
$companionsText = implode("\n", $companions);

$pdo = db();

// Same phone number = same guest. Return the existing ticket instead of duplicating.
$stmt = $pdo->prepare('SELECT token FROM guests WHERE phone = ?');
$stmt->execute([$phone]);
$existing = $stmt->fetchColumn();

if ($existing !== false) {
    json_response(200, [
        'ok'       => true,
        'already'  => true,
        'redirect' => app_url('ticket.php?t=' . $existing),
    ]);
}

$token = random_token();
$stmt  = $pdo->prepare(
    'INSERT INTO guests (name, phone, companions, token, created_at) VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$name, $phone, $companionsText, $token, date('Y-m-d H:i:s')]);

json_response(201, [
    'ok'       => true,
    'already'  => false,
    'redirect' => app_url('ticket.php?t=' . $token),
]);
