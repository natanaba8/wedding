<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/layout.php';
require __DIR__ . '/_layout.php';

admin_require();

// ---- Handle actions (POST + CSRF) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        flash_set('Your session expired. Please try again.', 'error');
        redirect(app_url('admin/index.php'));
    }

    $action = (string)($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);
    $pdo    = db();

    if ($action === 'toggle_checkin' && $id > 0) {
        $pdo->prepare('UPDATE guests SET checked_in = 1 - checked_in WHERE id = ?')->execute([$id]);
        flash_set('Check-in status updated.');
    } elseif ($action === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM guests WHERE id = ?')->execute([$id]);
        flash_set('Guest removed.');
    }
    redirect(app_url('admin/index.php') . (isset($_GET['q']) ? '?q=' . urlencode((string)$_GET['q']) : ''));
}

// ---- Data ----
$q   = trim((string)($_GET['q'] ?? ''));
$pdo = db();

$totals = $pdo->query(
    'SELECT COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN downloaded_at IS NOT NULL THEN 1 ELSE 0 END), 0) AS confirmed,
            COALESCE(SUM(checked_in), 0) AS checked,
            COALESCE(SUM(scan_count), 0) AS scans
       FROM guests'
)->fetch();

if ($q !== '') {
    $stmt = $pdo->prepare(
        'SELECT * FROM guests WHERE name LIKE ? OR phone LIKE ? OR companions LIKE ? ORDER BY created_at DESC'
    );
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query('SELECT * FROM guests ORDER BY created_at DESC');
}
$guests = $stmt->fetchAll();

$inviteUrl = app_url('index.php?key=' . setting('invite_key'));
$csrf      = csrf_token();

$closed    = invite_closed_reason();
$maxViews  = (int)setting('max_viewers', '0');
$maxRsvps  = (int)setting('max_rsvps', '0');
$views     = (int)setting('link_views', '0');
$expires   = setting('link_expires_at');

$statusLabel = match ($closed) {
    'expired' => 'Expired (date passed)',
    'full'    => 'Closed (RSVP limit reached)',
    default   => ($maxViews > 0 && $views >= $maxViews) ? 'Open (viewer limit reached, no new viewers)' : 'Open',
};

admin_start('Guests', 'dashboard');
?>
<h1>Guest list</h1>

<div class="stats">
    <div class="stat"><strong><?= (int)$totals['total'] ?><?= $maxRsvps > 0 ? ' / ' . $maxRsvps : '' ?></strong><span>RSVPs</span></div>
    <div class="stat"><strong><?= (int)$totals['confirmed'] ?></strong><span>Confirmed (pass downloaded)</span></div>
    <div class="stat"><strong><?= (int)$totals['checked'] ?></strong><span>Checked in</span></div>
    <div class="stat"><strong><?= (int)$totals['scans'] ?></strong><span>QR scans</span></div>
    <div class="stat"><strong><?= $views ?><?= $maxViews > 0 ? ' / ' . $maxViews : '' ?></strong><span>Link viewers</span></div>
</div>

<section class="panel">
    <h2>Invitation link</h2>
    <p class="meta-line">Status: <strong><?= e($statusLabel) ?></strong></p>
    <p class="meta-line">
        Viewer limit: <?= $maxViews > 0 ? $maxViews : 'none' ?> ·
        RSVP limit: <?= $maxRsvps > 0 ? $maxRsvps : 'none' ?> ·
        Expires: <?= $expires !== '' ? e($expires) : 'never' ?>
    </p>
    <div class="link-box" id="invite-link"><?= e($inviteUrl) ?></div>
    <div class="btn-row btn-row-left">
        <button class="btn btn-small btn-primary" type="button" data-copy="<?= e($inviteUrl) ?>">Copy link</button>
        <a class="btn btn-small btn-outline" href="<?= e($inviteUrl) ?>" target="_blank" rel="noopener">Open</a>
        <a class="btn btn-small btn-outline" href="<?= e(app_url('admin/settings.php')) ?>">Limits and settings</a>
    </div>
</section>

<section class="panel">
    <div class="toolbar">
        <h2 style="margin:0">Guests (<?= count($guests) ?>)</h2>
        <div class="toolbar-actions">
            <form method="get" action="" class="search-form">
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name or phone">
                <button class="btn btn-small btn-outline" type="submit">Search</button>
            </form>
            <a class="btn btn-small btn-primary" href="<?= e(app_url('admin/export.php')) ?>">Export CSV</a>
        </div>
    </div>

    <div class="table-scroll">
        <table class="guest-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Attending with</th>
                    <th>Registered</th>
                    <th>Pass</th>
                    <th>Check-in</th>
                    <th>Scans</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$guests): ?>
                <tr><td colspan="9" class="empty-cell">No guests yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($guests as $i => $g): ?>
                <tr>
                    <td data-label="#"><?= count($guests) - $i ?></td>
                    <td data-label="Name"><strong><?= e($g['name']) ?></strong></td>
                    <td data-label="Phone"><?= e('+' . $g['phone']) ?></td>
                    <td data-label="Attending with" class="wrap-cell"><?= $g['companions'] !== '' ? nl2br(e($g['companions'])) : '—' ?></td>
                    <td data-label="Registered"><?= e($g['created_at']) ?></td>
                    <td data-label="Pass">
                        <?php if (!empty($g['downloaded_at'])): ?>
                            <span class="pill pill-ok">Confirmed</span>
                        <?php else: ?>
                            <span class="pill pill-warn">Pending download</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Check-in">
                        <?php if ($g['checked_in']): ?>
                            <span class="pill pill-ok">Checked in</span>
                        <?php else: ?>
                            <span class="pill">Not yet</span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Scans"><?= (int)$g['scan_count'] ?></td>
                    <td data-label="Actions">
                        <div class="row-actions">
                            <a class="btn btn-small btn-outline" href="<?= e(app_url('ticket.php?t=' . $g['token'])) ?>" target="_blank" rel="noopener">Ticket</a>
                            <a class="btn btn-small btn-outline" href="<?= e(app_url('verify.php?t=' . $g['token'])) ?>" target="_blank" rel="noopener">Verify</a>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="toggle_checkin">
                                <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                                <button class="btn btn-small btn-light" type="submit">
                                    <?= $g['checked_in'] ? 'Undo check-in' : 'Mark checked in' ?>
                                </button>
                            </form>
                            <form method="post" class="inline-form" data-confirm="Remove <?= e($g['name']) ?> from the guest list?">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                                <button class="btn btn-small btn-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
admin_end('<script src="' . e(app_url('assets/js/app.js')) . '"></script>');
