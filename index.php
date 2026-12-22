<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/invitation.php';

/*
 * Access rules
 *  1. The page opens only with the secret link (?key=...).
 *  2. Each new browser counts as one viewer. Once max_viewers is reached, the
 *     link stops admitting new viewers.
 *  3. The link expires for everyone when the expiry date passes or when
 *     max_rsvps registrations have been reached.
 */
$key = (string)($_GET['key'] ?? '');

if (!invite_session_valid()) {
    if (!invite_key_matches($key)) {
        render_notice('private_title', 'private_text');
        exit;
    }
    if (invite_closed_reason() !== null || !admit_viewer()) {
        render_notice('expired_title', 'expired_text');
        exit;
    }
    $_SESSION['invite_ok'] = true;
    $_SESSION['invite_key_ver'] = setting('invite_key');
}

if (invite_closed_reason() !== null) {
    render_notice('expired_title', 'expired_text');
    exit;
}

$rsvpOpen = setting('rsvp_open') === '1';
$csrf     = csrf_token();
$endpoint = app_url('api/rsvp.php');

page_start(
    content('groom_name') . ' & ' . content('bride_name'),
    '<meta name="description" content="' . e(t('save_date')) . '">',
    'invitation'
);
?>
<main class="wrap">
    <article class="card">
        <?php invitation_hero(); ?>
        <?php invitation_sections(); ?>

        <!-- ============ RSVP ============ -->
        <section class="section rsvp-cta">
            <h2><?= e(t('rsvp_title')) ?></h2>
            <p><?= e(t('rsvp_text')) ?></p>
            <?php if ($rsvpOpen): ?>
                <button class="btn btn-primary" type="button" data-open-rsvp>
                    <?= e(t('rsvp_button')) ?>
                    <span class="arabic btn-arabic">· سَأَحْضُرُ إِنْ شَاءَ اللَّهُ</span>
                </button>
            <?php else: ?>
                <p class="rsvp-closed"><?= e(t('rsvp_closed')) ?></p>
            <?php endif; ?>
            <?php if (setting('contact_phone') !== ''): ?>
                <p class="meta"><?= e(t('questions')) ?> <?= e(setting('contact_phone')) ?></p>
            <?php endif; ?>
        </section>
    </article>
</main>

<?php if ($rsvpOpen): ?>
<!-- ============ RSVP MODAL ============ -->
<div class="modal" id="rsvp-modal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="rsvp-title">
        <button class="modal-close" type="button" data-close aria-label="<?= e(t('close')) ?>">&times;</button>
        <h2 id="rsvp-title"><?= e(t('modal_title')) ?></h2>
        <p class="arabic modal-arabic">إِنْ شَاءَ اللَّهُ</p>

        <form id="rsvp-form" action="<?= e($endpoint) ?>" method="post" novalidate>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <label class="field">
                <span><?= e(t('label_name')) ?></span>
                <input type="text" name="name" maxlength="80" required autocomplete="name">
            </label>
            <label class="field">
                <span><?= e(t('label_phone')) ?></span>
                <input type="tel" name="phone" maxlength="24" required inputmode="tel" autocomplete="tel" placeholder="+60 12 345 6789">
                <p class="hint"><?= e(t('hint_phone')) ?></p>
            </label>
            <label class="field">
                <span><?= e(t('label_companions')) ?></span>
                <textarea name="companions" maxlength="1000" rows="3" placeholder="Fatima Ahmed&#10;Yusuf Ali"></textarea>
                <p class="hint"><?= e(t('hint_companions')) ?></p>
            </label>
            <p class="form-error" role="alert" hidden></p>
            <button class="btn btn-primary btn-block" type="submit"><?= e(t('rsvp_button')) ?></button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php
page_end(
    i18n_script()
    . '<script src="' . e(app_url('assets/js/app.js')) . '"></script>'
);
