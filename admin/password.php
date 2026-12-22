<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/layout.php';
require __DIR__ . '/_layout.php';

admin_require();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        flash_set('Your session expired. Please try again.', 'error');
        redirect(app_url('admin/password.php'));
    }

    $current = (string)($_POST['current'] ?? '');
    $new     = (string)($_POST['new'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    $pdo  = db();
    $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    $hash = (string)$stmt->fetchColumn();

    if (!password_verify($current, $hash)) {
        flash_set('Current password is incorrect.', 'error');
    } elseif (strlen($new) < 8) {
        flash_set('New password must be at least 8 characters.', 'error');
    } elseif ($new !== $confirm) {
        flash_set('The new passwords do not match.', 'error');
    } else {
        $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        session_regenerate_id(true);
        flash_set('Password changed successfully.');
    }
    redirect(app_url('admin/password.php'));
}

admin_start('Change password', 'password');
?>
<h1>Change password</h1>
<section class="panel" style="max-width:480px">
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label class="field"><span>Current password</span>
            <input type="password" name="current" required autocomplete="current-password"></label>
        <label class="field"><span>New password (min. 8 characters)</span>
            <input type="password" name="new" required minlength="8" autocomplete="new-password"></label>
        <label class="field"><span>Confirm new password</span>
            <input type="password" name="confirm" required minlength="8" autocomplete="new-password"></label>
        <button class="btn btn-primary" type="submit">Update password</button>
    </form>
</section>
<?php admin_end(); ?>
