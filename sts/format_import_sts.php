<?php
// Nonaktifkan Deprecated warning agar tidak mengganggu output Excel
error_reporting(E_ALL & ~E_DEPRECATED);

// Include koneksi (mysql_connect)
include "../config/koneksi.php";

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    die("Parameter kodejdwl atau kode_kelas tidak ditemukan!");
}

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];
$kelas      = isset($_GET['kelas']) ? $_GET['kelas'] : $kode_kelas;

// Query siswa (sama persis seperti versi debug yang berhasil)
$query  = "SELECT * FROM rb_siswa WHERE kode_kelas='$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    die('Query error: ' . mysql_error());
}

// Load PHPExcel
require_once '../Classes/PHPExcel.php';

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom Excel
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai STS');
$sheet->setCellValue('E1', 'Deskripsi');

// Isi Excel
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $kodejdwl);
    $sheet->setCellValue('B' . $row, $data['nisn']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $row++;
}

// HAPUS semua output sebelum header (penting!)
while (ob_get_level()) {
    ob_end_clean();
}

$nama_kelas = str_replace(' ', '_', $kelas);
$filename   = 'format_nilai_STS_' . $nama_kelas . '.xlsx';

// Header download Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Output ke browser
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
