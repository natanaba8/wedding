<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('wedding_sess');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Language: ?lang=am or ?lang=en is remembered for a year in a cookie.
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'am'], true)) {
    setcookie('lang', (string)$_GET['lang'], [
        'expires'  => time() + 31536000,
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
    $_COOKIE['lang'] = (string)$_GET['lang'];
}

require_once __DIR__ . '/i18n.php';

/* ---------------------------------------------------------
 * Database (SQLite through PDO - no database server needed)
 * ------------------------------------------------------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');
    init_schema($pdo);
    return $pdo;
}

function init_schema(PDO $pdo): void
{
    $pdo->exec('CREATE TABLE IF NOT EXISTS settings (
        key   TEXT PRIMARY KEY,
        value TEXT NOT NULL DEFAULT \'\'
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS guests (
        id              INTEGER PRIMARY KEY AUTOINCREMENT,
        name            TEXT    NOT NULL,
        phone           TEXT    NOT NULL UNIQUE,
        address         TEXT    NOT NULL DEFAULT \'\',
        token           TEXT    NOT NULL UNIQUE,
        created_at      TEXT    NOT NULL,
        downloaded_at   TEXT    NULL,
        scan_count      INTEGER NOT NULL DEFAULT 0,
        last_scanned_at TEXT    NULL,
        checked_in      INTEGER NOT NULL DEFAULT 0
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS admins (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        username      TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL
    )');

    // Upgrade databases created by the first version (add new columns if missing).
    $columns = array_column($pdo->query('PRAGMA table_info(guests)')->fetchAll(), 'name');
    if (!in_array('address', $columns, true)) {
        $pdo->exec('ALTER TABLE guests ADD COLUMN address TEXT NOT NULL DEFAULT \'\'');
    }
    if (!in_array('downloaded_at', $columns, true)) {
        $pdo->exec('ALTER TABLE guests ADD COLUMN downloaded_at TEXT NULL');
    }
    if (!in_array('companions', $columns, true)) {
        // Names of the other people attending with the guest, one per line.
        $pdo->exec('ALTER TABLE guests ADD COLUMN companions TEXT NOT NULL DEFAULT \'\'');
    }

    // Insert default settings only where they do not exist yet.
    $stmt = $pdo->prepare('INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)');
    foreach (default_settings() as $key => $value) {
        $stmt->execute([$key, $value]);
    }

    // Create the first admin account if there is none.
    if ((int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $stmt->execute([
            ADMIN_DEFAULT_USERNAME,
            password_hash(ADMIN_DEFAULT_PASSWORD, PASSWORD_DEFAULT),
        ]);
    }
}

/* ---------------------------------------------------------
 * Settings (couple names, date, venue, limits ...)
 * ------------------------------------------------------- */
function default_settings(): array
{
    return [
        // Couple and wedding (English)
        'groom_name'         => 'Groom Name',
        'bride_name'         => 'Bride Name',
        'wedding_datetime'   => '2027-06-12 16:00',
        'hijri_date'         => '',
        'hosts_line'         => 'With the blessings of Allah, and together with our families',
        'invitation_message' => "Your presence and your prayers will complete our joy. Insha'Allah, it would be an honour to have you with us on our special day.",
        'venue_name'         => 'Venue Name',
        'venue_address'      => 'Venue address, City, Country',
        'map_url'            => '',
        'reception_note'     => 'Reception and dinner to follow',
        'dress_code'         => 'Modest attire, please',
        'contact_phone'      => '',

        // Couple and wedding (Amharic) - placeholders, edit in Admin > Wedding settings
        'groom_name_am'         => '',
        'bride_name_am'         => '',
        'hosts_line_am'         => '',
        'invitation_message_am' => '',
        'venue_name_am'         => '',
        'venue_address_am'      => '',
        'reception_note_am'     => '',
        'dress_code_am'         => '',

        // RSVP and link limits
        'rsvp_open'       => '1',
        'invite_key'      => bin2hex(random_bytes(8)),
        'max_viewers'     => '0',   // 0 = no limit. Max people who can open the link.
        'max_rsvps'       => '0',   // 0 = no limit. Max people who can register.
        'link_expires_at' => '',    // '' = never. Format: Y-m-d H:i
        'link_views'      => '0',   // counter, managed automatically
    ];
}

function settings_all(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT key, value FROM settings') as $row) {
            $cache[$row['key']] = $row['value'];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    return settings_all()[$key] ?? $default;
}

function save_settings(array $values): void
{
    $stmt = db()->prepare(
        'INSERT INTO settings (key, value) VALUES (?, ?)
         ON CONFLICT(key) DO UPDATE SET value = excluded.value'
    );
    foreach ($values as $key => $value) {
        $stmt->execute([$key, (string)$value]);
    }
}

function wedding_datetime(): ?DateTimeImmutable
{
    try {
        return new DateTimeImmutable(setting('wedding_datetime'));
    } catch (Exception $e) {
        return null;
    }
}

/* ---------------------------------------------------------
 * Invitation link: access, viewer limit and expiry
 * ------------------------------------------------------- */
function rsvp_count(): int
{
    return (int)db()->query('SELECT COUNT(*) FROM guests')->fetchColumn();
}

/** True if the key in the URL is the current invitation key. */
function invite_key_matches(string $key): bool
{
    return $key !== '' && hash_equals(setting('invite_key'), $key);
}

/** True if this browser session was admitted with the current invitation key. */
function invite_session_valid(): bool
{
    return !empty($_SESSION['invite_ok'])
        && isset($_SESSION['invite_key_ver'])
        && hash_equals(setting('invite_key'), (string)$_SESSION['invite_key_ver']);
}

/**
 * Why the link is closed for everyone: 'expired', 'full' (RSVP limit reached)
 * or null when the link is still open.
 */
function invite_closed_reason(): ?string
{
    $expires = setting('link_expires_at');
    if ($expires !== '' && date('Y-m-d H:i') > $expires) {
        return 'expired';
    }
    $maxRsvps = (int)setting('max_rsvps', '0');
    if ($maxRsvps > 0 && rsvp_count() >= $maxRsvps) {
        return 'full';
    }
    return null;
}

/**
 * Counts one new viewer. Returns false if the viewer limit is already reached.
 * The check and the increment happen in one SQL statement, so two people
 * cannot both take the last place.
 */
function admit_viewer(): bool
{
    $max  = (int)setting('max_viewers', '0');
    $pdo  = db();
    if ($max <= 0) {
        $pdo->exec("UPDATE settings SET value = CAST(value AS INTEGER) + 1 WHERE key = 'link_views'");
        return true;
    }
    $stmt = $pdo->prepare(
        "UPDATE settings SET value = CAST(value AS INTEGER) + 1
          WHERE key = 'link_views' AND CAST(value AS INTEGER) < ?"
    );
    $stmt->execute([$max]);
    return $stmt->rowCount() === 1;
}

/* ---------------------------------------------------------
 * Small helpers
 * ------------------------------------------------------- */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function random_token(): string
{
    return bin2hex(random_bytes(16));
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function json_response(int $code, array $data): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Project root URL, e.g. https://example.com/wedding (works from root, admin/ and api/). */
function app_base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443;
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir  = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (in_array(basename($dir), ['admin', 'api'], true)) {
        // dirname() returns backslashes on Windows, so normalise again
        $dir = str_replace('\\', '/', dirname($dir));
    }
    return ($https ? 'https' : 'http') . '://' . $host . rtrim($dir, '/');
}

function app_url(string $path = ''): string
{
    return app_base_url() . '/' . ltrim($path, '/');
}

/**
 * Phone number: digits only, with an optional leading "+" for the country code.
 * Returns the digits (8-15), or null if anything else is in it (letters, spaces, symbols).
 */
function normalize_phone(string $raw): ?string
{
    $p = trim($raw);
    if (str_starts_with($p, '+')) {
        $p = substr($p, 1);
    } elseif (str_starts_with($p, '00')) {
        $p = substr($p, 2);
    }
    return preg_match('/^\d{8,15}$/', $p) ? $p : null;
}

function flash_set(string $message, string $type = 'ok'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function flash_get(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------------------------------------------------------
 * Admin authentication
 * ------------------------------------------------------- */
function admin_require(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect(app_url('admin/login.php'));
    }
}
