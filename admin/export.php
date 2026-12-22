<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';

admin_require();

// CSV export of all guests. The BOM keeps Amharic and other Unicode names readable in Excel.
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="guests-' . date('Ymd-His') . '.csv"');
header('Cache-Control: no-store');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, [
    'ID', 'Name', 'Phone', 'Attending with (other names)', 'Registered', 'Pass downloaded (confirmed)',
    'Checked in', 'Scan count', 'Last scanned', 'Ticket link',
]);

$stmt = db()->query('SELECT * FROM guests ORDER BY created_at ASC');
foreach ($stmt as $g) {
    fputcsv($out, [
        $g['id'],
        $g['name'],
        '+' . $g['phone'],
        str_replace("\n", ', ', $g['companions']),
        $g['created_at'],
        $g['downloaded_at'] ?? 'No',
        $g['checked_in'] ? 'Yes' : 'No',
        $g['scan_count'],
        $g['last_scanned_at'] ?? '',
        app_url('ticket.php?t=' . $g['token']),
    ]);
}
fclose($out);
