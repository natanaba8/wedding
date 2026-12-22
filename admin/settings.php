<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/layout.php';
require __DIR__ . '/_layout.php';

admin_require();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        flash_set('Your session expired. Please try again.', 'error');
        redirect(app_url('admin/settings.php'));
    }

    $action = (string)($_POST['action'] ?? '');

    if ($action === 'regenerate_key') {
        // A new link starts a new count and locks out everyone with the old link.
        save_settings(['invite_key' => bin2hex(random_bytes(8)), 'link_views' => '0']);
        flash_set('New invitation link created. The old link no longer works and the viewer count was reset.');
        redirect(app_url('admin/settings.php'));
    }

    if ($action === 'reset_views') {
        save_settings(['link_views' => '0']);
        flash_set('Viewer count reset to 0.');
        redirect(app_url('admin/settings.php'));
    }

    // ---- Save general settings ----
    $dateInput = trim((string)($_POST['wedding_datetime'] ?? ''));
    try {
        $dateValue = (new DateTimeImmutable(str_replace('T', ' ', $dateInput)))->format('Y-m-d H:i');
    } catch (Exception $e) {
        flash_set('Please enter a valid wedding date and time.', 'error');
        redirect(app_url('admin/settings.php'));
    }

    // ---- Link limits ----
    $maxViewers = max(0, (int)($_POST['max_viewers'] ?? 0));
    $maxRsvps   = max(0, (int)($_POST['max_rsvps'] ?? 0));

    $expiresRaw = trim((string)($_POST['link_expires_at'] ?? ''));
    $expiresAt  = '';
    if ($expiresRaw !== '') {
        try {
            $expiresAt = (new DateTimeImmutable(str_replace('T', ' ', $expiresRaw)))->format('Y-m-d H:i');
        } catch (Exception $e) {
            flash_set('Please enter a valid expiry date and time, or leave it empty.', 'error');
            redirect(app_url('admin/settings.php'));
        }
    }

    $text = static fn(string $k, int $max = 300): string
        => mb_substr(trim((string)($_POST[$k] ?? '')), 0, $max);

    save_settings([
        'groom_name'            => $text('groom_name', 60),
        'bride_name'            => $text('bride_name', 60),
        'groom_name_am'         => $text('groom_name_am', 60),
        'bride_name_am'         => $text('bride_name_am', 60),
        'wedding_datetime'      => $dateValue,
        'hijri_date'            => $text('hijri_date', 120),
        'hosts_line'            => $text('hosts_line', 200),
        'hosts_line_am'         => $text('hosts_line_am', 200),
        'invitation_message'    => $text('invitation_message', 800),
        'invitation_message_am' => $text('invitation_message_am', 800),
        'venue_name'            => $text('venue_name', 120),
        'venue_name_am'         => $text('venue_name_am', 120),
        'venue_address'         => $text('venue_address', 300),
        'venue_address_am'      => $text('venue_address_am', 300),
        'map_url'               => filter_var($text('map_url', 500), FILTER_VALIDATE_URL) ? $text('map_url', 500) : '',
        'reception_note'        => $text('reception_note', 200),
        'reception_note_am'     => $text('reception_note_am', 200),
        'dress_code'            => $text('dress_code', 120),
        'dress_code_am'         => $text('dress_code_am', 120),
        'contact_phone'         => $text('contact_phone', 40),
        'rsvp_open'             => isset($_POST['rsvp_open']) ? '1' : '0',
        'max_viewers'           => (string)$maxViewers,
        'max_rsvps'             => (string)$maxRsvps,
        'link_expires_at'       => $expiresAt,
    ]);

    flash_set('Settings saved.');
    redirect(app_url('admin/settings.php'));
}

$s        = settings_all();
$when     = wedding_datetime();
$dtLocal  = $when ? $when->format('Y-m-d\TH:i') : '';
$expLocal = $s['link_expires_at'] !== '' ? str_replace(' ', 'T', $s['link_expires_at']) : '';
$csrf     = csrf_token();
$inviteUrl = app_url('index.php?key=' . $s['invite_key']);

admin_start('Settings', 'settings');
?>
<h1>Wedding settings</h1>

<!-- ============ Link limits ============ -->
<section class="panel">
    <h2>Invitation link and limits</h2>
    <p class="meta-line">
        Viewers so far: <strong><?= (int)$s['link_views'] ?></strong>
        <?= (int)$s['max_viewers'] > 0 ? ' of ' . (int)$s['max_viewers'] : '' ?> ·
        RSVPs so far: <strong><?= rsvp_count() ?></strong>
        <?= (int)$s['max_rsvps'] > 0 ? ' of ' . (int)$s['max_rsvps'] : '' ?>
    </p>
    <div class="link-box"><?= e($inviteUrl) ?></div>
    <div class="btn-row btn-row-left">
        <form method="post" class="inline-form" data-confirm="Create a new link? The old link will stop working and the viewer count will reset.">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="regenerate_key">
            <button class="btn btn-small btn-outline" type="submit">Generate new link</button>
        </form>
        <form method="post" class="inline-form">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="reset_views">
            <button class="btn btn-small btn-outline" type="submit">Reset viewer count</button>
        </form>
    </div>
    <p class="hint">
        The link is closed for everyone when the expiry date passes or the RSVP limit is reached.
        Guests who already confirmed keep their personal ticket link.
    </p>
</section>

