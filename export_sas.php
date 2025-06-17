<?php
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}
require_once 'Classes/PHPExcel.php';
include "config/koneksi.php";
cek_session_guru();

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl = $_GET['kodejdwl'];
// $nama_kelas = ;



// Ambil data siswa dari database
$query = "SELECT * FROM rb_nilai_sas sa LEFT JOIN rb_siswa si ON sa.nisn= si.nisn WHERE sa.kodejdwl = '$kodejdwl' ORDER BY si.nama ASC";
$result = mysql_query($query);

// Buat objek PHPExcel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai SAS');
$sheet->setCellValue('E1', 'Deskripsi_tertinggi');
$sheet->setCellValue('F1', 'Deskripsi_terendah');

// Tulis data ke baris berikutnya
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $kodejdwl);
    $sheet->setCellValue('B' . $row, $data['nisn']);
    $sheet->setCellValue('C' . $row, $data['nama']);
    $sheet->setCellValue('D' . $row, $data['nilai']);
    $sheet->setCellValue('E' . $row, $data['deskripsi']);
    $sheet->setCellValue('F' . $row, $data['deskripsi_terendah']);
    $row++;
}

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}
$nama_kelas = str_replace(' ', '_', $_GET['kelas']);
$filename = 'nilai_sas_' . $nama_kelas;

// Download file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
