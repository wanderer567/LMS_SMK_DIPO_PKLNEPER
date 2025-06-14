<?php
$id    = $_GET['id']; // NISN
$kelas = $_GET['kelas'];
$tahun = $_GET['tahun'];

// Panggil semua file halaman raport
include 'print-hal.php';
include 'print-hal1.php';
include 'print-hal2.php';
include 'print-hal4.php';
include 'print-hal6.php';
// Tambahkan lagi jika ada halaman lainnya
?>

<!-- <script>
  window.onload = function () {
    window.print();
  }
</script> -->

