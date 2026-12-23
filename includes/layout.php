<?php
declare(strict_types=1);

/** Opens an HTML page. $extraHead is raw HTML for <head>. $bodyClass 'admin' hides the language switch. */
function page_start(string $title, string $extraHead = '', string $bodyClass = ''): void
{
    $isAdmin = $bodyClass === 'admin' || str_contains($bodyClass, 'admin');
    ?>
<!doctype html>
<html lang="<?= e(lang()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;500;600;700&family=Noto+Sans+Ethiopic:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/responsive.css')) ?>">
    <?= $extraHead ?>
</head>
<body class="<?= e($bodyClass) ?>">
    <?php if (!$isAdmin): ?>
    <nav class="lang-switch" aria-label="Language">
        <a href="<?= e(lang_switch_url()) ?>" lang="<?= lang() === 'am' ? 'en' : 'am' ?>">
            <?= lang() === 'am' ? 'English' : 'አማርኛ' ?>
        </a>
    </nav>
    <?php endif; ?>
    <?php
}

/** Closes the HTML page and loads scripts. */
function page_end(string $scripts = ''): void
{
    echo $scripts;
    ?>
</body>
</html>
    <?php
}

/** Script block: translated strings and the current language, for app.js. */
function i18n_script(): string
{
    $keys = [
        'please_wait', 'err_name', 'err_phone', 'err_companion', 'err_network', 'err_generic',
        'rsvp_button', 'download_pass', 'download_again', 'status_confirmed', 'pass_saved',
        'countdown_done', 'days', 'hours', 'minutes', 'seconds', 'pass_canvas_title',
        'pass_canvas_note', 'attending', 'pass_attending', 'wedding_of', 'pass_one_en', 'pass_one_am',
    ];
    $strings = [];
    foreach ($keys as $k) {
        $strings[$k] = t($k);
    }
    return '<script>window.I18N = '
        . json_encode(['lang' => lang(), 'strings' => $strings], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)
        . ';</script>';
}

/** Renders a flash message if one is waiting. */
function render_flash(): void
{
    $f = flash_get();
    if ($f) {
        $cls = $f['type'] === 'error' ? 'alert alert-error' : 'alert alert-ok';
        echo '<div class="' . $cls . '" role="status">' . e($f['message']) . '</div>';
    }
}

/** Islamic geometric ornament (inline SVG), used as a divider. */
function ornament(): string
{
    return '<svg class="ornament" viewBox="0 0 120 24" aria-hidden="true">'
        . '<path d="M0 12h44M76 12h44" stroke="currentColor" stroke-width="1"/>'
        . '<path d="M60 3l3.5 6.5L70 12l-6.5 2.5L60 21l-3.5-6.5L50 12l6.5-2.5z" fill="none" stroke="currentColor" stroke-width="1.2"/>'
        . '<circle cx="60" cy="12" r="2" fill="currentColor"/>'
        . '</svg>';
}

/** Centered notice page (private, expired, missing ticket). */
function render_notice(string $titleKey, string $textKey, int $status = 200): void
{
    http_response_code($status);
    page_start(t($titleKey));
    ?>
    <div class="centered-page">
        <div class="wrap">
            <div class="card ticket-body">
                <p class="arabic notice-bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
                <h1 class="notice-title"><?= e(t($titleKey)) ?></h1>
                <p><?= e(t($textKey)) ?></p>
            </div>
        </div>
    </div>
    <?php
    page_end();
}
