<?php
// Nonaktifkan Deprecated warning agar tidak ganggu output Excel
error_reporting(E_ALL & ~E_DEPRECATED);

// Include koneksi
include "../config/koneksi.php"; // pakai mysql_connect

// Ambil parameter GET
$kode_kelas = isset($_GET['kode_kelas']) ? $_GET['kode_kelas'] : '';
$kodejdwl   = isset($_GET['kodejdwl']) ? $_GET['kodejdwl'] : '';

if (!$kode_kelas || !$kodejdwl) {
    die('Parameter kode_kelas atau kodejdwl tidak ditemukan!');
}

// Cek koneksi MySQL
// if (!$conn) { // $conn harus di-definisi di koneksi.php
//     die('Koneksi gagal: ' . mysql_error());
// } else {
//     echo "<p>Koneksi MySQL berhasil!</p>";
// }

// Jalankan query
$query = "SELECT * FROM rb_siswa WHERE kode_kelas='$kode_kelas' ORDER BY nama ASC";
$result = mysql_query($query);

if (!$result) {
    die('Query error: ' . mysql_error());
}

// Tampilkan data di browser
echo "<h3>Data Siswa Kelas $kode_kelas</h3>";
echo "<table border='1'><tr><th>No</th><th>NISN</th><th>Nama</th></tr>";
$no = 1;
while ($data = mysql_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . $data['nisn'] . "</td>";
    echo "<td>" . $data['nama'] . "</td>";
    echo "</tr>";
}
echo "</table>";

exit;
