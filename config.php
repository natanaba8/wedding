<?php
/*
 * ==========================================================
 *  WEDDING INVITATION - CONFIGURATION
 *  Edit the values below before you go live.
 * ==========================================================
 */

// Name shown in the browser tab and admin panel.
define('APP_NAME', 'Wedding Invitation');

// Timezone used for the countdown and the dates shown on the card.
// Examples: 'Asia/Kuala_Lumpur', 'Asia/Riyadh', 'Africa/Lagos', 'Europe/London'
define('APP_TIMEZONE', 'UTC');

// Username and password of the FIRST admin account.
// The account is created the first time the site runs. After you log in,
// change the password from Admin > Change password.
define('ADMIN_DEFAULT_USERNAME', 'weddingadmin');
define('ADMIN_DEFAULT_PASSWORD', 'F2PafRuoBGn8EsqfJCtA#7');

// SQLite database file (created automatically). Keep it outside the public
// web root if you can; the data/ folder is also blocked by .htaccess.
define('DB_PATH', __DIR__ . '/data/wedding.sqlite');

date_default_timezone_set(APP_TIMEZONE);
