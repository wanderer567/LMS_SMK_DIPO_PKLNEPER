<?php
require_once 'Classes/PHPExcel.php';
require_once 'config/koneksi.php';

$kode_kelas = $_GET['kode_kelas'];

$query = "SELECT * FROM rb_siswa WHERE kode_kelas = '$kode_kelas'";
$result = mysql_query($query);
$data = mysql_fetch_array($result);

// Debug: cek hasil query dulu
// $data = array();
// while ($row = mysqli_fetch_assoc($result)) {
//    $data[] = $row;

// }
var_dump($data);
exit; // Stop di sini dulu agar tidak lanjut download file
