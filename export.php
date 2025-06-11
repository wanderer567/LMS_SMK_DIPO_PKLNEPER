<?php
require_once 'Classes/PHPExcel.php';
echo 'PHPExcel OK';
$excel = new PHPExcel();
$excel->setActiveSheetIndex(0);
$sheet = $excel->getActiveSheet();
// Data
// $data = [
//     ['Nama', 'Email'],
//     ['Ali', 'ali@example.com'],
//     ['Budi', 'budi@example.com']
// ];

// // Buat objek Excel
// $objPHPExcel = new PHPExcel();
// $objPHPExcel->setActiveSheetIndex(0);
// $sheet = $objPHPExcel->getActiveSheet();

// // Isi data
// $row = 1;
// foreach ($data as $baris) {
//     $col = 0;
//     foreach ($baris as $cell) {
//         $sheet->setCellValueByColumnAndRow($col++, $row, $cell);
//     }
//     $row++;
// }


$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
    exit;
?>