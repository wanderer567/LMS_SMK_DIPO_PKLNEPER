<?php
// Matikan semua output sebelum header
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan tidak ada output compression
ini_set('zlib.output_compression', 'Off');
ini_set('output_buffering', 'Off');

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas']) || !isset($_GET['kelas'])) {
    header("Location: index.php");
    exit;
}

// Load library & koneksi
require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];
$kelas      = $_GET['kelas'];

// Query siswa
$query  = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

// Buat file Excel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai STS');
$sheet->setCellValue('E1', 'Deskripsi');

// Isi data
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $kodejdwl);
    $sheet->setCellValue('B' . $row, $data['nisn']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $row++;
}

// Nama file
$nama_kelas = str_replace(' ', '_', $kelas);
$filename   = 'format_nilai_STS_' . $nama_kelas . '.xlsx';

// Bersihkan output buffer sebersih-bersihnya
if (ob_get_length()) ob_end_clean();

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Output ke browser
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
