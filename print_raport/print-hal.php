<?php
session_start();
error_reporting(0);

include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";

// Data siswa
$s = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa WHERE nisn='$_GET[id]'"));

// Data identitas sekolah
$identitas = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));
$logo_path = !empty($identitas['logo']) ? "../images/logo/" . $identitas['logo'] : "logo.png";
?>
<!DOCTYPE html>
<html>

<head>
    <title>Cover Raport Siswa</title>

    <script>
        function handlePrint() {
            window.print();

            setTimeout(() => {
                window.close();
            }, 500);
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

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .box {
            border: 1px solid #000;
            width: 400px;
            margin: 0 auto;
            padding: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body onload="handlePrint()">

    <!-- Header Judul -->
    <h1 style="margin-top: 0;">
        LAPORAN <br>
        HASIL BELAJAR PESERTA DIDIK <br>
        SEKOLAH MENENGAH KEJURUAN (SMK)
    </h1>

    <!-- Logo Sekolah -->
    <div style="margin: 20px 0;">
        <img src="<?= $logo_path; ?>" width="170" style="display: block; margin: 0 auto;">
    </div>

    <!-- Data Siswa -->
    <div style="margin: 30px 0;">
        <div style="margin-bottom: 20px;">
            <span style="font-size: 16px; display: block; margin-bottom: 5px;">Nama Siswa :</span>
            <div class="box"><?= $s['nama']; ?></div>
        </div>

        <div>
            <span style="font-size: 16px; display: block; margin-bottom: 5px;">NIS / NISN :</span>
            <div class="box" style="padding: 8px;">
                <?= $s['nipd'] . " / " . $s['nisn']; ?>
            </div>
        </div>
    </div>

    <!-- Identitas Sekolah -->
    <p style="font-size: 28px; font-weight:bold;">
        YAYASAN WAKAF ISLAM DIPONEGORO <br>
        <?= strtoupper($identitas['nama_sekolah']); ?>
    </p>

    <p style="font-size: 14px; font-style: italic; margin-top: -10px;">
        Alamat : <?= $identitas['alamat_sekolah']; ?> Telp. <?= $identitas['no_telpon']; ?> <br>
        <?= $identitas['kecamatan']; ?> - <?= $identitas['kabupaten_kota']; ?> <?= $identitas['kode_pos']; ?> |
        Email : <?= $identitas['email']; ?>
    </p>

</body>

</html>
