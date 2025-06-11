<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (ob_get_length())
    ob_end_clean();

require_once 'Classes/PHPExcel.php';

$data = [
    ['Nama', 'Email'],
    ['Ali', 'ali@example.com'],
    ['Budi', 'budi@example.com']
];

$excel = new PHPExcel();
$excel->setActiveSheetIndex(0);
$sheet = $excel->getActiveSheet();

$row = 1;
foreach ($data as $baris) {
    $col = 0;
    foreach ($baris as $sel) {
        $sheet->setCellValueByColumnAndRow($col++, $row, $sel);
    }
    $row++;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="data.xls"');
header('Cache-Control: max-age=0');

try {
    $writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
    $writer->save('php://output');
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
exit;

?>
