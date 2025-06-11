<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Bersihkan buffer
if (ob_get_length()) ob_end_clean();

// Include PHPExcel
require_once 'Classes/PHPExcel.php';

// Data
$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

// Buat objek Excel
$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

// Isi data
$row = 1;
foreach ($data as $baris) {
    $col = 0;
    foreach ($baris as $cell) {
        $sheet->setCellValueByColumnAndRow($col++, $row, $cell);
    }
    $row++;
}

// Set header untuk download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="data.xls"');
header('Cache-Control: max-age=0');

// Simpan ke output
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;



if (file_exists('Classes/PHPExcel.php')) {
    echo "PHPExcel ditemukan.";
    require_once 'Classes/PHPExcel.php';
    echo "<br>PHPExcel berhasil di-load.";
} else {
    echo "PHPExcel TIDAK ditemukan.";
}
?>