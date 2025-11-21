<?php
// Aktifkan error reporting penuh
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

require_once '../Classes/PHPExcel.php';

// Cek apakah file diupload
if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {
    $file = $_FILES['excel_file']['tmp_name'];

    try {
        $excel = PHPExcel_IOFactory::load($file); // otomatis deteksi .xls / .xlsx
    } catch (Exception $e) {
        die("Gagal membaca file Excel: " . $e->getMessage());
    }

    $sheet = $excel->getActiveSheet();

    echo "<h3>Isi Excel:</h3>";
    echo "<table border='1' cellpadding='5'>";
    foreach ($sheet->getRowIterator() as $i => $row) {
        echo "<tr>";
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false); // semua sel termasuk kosong
        foreach ($cellIterator as $cell) {
            $value = $cell->getValue();
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

} else {
    echo "Tidak ada file yang diupload atau terjadi error upload.";
}
