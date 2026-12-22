<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/layout.php';

if (!empty($_SESSION['admin_id'])) {
    redirect(app_url('admin/index.php'));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = db()->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            redirect(app_url('admin/index.php'));
        }
        // Same message for wrong user or wrong password.
        usleep(400000);
        $error = 'Incorrect username or password.';
    }
}

page_start('Admin login', '', 'centered');
?>
<div class="centered-page">
    <div class="wrap">
        <div class="card">
            <header class="hero">
                <p class="arabic bismillah" style="font-size:24px">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
                <h1 style="margin:0;font-size:32px">Admin login</h1>
            </header>
            <div class="ticket-body" style="text-align:left">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post" autocomplete="on">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <label class="field"><span>Username</span>
                        <input type="text" name="username" required autofocus autocomplete="username">
                    </label>
                    <label class="field"><span>Password</span>
                        <input type="password" name="password" required autocomplete="current-password">
                    </label>
                    <button class="btn btn-primary" type="submit" style="width:100%">Log in</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php page_end(); ?>
