<?php
require_once 'Classes/PHPExcel.php';
echo 'PHPExcel OK';
$excel = new PHPExcel();
$excel->setActiveSheetIndex(0);
$sheet = $excel->getActiveSheet();
// Data
$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

if (!empty($data) && is_array($data)) {
    $row = 1;
    foreach ($data as $baris) {
        if (!is_array($baris))
            continue; // skip baris tidak valid
        $col = 0;
        foreach ($baris as $cell) {
            $sheet->setCellValueExplicitByColumnAndRow($col++, $row, (string) $cell, PHPExcel_Cell_DataType::TYPE_STRING);
        }
        $row++;
    }
}


$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
?>