<?php
session_start();
error_reporting(0);
include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";
$s = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa where nisn='$_GET[id]'"));

// Ambil data identitas sekolah
$identitas = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));
$logo_path = !empty($identitas['logo']) ? "../images/logo/" . $identitas['logo'] : "logo.png";
?>
<html>

<head>
    <title>Cover Raport Siswa</title>
    <script>
        function handlePrint() {
            // Membuka dialog cetak
            window.print();

            // Setelah dialog cetak ditutup, kembali ke halaman sebelumnya
            setTimeout(() => {
                window.close();
            }, 500); // Tambahkan sedikit jeda untuk memastikan dialog selesai ditutup
        }
    </script>
    <link rel="stylesheet" href="../bootstrap/css/printer.css">
</head>

<body onload="handlePrint()">
    <h1 align=center>LAPORAN <br>HASIL BELAJAR PESERTA DIDIK <br> SEKOLAH MENENGAH KEJURUAN (SMK)</h1>
    <center>
        <img width='170px' src='<?php echo $logo_path; ?>'><br><br><br><br><br><br><br><br>
        Nama Siswa :<br>
        <h3 style='border:1px solid #000; width:82%; padding:6px'><?php echo $s['nama']; ?></h3><br><br>

        NIS / NISN<br>
        <h3 style='border:1px solid #000; width:82%; padding:3px'><?php echo "$s[nipd] / $s[nisn]"; ?></h3><br><br><br><br><br><br>

        <p style='font-size:28px; font-weight:bold;'>YAYASAN WAKAF ISLAM DIPONEGORO
            <br style='font-size:20px; font-weight:bold;'><?php echo strtoupper($identitas['nama_sekolah']); ?>
            <br>
            <span style='font-size:11px; font-weight:normal; font-style: italic;'>
            Alamat : <?php echo $identitas['alamat_sekolah']; ?> Telp . <?php echo $identitas['no_telpon']; ?>
            <br>
            Kecamatan : <?php echo $identitas['kecamatan']; ?> Kabupaten : <?php echo $identitas['kabupaten_kota']; ?> Kodepos : <?php echo $identitas['kode_pos']; ?> Email : <?php echo $identitas['email']; ?>
            </span>
        </p>
    </center>
</body>

</html>