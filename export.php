<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

while (ob_get_level()) ob_end_clean(); // pastikan buffer bersih

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="data.csv"');
header('Cache-Control: max-age=0');

$output = fopen('php://output', 'w');
foreach ($data as $row) {
    fputcsv($output, $row);
}
fclose($output);
exit;
