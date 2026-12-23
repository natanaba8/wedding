<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/invitation.php';

$token = (string)($_GET['t'] ?? '');
$guest = null;
if (preg_match('/^[a-f0-9]{32}$/', $token)) {
    $stmt = db()->prepare('SELECT name, phone, token, companions, downloaded_at FROM guests WHERE token = ?');
    $stmt->execute([$token]);
    $guest = $stmt->fetch() ?: null;
}

if (!$guest) {
    render_notice('ticket_missing_title', 'ticket_missing_text', 404);
    exit;
}

$verifyUrl  = app_url('verify.php?t=' . $guest['token']);
$when       = wedding_datetime();
$confirmed  = !empty($guest['downloaded_at']);
$couple     = content('groom_name') . ' & ' . content('bride_name');

page_start(t('ticket_title'), '', 'ticket');
?>
<main class="wrap">
    <article class="card">
        <?php invitation_hero(); ?>

        <!-- Attendance status -->
        <div class="status-box <?= $confirmed ? 'status-ok' : 'status-pending' ?>" id="status-box" role="status">
            <span class="status-icon" aria-hidden="true"><?= $confirmed ? '✓' : '!' ?></span>
            <span id="status-text"><?= e(t($confirmed ? 'status_confirmed' : 'status_pending')) ?></span>
        </div>

        <!-- Entry pass: QR code and names, shown before the full text -->
        <section class="section pass-section" id="pass"
            data-token="<?= e($guest['token']) ?>"
            data-endpoint="<?= e(app_url('api/download.php')) ?>"
            data-guest="<?= e($guest['name']) ?>"
            data-phone="<?= e('+' . $guest['phone']) ?>"
            data-couple="<?= e($couple) ?>"
            data-date="<?= e($when ? fmt_datetime($when) : '') ?>"
            data-venue="<?= e(content('venue_name')) ?>">

            <h2 class="pass-title"><?= e(t('pass_section_title')) ?></h2>

            <div class="pass-ticket">
                <div id="qr-box" aria-label="<?= e(t('pass_section_title')) ?>">
                    <noscript><p class="meta"><?= e(t('no_js')) ?></p></noscript>
                </div>

                <!-- Caption: phone number and the single-use notice -->
                <div class="pass-caption">
                    <p class="pass-caption-phone">+<?= e($guest['phone']) ?></p>
                    <p class="pass-caption-am"><?= e(t('pass_one_am')) ?></p>
                    <p class="pass-caption-en"><?= e(t('pass_one_en')) ?></p>
                </div>

                <div class="pass-people">
                    <p class="pass-label"><?= e(t('pass_attending')) ?></p>
                    <ul class="pass-names">
                        <li class="pass-primary"><?= e($guest['name']) ?></li>
                    </ul>
                </div>
            </div>

            <p class="pass-note"><?= e(t('pass_note')) ?></p>

            <button class="btn btn-primary pass-download" type="button" id="download-pass">
                <?= e(t($confirmed ? 'download_again' : 'download_pass')) ?>
            </button>
        </section>

        <!-- Full invitation text -->
        <?php invitation_sections(); ?>
    </article>
</main>
<?php
page_end(
    i18n_script()
    . '<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>'
    . '<script>window.PASS_QR_TEXT = ' . json_encode($verifyUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';</script>'
    . '<script src="' . e(app_url('assets/js/app.js')) . '"></script>'
);
