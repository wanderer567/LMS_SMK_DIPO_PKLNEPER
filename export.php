<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan file PHPExcel sudah ada di folder Classes
require_once 'Classes/PHPExcel.php';

// Data yang akan diekspor
$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

// Buat objek Excel
$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

// Isi data ke sheet
$row = 1;
foreach ($data as $baris) {
    $col = 0;
    foreach ($baris as $cell) {
        $sheet->setCellValueByColumnAndRow($col++, $row, $cell);
    }
    $row++;
}

// Bersihkan output buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Header untuk download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="data.xls"');
header('Cache-Control: max-age=0');

// Simpan file Excel ke output
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
