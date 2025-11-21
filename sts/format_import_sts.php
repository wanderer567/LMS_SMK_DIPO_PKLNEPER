<?php
// Aktifkan error reporting untuk debug
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/excel_error.log');

// Validasi parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

$kode_kelas = mysql_real_escape_string($_GET['kode_kelas']);
$kodejdwl   = mysql_real_escape_string($_GET['kodejdwl']);

// Cek koneksi
if (!mysql_ping()) {
    error_log("ERROR: Gagal koneksi ke database");
    die("Koneksi database gagal.");
}

// Ambil data siswa
$query  = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    error_log("MYSQL ERROR: " . mysql_error());
    die("Query gagal: " . mysql_error());
}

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

// Bersihkan output buffer (hindari error header)
while (ob_get_level()) {
    ob_end_clean();
}

// Nama file
$nama_kelas = isset($_GET['kelas']) ? str_replace(' ', '_', $_GET['kelas']) : 'KELAS';
$filename   = 'format_nilai_STS_' . $nama_kelas . '.xls'; // <--- ganti ekstensi

// Header download
header('Content-Type: application/vnd.ms-excel'); // <--- untuk .xls
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Generate file
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); // <--- Excel5 (.xls)

// Tangkap error save()
try {
    $objWriter->save('php://output');
} catch (Exception $e) {
    error_log("PHPExcel ERROR: " . $e->getMessage());
    echo "Gagal membuat file Excel. Lihat excel_error.log";
}

exit;
