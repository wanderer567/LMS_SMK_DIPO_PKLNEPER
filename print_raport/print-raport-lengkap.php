<?php
$id    = $_GET['id'];
$kelas = $_GET['kelas'];
$tahun = $_GET['tahun'];

ob_start(); // Start buffer output
?>

<!DOCTYPE html>
<html>
<head>
  <title>Cetak Raport Lengkap</title>
  <style>
    /* Tambahkan CSS yang diperlukan di sini */
    @media print {
      .page-break { page-break-before: always; }
    }
  </style>
</head>
<body>

<?php
include 'print-hal.php';
echo "<div class='page-break'></div>";

include 'print-hal1.php';
echo "<div class='page-break'></div>";

include 'print-hal2.php';
echo "<div class='page-break'></div>";

include 'print-hal4.php';
echo "<div class='page-break'></div>";

include 'print-hal6.php';
?>

<script>
  window.onload = function () {
    window.print();
  }
</script>

</body>
</html>

<?php
ob_end_flush(); // Output buffer end
?>
