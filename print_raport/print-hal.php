<?php
session_start();
error_reporting(0);

include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";

$s = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa WHERE nisn='$_GET[id]'"));
$identitas = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));

$logo_path = !empty($identitas['logo']) ? "../images/logo/" . $identitas['logo'] : "logo.png";
?>
<html>

<head>
    <title>Cover Raport Siswa</title>

    <style>
        body {
            margin: 0;
            padding: 0;
        }

        /* HEADER naik ke atas */
        header {
            text-align: center;
            margin-top: 0;
            padding-top: 10px;
        }

        /* Konten utama tetap center */
        .content-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 150px); /* supaya footer tidak ketiban */
            text-align: center;
        }

        footer {
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
            margin-bottom: 0;
        }

        @media print {
            @page {
                margin: 0;
            }

            body {
                margin: 0;
                padding: 0;
            }

            footer {
                bottom: 0;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <h1>
            LAPORAN <br>
            HASIL BELAJAR PESERTA DIDIK <br>
            SEKOLAH MENENGAH KEJURUAN (SMK)
        </h1>
    </header>

    <!-- KONTEN UTAMA -->
    <div class="content-wrapper">

        <img src="<?php echo $logo_path; ?>" width="170" style="margin:20px 0;">

        <div style="margin: 20px 0;">
            <span style="font-size: 16px; display: block;">Nama Siswa :</span>
            <h3 style="border:1px solid #000; width:400px; padding:10px; margin:10px auto;">
                <?= $s['nama']; ?>
            </h3>
        </div>

        <div>
            <span style="font-size: 16px; display: block;">NIS / NISN :</span>
            <h3 style="border:1px solid #000; width:400px; padding:8px; margin:10px auto;">
                <?= $s['nipd'] . ' / ' . $s['nisn']; ?>
            </h3>
        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        <p style="font-size: 20px; font-weight: bold; margin-bottom: 5px;">
            YAYASAN WAKAF ISLAM DIPONEGORO <br>
            <?= strtoupper($identitas['nama_sekolah']); ?>
        </p>

        <p style="font-size: 14px; font-style: italic; margin-top: 0;">
            Alamat : <?= $identitas['alamat_sekolah']; ?> Telp. <?= $identitas['no_telpon']; ?> <br>
            <?= $identitas['kecamatan']; ?> - <?= $identitas['kabupaten_kota']; ?> <?= $identitas['kode_pos']; ?> |
            Email : <?= $identitas['email']; ?>
        </p>
    </footer>

</body>

</html>
