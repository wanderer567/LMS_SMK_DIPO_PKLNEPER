<?php
// Aktifkan error reporting penuh
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/PHPExcel.php';

if (!isset($_FILES['excel_file'])) {
    die("Tidak ada file yang diupload.");
}

if ($_FILES['excel_file']['error'] != 0) {
    die("Terjadi error saat upload file. Error code: " . $_FILES['excel_file']['error']);
}

$file = $_FILES['excel_file']['tmp_name'];
$filename = $_FILES['excel_file']['name'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

echo "<p>Nama file: " . htmlspecialchars($filename) . "<br>";
echo "Ekstensi file: " . htmlspecialchars($ext) . "</p>";

try {
    $excel = PHPExcel_IOFactory::load($file); // otomatis deteksi Excel5 (.xls) atau Excel2007 (.xlsx)
} catch (Exception $e) {
    die("Gagal membaca file Excel: " . $e->getMessage());
}

// Ambil sheet aktif
$sheet = $excel->getActiveSheet();

// Tampilkan isi Excel dalam tabel HTML
echo "<h3>Isi Excel:</h3>";
echo "<table border='1' cellpadding='5'>";
foreach ($sheet->getRowIterator() as $i => $row) {
    echo "<tr>";
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false);
    foreach ($cellIterator as $cell) {
        $value = $cell->getValue();
        echo "<td>" . htmlspecialchars($value) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";
