<?php
require_once '../Classes/PHPExcel.php';

if (!isset($_FILES['excel_file'])) {
    die("Tidak ada file diupload.");
}

$file = $_FILES['excel_file']['tmp_name'];
$filename = $_FILES['excel_file']['name'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if ($ext !== 'xls') {
    die("File harus berekstensi .xls (Excel5). Format .xlsx tidak didukung tanpa ZipArchive.");
}

// Pakai Excel5 Reader
$reader = new PHPExcel_Reader_Excel5();
if (!$reader->canRead($file)) {
    die("File tidak bisa dibaca sebagai Excel5 (.xls)");
}

$excel = $reader->load($file);
$sheet = $excel->getActiveSheet();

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
