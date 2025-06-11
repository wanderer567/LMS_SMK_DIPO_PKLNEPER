<?php
require_once 'Classes/PHPExcel.php';
echo 'PHPExcel OK';
$excel = new PHPExcel();
$excel->setActiveSheetIndex(0);
$sheet = $excel->getActiveSheet();
echo $excel;
exit;
?>