<?php
declare(strict_types=1);

/** Admin page header with navigation. $active = nav key to highlight. */
function admin_start(string $title, string $active = ''): void
{
    page_start($title . ' · Admin', '', 'admin');
    $links = [
        'dashboard' => ['admin/index.php', 'Guests'],
        'settings'  => ['admin/settings.php', 'Wedding settings'],
        'password'  => ['admin/password.php', 'Change password'],
    ];
    ?>
    <header class="admin-top">
        <div class="inner">
            <strong>Wedding Admin</strong>
            <nav>
                <?php foreach ($links as $key => [$path, $label]): ?>
                    <a href="<?= e(app_url($path)) ?>" class="<?= $key === $active ? 'active' : '' ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
                <a href="<?= e(app_url('')) ?>" target="_blank" rel="noopener">View site ↗</a>
                <a href="<?= e(app_url('admin/logout.php')) ?>">Log out</a>
            </nav>
        </div>
    </header>
    <main class="admin-wrap">
        <?php render_flash(); ?>
    <?php
}

function admin_end(string $scripts = ''): void
{
    echo '</main>';
    page_end($scripts);
}
