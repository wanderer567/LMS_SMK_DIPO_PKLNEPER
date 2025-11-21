<?php
// Tampilkan semua error PHP agar terlihat di browser
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include koneksi
require_once "../config/koneksi.php"; // uncomment dulu untuk koneksi

// Ambil parameter GET
$kode_kelas = isset($_GET['kode_kelas']) ? $_GET['kode_kelas'] : '';
$kodejdwl   = isset($_GET['kodejdwl']) ? $_GET['kodejdwl'] : '';
$kelas      = isset($_GET['kelas']) ? $_GET['kelas'] : $kode_kelas;

// Cek parameter
if (empty($kode_kelas) || empty($kodejdwl)) {
    die('Parameter kode_kelas atau kodejdwl tidak ditemukan!');
}

// Debug koneksi
if (!$conn) {
    die('Koneksi gagal: ' . mysql_error());
} else {
    echo "<p>Koneksi MySQL sukses!</p>";
}

// Jalankan query
$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

// Cek query
if (!$result) {
    die('Query error: ' . mysql_error());
}

// Tampilkan data di browser
echo "<h3>Data Siswa Kelas $kode_kelas</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>No</th><th>NISN</th><th>Nama</th></tr>";

$no = 1;
while ($data = mysql_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . $data['nisn'] . "</td>";
    echo "<td>" . $data['nama'] . "</td>";
    echo "</tr>";
}
echo "</table>";

exit; // hentikan script di sini, jangan lanjut ke Excel
