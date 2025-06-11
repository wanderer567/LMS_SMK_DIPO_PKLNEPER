<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Data yang akan diekspor
$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

// Bersihkan output buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Header untuk download file CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="data.csv"');
header('Cache-Control: max-age=0');

// Buka output stream
$output = fopen('php://output', 'w');

// Tulis data ke CSV
foreach ($data as $row) {
    fputcsv($output, $row);
}

fclose($output);
exit;
