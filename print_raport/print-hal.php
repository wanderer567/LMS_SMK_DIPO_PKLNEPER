<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
error_reporting(0);

include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";

$s = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa WHERE nisn='$_GET[id]'"));
$identitas = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));

$logo_path = !empty($identitas['logo']) ? "../images/logo/".$identitas['logo'] : "logo.png";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Raport Siswa</title>
    <link rel="stylesheet" href="../bootstrap/css/printer.css">

    <style>
        body {
            margin: 0;
            padding: 0;
        }

        @media print {
            @page {
                margin-top: 2.5cm;
                margin-bottom: 2.5cm;
                margin-left: 2cm;
                margin-right: 2cm;
            }
        }

        header {
            text-align: center;
            margin-top: 30px;
        }

        .content-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
            text-align: center;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 18px;
            padding-bottom: 40px;
        }

        .page-break { page-break-before: always; }
    </style>

    <script>
        function handlePrint() {
            window.print();
            setTimeout(() => { window.close(); }, 500);
        }
    </script>
</head>

<body onload="handlePrint()">

<!-- ============================= -->
<!--        COVER BARU            -->
<!-- ============================= -->

<header>
    <h1>
        LAPORAN <br>
        HASIL BELAJAR PESERTA DIDIK <br>
        SEKOLAH MENENGAH KEJURUAN (SMK)
    </h1>
</header>

<div class="content-wrapper">
    <img src="<?= $logo_path; ?>" width="170" style="margin:20px 0;">

    <div style="margin:20px 0;">
        <span style="font-size: 16px; display: block;">Nama Siswa :</span>
        <h3 style="border:1px solid #000; width:400px; padding:10px; margin:10px auto;">
            <?= $s['nama']; ?>
        </h3>
    </div>

    <div>
        <span style="font-size: 16px; display: block;">NIS / NISN :</span>
        <h3 style="border:1px solid #000; width:400px; padding:8px; margin:10px auto;">
            <?= $s['nipd'].' / '.$s['nisn']; ?>
        </h3>
    </div>
</div>

<footer>
    <p style="font-size: 20px; font-weight: bold; margin-bottom: 5px;">
        YAYASAN WAKAF ISLAM DIPONEGORO <br>
        <?= strtoupper($identitas['nama_sekolah']); ?>
    </p>

    <p style="font-style: italic; font-size: 18px; margin-top: 0;">
        Alamat : <?= $identitas['alamat_sekolah']; ?> Telp. <?= $identitas['no_telpon']; ?> <br>
        <?= $identitas['kecamatan']; ?> - <?= $identitas['kabupaten_kota']; ?> <?= $identitas['kode_pos']; ?> |
        Email : <?= $identitas['email']; ?>
    </p>
</footer>

<div class="page-break"></div>
