<?php
require 'Classes/PHPExcel.php';

if ($_FILES['excel_file']['error'] == 0) {
    $file = $_FILES['excel_file']['tmp_name'];
    $excel = PHPExcel_IOFactory::load($file);
    $sheet = $excel->getActiveSheet();

    foreach ($sheet->getRowIterator() as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        foreach ($cellIterator as $cell) {
            echo $cell->getValue() . " | ";
        }
        echo "<br>";
    }
} else {
    echo "Upload gagal.";
}
