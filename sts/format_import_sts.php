<?php

// =============================
// VALIDASI URL
// =============================
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    header("Location: index.php");
    exit;
}

// =============================
// BERSIHKAN OUTPUT BUFFER
// =============================
while (ob_get_level()) {
    ob_end_clean();
}
ob_start();

// =============================
// LOAD LIBRARY & KONEKSI
// =============================
require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];


// =============================
// AMBIL DATA SISWA
// =============================
$query  = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);


// =============================
// MEMBUAT FILE EXCEL
// =============================
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header Kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai STS');
$sheet->setCellValue('E1', 'Deskripsi');


// Isi Data Siswa
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue("A{$row}", $kodejdwl);
    $sheet->setCellValue("B{$row}", $data['nisn']);
    $sheet->setCellValue("C{$row}", $data['nama']);
    $row++;
}


// =============================
// OUTPUT FILE
// =============================
$nama_kelas = str_replace(' ', '_', $_GET['kelas']);
$filename   = "format_nilai_STS_{$nama_kelas}.xlsx"; // ← HARUS .xlsx

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$writer->save('php://output');

exit;
