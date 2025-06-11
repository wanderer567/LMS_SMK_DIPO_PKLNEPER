<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = array(
    array('Nama', 'Email'),
    array('Ali', 'ali@example.com'),
    array('Budi', 'budi@example.com')
);

while (ob_get_level()) ob_end_clean();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
foreach ($data as $row) {
    fputcsv($output, $row);
}
fclose($output);
exit;
