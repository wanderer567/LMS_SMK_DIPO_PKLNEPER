<?php
// if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
//     echo "<script>document.location='index.php';</script>";
//     exit;
// }

require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];
$kelas      = isset($_GET['kelas']) ? $_GET['kelas'] : 'kelas';
$debug      = isset($_GET['debug']) ? true : false;

// Ambil data siswa
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    die("Query Error: " . mysql_error());
}

// Hitung jumlah data
$total_data = mysql_num_rows($result);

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

if ($debug) {
    // Tampilkan debug info
    echo "<h2>Debug Info</h2>";
    echo "Total data: $total_data<br>";
    echo "PHPExcel class exists? " . (class_exists('PHPExcel') ? 'Yes' : 'No') . "<br>";
    echo "Sheet active index: " . $objPHPExcel->getActiveSheetIndex() . "<br>";
    echo "<pre>Data sample:\n";
    mysql_data_seek($result, 0); // reset pointer
    while ($data = mysql_fetch_assoc($result)) {
        print_r($data);
        echo "\n";
    }
    echo "</pre>";
    // exit;
}

// Bersihkan buffer sebelum header
while (ob_get_level()) ob_end_clean();

// Nama file
$nama_kelas = str_replace(' ', '_', $kelas);
$filename = 'format_nilai_STS_'.$nama_kelas;

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'.xlsx"');
header('Cache-Control: max-age=0');

// Tulis Excel ke
