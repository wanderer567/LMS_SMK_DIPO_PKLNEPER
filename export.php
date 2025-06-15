<?php
require_once 'Classes/PHPExcel.php';
require_once 'config/koneksi.php'; // koneksi ke MySQL

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl = $_GET['kodejdwl'];

// Ambil data siswa dari database
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas'";
$result = mysql_query($query);

// Buat objek PHPExcel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'Nama');
$sheet->setCellValue('B1', 'kodejdwl');

// Tulis data ke baris berikutnya
$row = 2;
while ($data = mysqli_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $data['nama']);
    $sheet->setCellValue('B' . $row, $kodejdwl);
    $row++;
}

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Download file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data_siswa.xlsx"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
