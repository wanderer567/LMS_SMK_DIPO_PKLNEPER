<?php
require_once '../Classes/PHPExcel.php';

// Buat objek PHPExcel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->setActiveSheetIndex(0);

// Header kolom
$sheet->setCellValue('A1', 'kodejdwl');
$sheet->setCellValue('B1', 'NISN');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Nilai STS');
$sheet->setCellValue('E1', 'Deskripsi');

// Data statis
$dataSiswa = [
    ['kodejdwl' => '952', 'nisn' => '12345', 'nama' => 'Ahmad Baihaqi', 'nilai' => 90, 'deskripsi' => 'Baik'],
    ['kodejdwl' => '952', 'nisn' => '12346', 'nama' => 'Budi Santoso', 'nilai' => 85, 'deskripsi' => 'Cukup'],
    ['kodejdwl' => '952', 'nisn' => '12347', 'nama' => 'Citra Lestari', 'nilai' => 95, 'deskripsi' => 'Sangat Baik'],
];

// Tulis data ke sheet
$row = 2;
foreach ($dataSiswa as $data) {
    $sheet->setCellValue('A'.$row, $data['kodejdwl']);
    $sheet->setCellValue('B'.$row, $data['nisn']);
    $sheet->setCellValue('C'.$row, $data['nama']);
    $sheet->setCellValue('D'.$row, $data['nilai']);
    $sheet->setCellValue('E'.$row, $data['deskripsi']);
    $row++;
}

// Bersihkan buffer
if (ob_get_level()) ob_end_clean();

// Nama file
$filename = 'format_nilai_STS_Test';

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'.xlsx"');
header('Cache-Control: max-age=0');

// Tulis Excel ke output
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
