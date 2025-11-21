<?php
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl = $_GET['kodejdwl'];
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : 'kelas';

// Ambil data siswa
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query) or die("Query Error: ".mysql_error());

// Buat objek PHPExcel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai STS');
$sheet->setCellValue('E1', 'Deskripsi');

// Tulis data
$row = 2;
while ($data = mysql_fetch_assoc($result)) {
    $sheet->setCellValue('A'.$row, $kodejdwl);
    $sheet->setCellValue('B'.$row, $data['nisn']);
    $sheet->setCellValue('C'.$row, $data['nama']);
    $row++;
}

// Bersihkan buffer
if (ob_get_level()) ob_end_clean();

// Nama file
$nama_kelas = str_replace(' ', '_', $kelas);
$filename = 'format_nilai_STS_'.$nama_kelas;

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'.xlsx"');
header('Cache-Control: max-age=0');

// Tulis Excel ke output
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
