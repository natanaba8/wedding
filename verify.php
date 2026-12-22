<?php
declare(strict_types=1);

/*
 * This page opens when the QR code is scanned.
 * It shows the wedding card, the guest's name and a status:
 *   VERIFIED      - the guest has downloaded their pass (attendance confirmed)
 *   NOT CONFIRMED - registered, but the pass was never downloaded
 *   NOT VERIFIED  - unknown code
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/invitation.php';

header('Cache-Control: no-store');

$token = (string)($_GET['t'] ?? '');
$guest = null;
if (preg_match('/^[a-f0-9]{32}$/', $token)) {
    $stmt = db()->prepare('SELECT id, name, companions, downloaded_at FROM guests WHERE token = ?');
    $stmt->execute([$token]);
    $guest = $stmt->fetch() ?: null;
}

if ($guest) {
    // Record the scan. The first scan also marks the guest as checked in.
    db()->prepare(
        'UPDATE guests
            SET scan_count = scan_count + 1,
                last_scanned_at = ?,
                checked_in = 1
          WHERE id = ?'
    )->execute([date('Y-m-d H:i:s'), $guest['id']]);
}

$when      = wedding_datetime();
$confirmed = $guest && !empty($guest['downloaded_at']);

page_start($confirmed ? t('verified') : t('not_verified'), '', 'verify');
?>
<main class="wrap">
    <article class="card">
        <?php invitation_hero(); ?>

        <?php if ($guest && $confirmed): ?>
            <div class="ticket-body">
                <p class="badge badge-ok verify-big"><span class="badge-check">✓</span> <?= e(t('verified')) ?></p>
                <h2 class="ticket-name verify-name"><?= e($guest['name']) ?></h2>
                <?php foreach (array_filter(array_map('trim', explode("\n", (string)$guest['companions']))) as $person): ?>
                    <p class="pass-name"><?= e($person) ?></p>
                <?php endforeach; ?>
                <p class="lead verify-sub"><?= e(t('verify_invited')) ?></p>
                <?php if ($when): ?>
                    <p class="meta"><?= e(fmt_datetime($when)) ?></p>
                <?php endif; ?>
                <p class="arabic welcome-arabic">أَهْلًا وَسَهْلًا بِكُمْ</p>
                <p class="meta"><?= e(t('verify_welcome')) ?></p>
            </div>

        <?php elseif ($guest): ?>
            <div class="ticket-body">
                <p class="badge badge-warn verify-big">! <?= e(t('not_verified')) ?></p>
                <h2 class="ticket-name verify-name"><?= e($guest['name']) ?></h2>
                <p><?= e(t('verify_pending')) ?></p>
            </div>

        <?php else: ?>
            <div class="ticket-body">
                <p class="badge badge-bad verify-big">✕ <?= e(t('not_verified')) ?></p>
                <h2 class="verify-invalid-title"><?= e(t('verify_invalid_title')) ?></h2>
                <p><?= e(t('verify_invalid_text')) ?></p>
            </div>
        <?php endif; ?>
    </article>
</main>
<?php page_end(); ?>
