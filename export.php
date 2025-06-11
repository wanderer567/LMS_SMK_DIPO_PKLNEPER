<?php
// require_once 'Classes/PHPExcel.php';
// echo 'PHPExcel OK';
// $excel = new PHPExcel();
// $excel->setActiveSheetIndex(0);
// $sheet = $excel->getActiveSheet();
// // Data
// // $data = [
// //     ['Nama', 'Email'],
// //     ['Ali', 'ali@example.com'],
// //     ['Budi', 'budi@example.com']
// // ];

// // // Buat objek Excel
// // $objPHPExcel = new PHPExcel();
// // $objPHPExcel->setActiveSheetIndex(0);
// // $sheet = $objPHPExcel->getActiveSheet();

// // // Isi data
// // $row = 1;
// // foreach ($data as $baris) {
// //     $col = 0;
// //     foreach ($baris as $cell) {
// //         $sheet->setCellValueByColumnAndRow($col++, $row, $cell);
// //     }
// //     $row++;
// // }


// $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
// $objWriter->save('php://output');
//     exit;


error_reporting(E_ALL);
ini_set('display_errors', 1);

if (ob_get_length()) ob_end_clean();

require_once 'Classes/PHPExcel.php';

// Data
$data = [
    array('Nama', 'Email'),
    array('Ali', 'ali@example.com'),
    array('Budi', 'budi@example.com')
];

// Buat objek PHPExcel
$excel = new PHPExcel();
$excel->setActiveSheetIndex(0);
$sheet = $excel->getActiveSheet();

// Masukkan data
$row = 1;
foreach ($data as $baris) {
    $col = 0;
    foreach ($baris as $cell) {
        // Pastikan datanya string agar aman
        $sheet->setCellValueExplicitByColumnAndRow($col++, $row, (string)$cell, PHPExcel_Cell_DataType::TYPE_STRING);
    }
    $row++;
}

// Header untuk download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="data.xls"');
header('Cache-Control: max-age=0');

// Output Excel
$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
$writer->save('php://output');
exit;

?>