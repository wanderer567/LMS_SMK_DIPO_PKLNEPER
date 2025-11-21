<?php
// Bersihkan semua buffer sebelum apa pun terjadi
while (ob_get_level()) ob_end_clean();

// Aktifkan error log, matikan tampilan error (agar tidak merusak file Excel)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log'); // file log dibuat di folder ini

// Validasi parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    header("Location: index.php");
    exit;
}

require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];

// Ambil data siswa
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

// Isi data siswa
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $kodejdwl);
    $sheet->setCellValue('B' . $row, $data['nisn']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $row++;
}

// Nama file
$nama_kelas = str_replace(' ', '_', $_GET['kelas']);
$filename   = 'format_nilai_STS_' . $nama_kelas . '.xlsx';

// Header untuk download file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Generate file
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
