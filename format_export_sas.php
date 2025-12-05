<?php
// Set folder log ke root project
$logFolder = $_SERVER['DOCUMENT_ROOT'] . '/log';

// Kalau folder belum ada → buat
if (!file_exists($logFolder)) {
    mkdir($logFolder, 0777, true);
}

// File log
$logFile = $logFolder . '/export_sas.log';

// Aktifkan error log
ini_set('log_errors', 1);
ini_set('error_log', $logFile);

// Tambah log
error_log("=== EXPORT STARTED ===");

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    error_log("Parameter tidak lengkap");
    echo "<script>document.location='index.php';</script>";
    exit;
}

require_once 'Classes/PHPExcel.php';
require_once 'config/koneksi.php';

// Ambil parameter
$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];

error_log("GET: kodejdwl=$kodejdwl, kode_kelas=$kode_kelas");

// Query siswa
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    error_log("MySQL ERROR: " . mysql_error());
}

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai SAS');
$sheet->setCellValue('E1', 'Deskripsi_tertinggi');
$sheet->setCellValue('F1', 'Deskripsi_terendah');

// Isi data
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $kodejdwl);
    $sheet->setCellValue('B' . $row, $data['nisn']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $row++;
}

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Nama file
if (!isset($_GET['kelas'])) {
    error_log("Warning: parameter 'kelas' tidak ditemukan");
    $nama_kelas = "KELAS_TIDAK_DITEMUKAN";
} else {
    $nama_kelas = str_replace(' ', '_', $_GET['kelas']);
}

$filename = 'format_nilai_STS_' . $nama_kelas;
error_log("Mengirim file: $filename.xlsx");

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename.xlsx\"");
header('Cache-Control: max-age=0');

// Tulis Excel
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');

exit;
