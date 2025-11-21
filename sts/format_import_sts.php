<?php
// Nonaktifkan error supaya tidak ganggu file excel
error_reporting(0);

// Load PHPExcel
require_once '../Classes/PHPExcel.php';

// Buat objek Excel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Isi header
$sheet->setCellValue('A1', 'Kolom 1');
$sheet->setCellValue('B1', 'Kolom 2');
$sheet->setCellValue('C1', 'Kolom 3');

// Isi baris
$sheet->setCellValue('A2', 'Data 1');
$sheet->setCellValue('B2', 'Data 2');
$sheet->setCellValue('C2', 'Data 3');

// Pastikan tidak ada output sebelum header
while (ob_get_level()) {
    ob_end_clean();
}

// Nama file
$filename = "test_static.xlsx";

// Header untuk download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Cache-Control: max-age=0');

// Output file
$writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$writer->save('php://output');
exit;
