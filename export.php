<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan path PHPExcel.php sesuai
require_once 'Classes/PHPExcel.php';

// Data untuk diekspor
$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

// Buat objek PHPExcel
$excel = new PHPExcel();
$excel->setActiveSheetIndex(0);
$sheet = $excel->getActiveSheet();

// Masukkan data ke sel
$row = 1;
foreach ($data as $baris) {
    $col = 0;
    foreach ($baris as $sel) {
        $sheet->setCellValueByColumnAndRow($col++, $row, $sel);
    }
    $row++;
}

// Header untuk download file
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="data.xls"');
header('Cache-Control: max-age=0');

// Tulis file ke output
$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
$writer->save('php://output');
exit;
