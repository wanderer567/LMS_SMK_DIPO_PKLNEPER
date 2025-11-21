<?php
// Nonaktifkan Deprecated warning
error_reporting(E_ALL & ~E_DEPRECATED);

// 🔥 Buffer agar koneksi.php tidak boleh mengeluarkan output apapun
ob_start();
include "../config/koneksi.php";
ob_end_clean(); // semua output koneksi.php dibuang
// ----------------------------------------------

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    die("Parameter kodejdwl atau kode_kelas tidak ditemukan!");
}

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];
$kelas      = isset($_GET['kelas']) ? $_GET['kelas'] : $kode_kelas;

// Jalankan query sama seperti versi berhasil tadi
$query  = "SELECT * FROM rb_siswa WHERE kode_kelas='$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    die('Query error: ' . mysql_error());
}

// Load PHPExcel
require_once '../Classes/PHPExcel.php';

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header Excel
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

// Bersihkan output sebelum header Excel
while (ob_get_level()) {
    ob_end_clean();
}

$nama_kelas = str_replace(' ', '_', $kelas);
$filename   = 'format_nilai_STS_' . $nama_kelas . '.xlsx';

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Output Excel
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
