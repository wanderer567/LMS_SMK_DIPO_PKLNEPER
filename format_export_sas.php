<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>=== DEBUG MODE START ===\n";

// 1. Check include library
echo "Loading library SimpleXLSXGen...\n";
$lib_path = 'Classes/SimpleXLSXGen.php';

if (!file_exists($lib_path)) {
    die("ERROR: Library tidak ditemukan di path: $lib_path");
}

require_once $lib_path;
echo "Library loaded.\n";

// 2. Cek class ada atau tidak
echo "Checking class SimpleXLSXGen...\n";
if (!class_exists('SimpleXLSXGen')) {
    die("ERROR: Class SimpleXLSXGen TIDAK ditemukan! File tidak valid/corrupt.");
}
echo "Class OK.\n";

// 3. Check config/koneksi
echo "Loading database config...\n";
if (!file_exists('config/koneksi.php')) {
    die("ERROR: File koneksi.php tidak ditemukan!");
}
require_once 'config/koneksi.php';
echo "Koneksi file loaded.\n";

// 4. Cek parameter GET
echo "Checking GET parameters...\n";
var_dump($_GET);

if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    die("ERROR: Parameter GET kurang!");
}

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];

echo "Params OK.\n";

// 5. Tes Query MySQL
echo "Testing MySQL query...\n";
$query = "SELECT * FROM rb_siswa WHERE kode_kelas='$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    die("MYSQL ERROR: " . mysql_error());
}

echo "Query OK. Jumlah siswa: " . mysql_num_rows($result) . "\n";

// 6. Dump data siswa 5 baris untuk cek
echo "Sample data:\n";
$counter = 0;
mysql_data_seek($result, 0);
while ($d = mysql_fetch_assoc($result)) {
    print_r($d);
    if (++$counter >= 5) break;
}

// 7. Test create array Excel
echo "\nTesting array build...\n";
$data = [];
$data[] = ['kodejdwl','NISN','Nama','Nilai SAS','Deskripsi Tertinggi','Deskripsi Terendah'];

mysql_data_seek($result, 0);
while ($d = mysql_fetch_assoc($result)) {
    $data[] = [$kodejdwl, $d['nisn'], $d['nama'], '', '', ''];
}

echo "Array Excel OK. Total rows: " . count($data) . "\n";

// 8. Test create XLSX without output
echo "Testing XLSX generate (no download)...\n";

try {
    $xlsx = SimpleXLSXGen::fromArray($data);
    echo "XLSX object created successfully.\n";
} catch (Exception $e) {
    die("XLSX ERROR: " . $e->getMessage());
}

echo "\n=== DEBUG END ===";
