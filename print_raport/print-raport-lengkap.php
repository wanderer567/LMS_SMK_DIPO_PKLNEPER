<?php
session_start();
error_reporting(0);
include "../config/koneksi.php"; 
include "../config/fungsi_indotgl.php";
$s = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa where nisn='$_GET[id]'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Raport Lengkap Siswa</title>
    <link rel="stylesheet" href="../bootstrap/css/printer.css">
    <style>
        @media print {
            .page-break { page-break-before: always; }
        }
    </style>
    <script>
        function handlePrint() {
            window.print();
            setTimeout(() => { window.close(); }, 500);
        }
    </script>
</head>
<body onload="handlePrint()">

<!-- Cover -->
<h1 align=center>RAPORT SISWA <br>SEKOLAH MENENGAH KEJURUAN <br> (SMK)</h1>
    <center>
        <img width='170px' src='logo.png'><br><br><br><br><br><br><br><br>
        Nama Siswa :<br>
        <h3 style='border:1px solid #000; width:82%; padding:6px'><?php echo $s[nama]; ?></h3><br><br>

        NIS / NISN<br>
        <h3 style='border:1px solid #000; width:82%; padding:3px'><?php echo "$s[nipd] / $s[nisn]"; ?></h3><br><br><br><br><br><br>

        <p style='font-size:22px'>KEMENTERIAN PENDIDIKAN DAN KEBUDAYAAN <br>REPUBLIK INDONESIA</p>
    </center>

<div class="page-break"></div>

<!-- Halaman 1 -->
<h1>sdjhd</h1>

<div class="page-break"></div>

<!-- Halaman 2 -->
<?php include 'print-hal2.php'; ?>

<div class="page-break"></div>

<!-- Halaman 4 -->
<?php include 'print-hal4.php'; ?>

<div class="page-break"></div>

<!-- Halaman 6 -->
<?php include 'print-hal6.php'; ?>

</body>
</html>
