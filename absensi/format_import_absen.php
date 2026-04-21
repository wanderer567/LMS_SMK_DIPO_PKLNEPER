<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/xlsxwriter.class.php';
include '../config/koneksi.php';

if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

$kode_kelas = mysql_real_escape_string($_GET['kode_kelas']);
$kodejdwl   = mysql_real_escape_string($_GET['kodejdwl']);

// Ambil data siswa aktif
$query  = "SELECT * FROM rb_siswa 
           WHERE kode_kelas = '$kode_kelas' 
           AND status_siswa = 'Aktif' 
           ORDER BY nama ASC";

$result = mysql_query($query) or die(mysql_error());

// Buat Excel
$writer = new XLSXWriter();
$writer->setAuthor('Sistem Akademik');

// Header (DITAMBAH NAMA)
$header = [
    'kodejdwl'           => 'string',
    'nisn'               => 'string',
    'nama'               => 'string',
    'kode_kehadiran'     => 'string',
    'nilai_sikap'        => 'string',
    'nilai_pengetahuan'  => 'string',
    'nilai_keterampilan' => 'string',
    'total'              => 'string',
    'tanggal'            => 'string',
    'id_tahun_akademik'  => 'string'
];

// Ambil id tahun akademik yang terakhir/tertinggi
$query_tahun = "SELECT id_tahun_akademik FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1";
$result_tahun = mysql_query($query_tahun) or die(mysql_error());
$row_tahun = mysql_fetch_assoc($result_tahun);
$id_tahun_akademik = $row_tahun['id_tahun_akademik'];


$writer->writeSheetHeader('Format Absensi', $header);

// Isi data
while ($data = mysql_fetch_assoc($result)) {
    $writer->writeSheetRow('Format Absensi', [
        $kodejdwl,
        $data['nisn'],
        $data['nama'], // ✅ ini yang ditambah
        '', // kode_kehadiran
        '', // nilai_sikap
        '', // nilai_pengetahuan
        '', // nilai_keterampilan
        '', // total
        '', // tanggal
        $id_tahun_akademik
    ]);
}

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Nama file
$filename = "format_absensi_{$kodejdwl}.xlsx";

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

// Output
$writer->writeToStdOut();
exit;