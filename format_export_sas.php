<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Classes/SimpleXLSXGen.php';
require_once 'config/koneksi.php';

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "Parameter kurang!";
    exit;
}

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];

// Ambil data siswa
$query = mysql_query("SELECT * FROM rb_siswa WHERE kode_kelas='$kode_kelas' ORDER BY nama ASC");

// Siapkan data array untuk Excel
$data = [];
$data[] = ['kodejdwl','NISN','Nama','Nilai SAS', 'Deskripsi Tertinggi','Deskripsi Terendah']; // Header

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
$nama_kelas = isset($_GET['kelas']) ? str_replace(' ', '_', $_GET['kelas']) : 'KELAS';
$filename = "format_nilai_STS_$nama_kelas.xlsx";

// Generate & download Excel
$xlsx = SimpleXLSXGen::fromArray($data);
$xlsx->downloadAs($filename);
exit;