<form method="post" class="panel">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <h2>Access limits</h2>
    <div class="grid-3">
        <label class="field"><span>Max viewers (0 = no limit)</span>
            <input type="number" name="max_viewers" min="0" max="100000" value="<?= (int)$s['max_viewers'] ?>">
            <p class="hint">How many people can open the invitation. Each new browser counts as one viewer.</p></label>
        <label class="field"><span>Max RSVPs (0 = no limit)</span>
            <input type="number" name="max_rsvps" min="0" max="100000" value="<?= (int)$s['max_rsvps'] ?>">
            <p class="hint">When this many people have registered, the link expires.</p></label>
        <label class="field"><span>Link expires at (optional)</span>
            <input type="datetime-local" name="link_expires_at" value="<?= e($expLocal) ?>">
            <p class="hint">Leave empty for no expiry date.</p></label>
    </div>

    <h2 style="margin-top:20px">Couple (English)</h2>
    <div class="grid-2">
        <label class="field"><span>Groom name</span>
            <input type="text" name="groom_name" value="<?= e($s['groom_name']) ?>" maxlength="60" required></label>
        <label class="field"><span>Bride name</span>
            <input type="text" name="bride_name" value="<?= e($s['bride_name']) ?>" maxlength="60" required></label>
    </div>
    <label class="field"><span>Families line (under Bismillah)</span>
        <input type="text" name="hosts_line" value="<?= e($s['hosts_line']) ?>" maxlength="200"></label>
    <label class="field"><span>Invitation message</span>
        <textarea name="invitation_message" maxlength="800"><?= e($s['invitation_message']) ?></textarea></label>

    <h2 style="margin-top:20px">Couple (Amharic / አማርኛ)</h2>
    <p class="hint">Shown when a guest selects Amharic. Leave a field empty to show the English text instead.</p>
    <div class="grid-2">
        <label class="field"><span>Groom name (አማርኛ)</span>
            <input type="text" name="groom_name_am" value="<?= e($s['groom_name_am']) ?>" maxlength="60"></label>
        <label class="field"><span>Bride name (አማርኛ)</span>
            <input type="text" name="bride_name_am" value="<?= e($s['bride_name_am']) ?>" maxlength="60"></label>
    </div>
    <label class="field"><span>Families line (አማርኛ)</span>
        <input type="text" name="hosts_line_am" value="<?= e($s['hosts_line_am']) ?>" maxlength="200"></label>
    <label class="field"><span>Invitation message (አማርኛ)</span>
        <textarea name="invitation_message_am" maxlength="800"><?= e($s['invitation_message_am']) ?></textarea></label>

    <h2 style="margin-top:20px">Date and venue</h2>
    <div class="grid-2">
        <label class="field"><span>Wedding date and time</span>
            <input type="datetime-local" name="wedding_datetime" value="<?= e($dtLocal) ?>" required></label>
        <label class="field"><span>Hijri date (optional)</span>
            <input type="text" name="hijri_date" value="<?= e($s['hijri_date']) ?>" maxlength="120" placeholder="e.g. 12 Dhul-Hijjah 1448"></label>
    </div>
    <div class="grid-2">
        <label class="field"><span>Venue name</span>
            <input type="text" name="venue_name" value="<?= e($s['venue_name']) ?>" maxlength="120"></label>
        <label class="field"><span>Venue name (አማርኛ)</span>
            <input type="text" name="venue_name_am" value="<?= e($s['venue_name_am']) ?>" maxlength="120"></label>
    </div>
    <div class="grid-2">
        <label class="field"><span>Venue address</span>
            <input type="text" name="venue_address" value="<?= e($s['venue_address']) ?>" maxlength="300"></label>
        <label class="field"><span>Venue address (አማርኛ)</span>
            <input type="text" name="venue_address_am" value="<?= e($s['venue_address_am']) ?>" maxlength="300"></label>
    </div>
    <label class="field"><span>Map link (optional)</span>
        <input type="url" name="map_url" value="<?= e($s['map_url']) ?>" maxlength="500" placeholder="https://maps.google.com/...">
        <p class="hint">Leave empty to link to a Google Maps search of the address.</p></label>
    <div class="grid-2">
        <label class="field"><span>Reception note</span>
            <input type="text" name="reception_note" value="<?= e($s['reception_note']) ?>" maxlength="200"></label>
        <label class="field"><span>Reception note (አማርኛ)</span>
            <input type="text" name="reception_note_am" value="<?= e($s['reception_note_am']) ?>" maxlength="200"></label>
    </div>
    <div class="grid-2">
        <label class="field"><span>Dress code</span>
            <input type="text" name="dress_code" value="<?= e($s['dress_code']) ?>" maxlength="120"></label>
        <label class="field"><span>Dress code (አማርኛ)</span>
            <input type="text" name="dress_code_am" value="<?= e($s['dress_code_am']) ?>" maxlength="120"></label>
    </div>
    <label class="field"><span>Contact phone (optional)</span>
        <input type="text" name="contact_phone" value="<?= e($s['contact_phone']) ?>" maxlength="40"></label>

    <h2 style="margin-top:20px">RSVP</h2>
    <label class="checkbox-row">
        <input type="checkbox" name="rsvp_open" value="1" <?= $s['rsvp_open'] === '1' ? 'checked' : '' ?>>
        Accept RSVPs (guests can register)
    </label>

    <div class="btn-row btn-row-left" style="margin-top:22px">
        <button class="btn btn-primary" type="submit">Save settings</button>
    </div>
</form>
<?php admin_end('<script src="' . e(app_url('assets/js/app.js')) . '"></script>'); ?>
