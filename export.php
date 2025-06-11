<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="data.csv"');
header('Cache-Control: max-age=0');

$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

$output = fopen('php://output', 'w');

foreach ($data as $row) {
    fputcsv($output, $row);
}

fclose($output);
exit;
