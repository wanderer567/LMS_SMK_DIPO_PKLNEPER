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
    <style>
        @media print {
            @page {
                margin: 3cm;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body onload="handlePrint()" style="margin: 0; padding: 0; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <h1 align=center style="margin-top: 0;">LAPORAN <br>HASIL BELAJAR PESERTA DIDIK <br> SEKOLAH MENENGAH KEJURUAN (SMK)</h1>
    
    <div style="text-align: center; margin: 20px 0;">
        <img width='170px' src='<?php echo $logo_path; ?>' style="display: block; margin: 0 auto;">
    </div>
    
    <div style="text-align: center; margin: 30px 0;">
        <div style="margin-bottom: 20px;">
            <span style="font-size: 16px; display: block; margin-bottom: 5px;">Nama Siswa :</span>
            <h3 style='border:1px solid #000; width:400px; padding:10px; margin: 0 auto;'><?php echo $s['nama']; ?></h3>
        </div>

        <div>
            <span style="font-size: 16px; display: block; margin-bottom: 5px;">NIS / NISN</span>
            <h3 style='border:1px solid #000; width:400px; padding:8px; margin: 0 auto;'><?php echo "$s[nipd] / $s[nisn]"; ?></h3>
        </div>
    </div>

    <center>
        <p style='font-size:28px; font-weight:bold;'>YAYASAN WAKAF ISLAM DIPONEGORO
            <br style='font-size:20px; font-weight:bold;'><?php echo strtoupper($identitas['nama_sekolah']); ?>
            <br>
            <span style='font-size:14px; font-weight:normal; font-style: italic;'>
            Alamat : <?php echo $identitas['alamat_sekolah']; ?> Telp . <?php echo $identitas['no_telpon']; ?>
            <br>
            <?php echo $identitas['kecamatan']; ?> - <?php echo $identitas['kabupaten_kota']; ?> <?php echo $identitas['kode_pos']; ?> Email : <?php echo $identitas['email']; ?>
            </span>
        </p>
    </center>
</body>

</html>