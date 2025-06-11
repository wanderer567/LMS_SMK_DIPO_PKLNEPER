<?php
require 'Classes/PHPExcel.php';

$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

$excel = new PHPExcel();
$sheet = $excel->getActiveSheet();

$row = 1;
foreach ($data as $line) {
    $col = 0;
    foreach ($line as $cell) {
        $sheet->setCellValueByColumnAndRow($col++, $row, $cell);
    }
    $row++;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="data.xls"');
header('Cache-Control: max-age=0');

$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
$writer->save('php://output');
exit;
