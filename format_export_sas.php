<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Classes/SimpleXLSXGen.php';
require_once 'config/koneksi.php';

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas']) || !isset($_GET['kelas'])) {
    die("Parameter GET tidak lengkap. Pastikan URL berisi: ?kodejdwl=xx&kode_kelas=xx&kelas=xx");
}

$kode_kelas = mysql_real_escape_string($_GET['kode_kelas']);
$kodejdwl   = mysql_real_escape_string($_GET['kodejdwl']);
$kelas      = mysql_real_escape_string($_GET['kelas']);

// Ambil data siswa
$query = mysql_query("SELECT * FROM rb_siswa WHERE kode_kelas='$kode_kelas' ORDER BY nama ASC");

if (!$query) {
    die("MySQL Error: " . mysql_error());
}

// Siapkan data array untuk Excel
$data = [];
$data[] = ['kodejdwl', 'NISN', 'Nama', 'Nilai SAS', 'Deskripsi Tertinggi', 'Deskripsi Terendah'];

while ($d = mysql_fetch_assoc($query)) {
    $data[] = [
        $kodejdwl,
        $d['nisn'],
        $d['nama'],
        '',
        '',
        ''
    ];
}

// Nama file
$nama_kelas = str_replace(' ', '_', $kelas);
$filename = "format_nilai_STS_$nama_kelas.xlsx";

// Generate & download Excel
$xlsx = SimpleXLSXGen::fromArray($data);
$xlsx->downloadAs($filename);
exit;
?>
