<?php

$kodejdwl = $_GET['kodejdwl'];
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan path PHPExcel benar
require_once 'Classes/PHPExcel.php';

// Data
$data = array(
    array('Nama', 'Email'),
    array('Ali', 'ali@example.com'),
    array('Budi', 'budi@example.com')
);

// Buat objek PHPExcel
$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

// Tulis data ke Excel
$row = 1;
foreach ($data as $baris) {
    $col = 0;
    foreach ($baris as $cell) {
        $sheet->setCellValueByColumnAndRow($col, $row, $cell);
        $col++;
    }
    $row++;
}

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Set header supaya browser download sebagai Excel (.xlsx)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data.xlsx"');
header('Cache-Control: max-age=0');

// Simpan ke output
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
