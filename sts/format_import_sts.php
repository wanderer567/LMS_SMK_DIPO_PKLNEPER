<?php

if (isset($_GET['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// ob_start(); // mulai buffer, jaga-jaga

// error_reporting(0); // matikan error agar tidak masuk ke output

// if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
//     header("Location: index.php");
//     exit;
// }

// require_once '../Classes/PHPExcel.php';
// require_once '../config/koneksi.php';

// $kode_kelas = $_GET['kode_kelas'];
// $kodejdwl   = $_GET['kodejdwl'];

// $query  = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
// $result = mysql_query($query);

// $objPHPExcel = new PHPExcel();
// $sheet = $objPHPExcel->setActiveSheetIndex(0);

// // Header
// $sheet->setCellValue('A1', 'kodejdwl');
// $sheet->setCellValue('B1', 'NISN');
// $sheet->setCellValue('C1', 'Nama');
// $sheet->setCellValue('D1', 'Nilai STS');
// $sheet->setCellValue('E1', 'Deskripsi');

// // Data siswa
// $row = 2;
// while ($data = mysql_fetch_assoc($result)) {
//     $sheet->setCellValue("A{$row}", $kodejdwl);
//     $sheet->setCellValue("B{$row}", $data['nisn']);
//     $sheet->setCellValue("C{$row}", $data['nama']);
//     $row++;
// }

// // Buang semua output buffer biar XLSX murni
// ob_end_clean();

// $nama_kelas = str_replace(' ', '_', $_GET['kelas']);
// $filename   = "format_nilai_STS_{$nama_kelas}.xlsx";

// header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
// header('Content-Disposition: attachment; filename="'.$filename.'"');
// header('Cache-Control: max-age=0');

// $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
// $objWriter->save('php://output');
// exit;
