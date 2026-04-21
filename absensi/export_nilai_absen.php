<?php
require_once '../Classes/xlsxwriter.class.php';
include "../config/koneksi.php";
cek_session_guru();

// Ambil parameter
$kodejdwl = mysql_real_escape_string($_GET['idjr']);
$tgl = mysql_real_escape_string($_GET['tgl']);

// Ambil tujuan pembelajaran dari jurnal
$j = mysql_fetch_array(mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE kodejdwl='$kodejdwl' 
    AND tanggal='$tgl' 
    AND jam_ke='$_GET[jam]'
"));

$tujuan = mysql_real_escape_string($j['tujuan_pembelajaran']);

// Query relasi langsung
$query = "
SELECT 
    a.kodejdwl,
    a.tanggal,
    a.nisn,
    s.nama,
    a.nilai_keterampilan,
    a.nilai_pengetahuan,
    a.nilai_sikap
FROM rb_absensi_siswa a
LEFT JOIN rb_siswa s ON a.nisn = s.nisn
LEFT JOIN rb_journal_list j ON a.kodejdwl = j.kodejdwl
WHERE j.tujuan_pembelajaran = '$tujuan'
AND a.tanggal = '$tgl'
ORDER BY s.nama ASC
";


$result = mysql_query($query);

echo '<pre>';

$data_debug = [];
while ($row = mysql_fetch_assoc($result)) {
    $data_debug[] = $row;
}

var_dump($data_debug);
exit;

// var_dump($result);
// exit;

// Buat Excel
$writer = new XLSXWriter();
$writer->setAuthor('Sistem Akademik');

// Header
$header = [
    'Kode Jadwal' => 'string',
    'Tanggal' => 'string',
    'NISN' => 'string',
    'Nama' => 'string',
    'Keterampilan' => 'string',
    'Pengetahuan' => 'string',
    'Sikap' => 'string'
];

$writer->writeSheetHeader('Data Absensi', $header);

// Isi data
while ($data = mysql_fetch_assoc($result)) {
    $writer->writeSheetRow('Data Absensi', [
        $data['kodejdwl'],
        $data['tanggal'],
        $data['nisn'],
        $data['nama'],
        $data['nilai_keterampilan'],
        $data['nilai_pengetahuan'],
        $data['nilai_sikap']
    ]);
}

// Nama file
$filename = "export_absensi.xlsx";

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->writeToStdOut();
exit;