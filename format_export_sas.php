<?php
// Aktifkan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "Parameter kurang! (kodejdwl / kode_kelas)";
    exit;
}

require_once 'Classes/PHPExcel.php';
require_once 'config/koneksi.php'; // koneksi ke MySQL

$kode_kelas = $_GET['kode_kelas'];
$kodejdwl   = $_GET['kodejdwl'];

// Ambil data siswa dari database
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    die("MYSQL ERROR: " . mysql_error());
}

// Debug: tampilkan jumlah data
echo "<h3>DEBUG MODE - Tidak Mengunduh File Excel</h3>";
echo "<p>Kode Kelas: $kode_kelas</p>";
echo "<p>Kode Jadwal: $kodejdwl</p>";
echo "<p>Jumlah siswa: " . mysql_num_rows($result) . "</p>";
echo "<hr>";

// Debug: tampilkan data siswa
while ($data = mysql_fetch_assoc($result)) {
    echo $data['nisn'] . " - " . $data['nama'] . "<br>";
}

echo "<hr>";
echo "Jika ini tampil normal, berarti masalah terjadi pada bagian EXPORT EXCEL (header/output).";

exit;
