<?php
require_once '../Classes/PHPExcel.php';
// require_once '../config/koneksi.php';


$server2   = "127.0.0.1";
$username2 = "diponegoro_db";
$password2 = "diponegoro@123smk";
$database2 = "diponegoro_db";

// Koneksi ke MySQL
$conn = mysql_connect($server2, $username2, $password2);
if (!$conn) {
    die('Koneksi gagal: ' . mysql_error());
}

// Pilih database
$db = mysql_select_db($database2, $conn);
if (!$db) {
    die('Gagal memilih database: ' . mysql_error());
}

// Cek apakah file PHPExcel ada
if (!file_exists('../Classes/PHPExcel.php')) {
    die('File PHPExcel.php tidak ditemukan!');
}

// Bersihkan output buffer untuk mencegah error headers
while (ob_get_level()) {
    ob_end_clean();
}

// Debug awal: pastikan variabel penting ada
$kode_kelas = isset($_GET['kode_kelas']) ? $_GET['kode_kelas'] : '';
$kodejdwl  = isset($_GET['kodejdwl']) ? $_GET['kodejdwl'] : '';
$kelas     = isset($_GET['kelas']) ? $_GET['kelas'] : $kode_kelas; // fallback

if (empty($kode_kelas) || empty($kodejdwl)) {
    die('Parameter kode_kelas atau kodejdwl tidak ditemukan!');
}

// Buat objek PHPExcel dengan try/catch
try {
    $objPHPExcel = new PHPExcel();
} catch (Exception $e) {
    error_log('Gagal membuat objek PHPExcel: ' . $e->getMessage());
    die('Terjadi kesalahan saat membuat file Excel.');
}

// Set active sheet
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai STS');
$sheet->setCellValue('E1', 'Deskripsi');

// Ambil data siswa dari database
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);
if (!$result) {
    die('Query error: ' . mysql_error());
}

// Tulis data ke Excel
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $kodejdwl);
    $sheet->setCellValue('B' . $row, $data['nisn']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $row++;
}

// Debug info
error_log('Jumlah siswa: ' . ($row - 2));
$filename = 'format_nilai_STS_' . str_replace(' ', '_', $kelas) . '.xlsx';
error_log('Nama file Excel: ' . $filename);

// Header untuk download Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Tulis file Excel ke output
try {
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    error_log('File Excel berhasil dikirim ke browser.');
} catch (Exception $e) {
    error_log('Error PHPExcel: ' . $e->getMessage());
    die('Terjadi kesalahan saat menulis file Excel.');
}

exit;
