<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['ok' => false, 'error' => t('err_method')]);
}

// The guest's ticket token is the secret that identifies them.
$token = (string)($_POST['token'] ?? '');
if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
    json_response(422, ['ok' => false, 'error' => t('err_token')]);
}

// Record the first download only. Later downloads keep the original time.
$pdo = db();
$pdo->prepare(
    'UPDATE guests SET downloaded_at = COALESCE(downloaded_at, ?) WHERE token = ?'
)->execute([date('Y-m-d H:i:s'), $token]);

$stmt = $pdo->prepare('SELECT downloaded_at FROM guests WHERE token = ?');
$stmt->execute([$token]);
$downloadedAt = $stmt->fetchColumn();

if ($downloadedAt === false) {
    json_response(404, ['ok' => false, 'error' => t('err_token')]);
}

json_response(200, ['ok' => true, 'downloaded_at' => $downloadedAt]);
