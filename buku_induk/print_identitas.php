<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Identitas Buku Induk Siswa</title>

    <style>
        /* ===== SETTING HALAMAN CETAK ===== */
        @page {
            size: A4;
            margin: 1.5cm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 11px;
            color: #000;
        }

        h3 {
            text-align: center;
            margin-bottom: 10px;
        }

        /* ===== TABLE GLOBAL ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            /* table-layout: fixed; */
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: top;
            word-break: break-word;
        }

        /* ===== STRUKTUR KOLOM ===== */
        .col-label {
            width: 40%;
            border: 1px solid #000;
        }

        /* kolom titik dua dipersempit */
        .col-sep {
            width: 10px;
            text-align: center;
            font-weight: bold;
            /* padding: 0 8px; */
            border: none;
        }

        .col-val {
            width: 44%;
            border: 1px solid #000;

        }

        .col-unit {
            width: 15%;
            border: 1px solid #000;
        }

        .col-alamat {
            width: 20%;
            border: 1px solid #000;
        }

        /* ===== UTILITAS ===== */
        .no-border td {
            border: none;
            padding: 2px;
        }

        td {
            border: none;
        }

        .section-title {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        .center {
            text-align: center;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>


<?php
include '../config/koneksi.php';
$siswa = mysql_query("SELECT s.*, a.nama_agama FROM rb_siswa s LEFT JOIN rb_agama a ON s.id_agama = a.id_agama WHERE s.nisn = '" . $_GET['nisn'] . "'");
$row = mysql_fetch_array($siswa);


// var_dump('tes',$row);
?>

<body>

    <h3>LEMBAR BUKU INDUK SISWA</h3>

    <!-- IDENTITAS SISWA -->
    <table class="no-border">
        <tr>
            <td width="20%">NIS</td>
            <td width="30%">: <?php echo $row['nipd']; ?></td>
            <td width="20%">NISN</td>
            <td width="30%">: <?php echo $row['nisn']; ?></td>
        </tr>
    </table>

    <br>
    <!-- ================= HALAMAN 1 ================= -->
    <table style="width:100%; border-collapse:collapse;">

        <!-- A -->
        <colgroup>
            <col style="width:40%;"> <!-- Label -->
            <col style="width:2%;"> <!-- Titik dua (dipersempit) -->
            <col style="width:23%;"> <!-- Sub label / value -->
            <col style="width:35%;"> <!-- Value panjang -->
        </colgroup>
        <tr>
            <td colspan="4" class="section-title">
                A. KETERANGAN PESERTA DIDIK
            </td>
        </tr>

        <tr>
            <td class="col-label">1 a. Nama Lengkap</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama']; ?></td>
            <td class="col-val"></td>

            <!-- KOLOM FOTO & TTD -->
            <td rowspan="12" style="vertical-align:top; text-align:center;">
                <div style="
                border:1px solid #000;
                 width:120px;
            height:160px;
                display:flex;
                align-items:center;
                justify-content:center;
                margin-bottom:20px;
                font-size:14px;
            ">
                    Pas Foto<br>3 x 4
                </div>

                <div style="margin-top:40px;">
                    <div>Tanda Tangan</div>
                    <div style="margin-top:30px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Nama Panggilan</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama']; ?></td>

            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">2 Jenis Kelamin</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo ($row['id_jenis_kelamin'] == 1 ? 'Laki-laki' : ($row['id_jenis_kelamin'] == 2 ? 'Perempuan' : '')); ?></td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">3 a. Tempat Lahir</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['tempat_lahir']; ?></td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Tanggal Lahir</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo date('d F Y', strtotime($row['tanggal_lahir'])); ?></td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">4 Agama</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama_agama']; ?></td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">5 Kewarganegaraan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">6 Anak ke</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">7 Jumlah Saudara Kandung</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada</td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">8 Jumlah Saudara Tiri</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">9 Jumlah Saudara Angkat</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

        </tr>

        <tr>
            <td class="col-label">10 Anak Yatim/Yatim Piatu</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

        </tr>


        <tr>
            <td colspan="5" class="section-title">
                B. KETERANGAN TEMPAT TINGGAL
            </td>
        </tr>

        <tr>
            <td class="col-label">12 Alamat</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td class="col-val"></td>

            <!-- FOTO & TTD -->
            <td rowspan="11" style="vertical-align:top; text-align:center;">
                <div style="
            border:1px solid #000;
            width:120px;
            height:160px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 20px;
            font-size:13px;">
                    Pas Foto<br>3 x 4
                </div>

                <div style="margin-top:40px;">
                    <div>Tanda Tangan</div>
                    <div style="margin-top:30px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Jalan</td>
            <td class="col-alamat"><?php echo $row['alamat']; ?></td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">RT / RW</td>
            <td class="col-alamat"><?php echo $row['rt'] . '/' . $row['rw']; ?></td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Desa</td>
            <td class="col-alamat"><?php echo $row['kelurahan']; ?></td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Kecamatan</td>
            <td class="col-alamat"><?php echo $row['kecamatan']; ?></td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Kabupaten</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Provinsi</td>
            <td class="col-alamat">Belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Kode Pos</td>
            <td class="col-alamat"><?php echo $row['kode_pos']; ?></td>
        </tr>


        <tr>
            <td class="col-label">Nomor Telepon / HP</td>
            <td class="col-sep">:</td>
            <td class="col-val" colspan="2"><?php echo $row['no_hp']; ?></td>
        </tr>

        <tr>
            <td class="col-label">13 Tinggal bersama</td>
            <td class="col-sep">:</td>
            <td class="col-val" colspan="2"><?php echo $row['jenis_tinggal']; ?></td>
        </tr>

        <tr>
            <td class="col-label">14 Jarak ke sekolah</td>
            <td class="col-sep">:</td>
            <td class="col-val" colspan="2">Belum ada di db</td>
        </tr>





        <!-- C -->
        <!-- C -->
        <tr>
            <td colspan="4" class="section-title">
                C. KETERANGAN KESEHATAN
            </td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">15 Golongan Darah</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

            <!-- FOTO & TTD -->
            <td rowspan="5" style="vertical-align:top; text-align:center; padding-top:10px;">
                <div style="
            border:1px solid #000;
            width:120px;
            height:160px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            margin:0 auto 25px;
        ">
                    Pas Foto<br>3 x 4
                </div>

                <div>
                    <div>Tanda Tangan</div>
                    <div style="margin-top:35px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">16 Penyakit yang Pernah Diderita</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">17 Kelainan Jasmani</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">18 Keadaan Fisik</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Tinggi Badan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Berat Badan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

    </table>
    <div class="page-break"></div>

    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td colspan="4" class="section-title">
                D. KETERANGAN PENDIDIKAN
            </td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">19 Pendidikan Sebelumnya</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-val"></td>

            <!-- FOTO & TTD -->
            <td rowspan="12" style="vertical-align:top; text-align:center; padding-top:10px;">
                <div style="
            border:1px solid #000;
            width:120px;
            height:160px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            margin:0 auto 25px;
        ">
                    Pas Foto<br>3 x 4
                </div>

                <div>
                    <div>Tanda Tangan</div>
                    <div style="margin-top:35px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Sekolah Asal</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Tanggal dan Nomor Ijazah</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; c. Lama Belajar</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">20 Pindahan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Dari Sekolah</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Alasan</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">21 Diterima di Sekolah Ini</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Di Kelas</td>
            <td class="col-sep">:</td>
            <td class="col-val">X / Sepuluh</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Program Keahlian</td>
            <td class="col-sep">:</td>
            <td class="col-val">Perhotelan</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; c. Konsentrasi Keahlian</td>
            <td class="col-sep">:</td>
            <td class="col-val">Perhotelan</td>
        </tr>

        <tr class="row-fix">
            <td class="col-label">&nbsp;&nbsp;&nbsp; d. Tanggal</td>
            <td class="col-sep">:</td>
            <td class="col-val">17 Juli 2022</td>
        </tr>


    </table>

    <table style="width:100%; border-collapse:collapse;">
        <colgroup>
            <col style="width:40%;"> <!-- Label -->
            <col style="width:2%;"> <!-- Titik dua (dipersempit) -->
            <col style="width:23%;"> <!-- Sub label / value -->
            <col style="width:35%;"> <!-- Value panjang -->
        </colgroup>
        <tr>
            <td colspan="4" class="section-title">
                E. KETERANGAN ORANG TUA KANDUNG
            </td>
        </tr>

        <!-- ================= AYAH ================= -->
        <tr>
            <td class="col-label">22 Ayah Kandung</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td class="col-val"></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Nama</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama_ayah']; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Agama</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; c. Kewarganegaraan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; d. Pendidikan Terakhir</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['pendidikan_ayah']; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; e. Pekerjaan</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['pekerjaan_ayah']; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; f. Penghasilan per bulan</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['penghasilan_ayah']; ?></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; g. Alamat</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Jalan</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">RT / RW</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Desa</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Kecamatan</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Kabupaten</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Provinsi</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label"></td>
            <td class="col-sep">:</td>
            <td class="col-alamat" style="width:40px;">Kode Pos</td>
            <td class="col-alamat">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; h. Nomor Telepon / HP</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['no_telepon_ayah'] ? $row['no_telepon_ayah'] : 'belum ada di isi'; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; i. Keadaan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <!-- ================= IBU ================= -->
        <tr>
            <td class="col-label">23 Ibu Kandung</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td class="col-val"></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Nama</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama_ibu'] ? $row['nama_ibu'] : 'belum ada di isi'; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Agama</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; c. Kewarganegaraan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; d. Pendidikan Terakhir</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['pendidikan_ibu']; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; e. Pekerjaan</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['pekerjaan_ibu']; ?></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; f. Penghasilan per bulan</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['penghasilan_ibu']; ?></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; g. Alamat</td>
            <td class="col-sep">:</td>
            <td class="col-val">Jalan</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">RT / RW</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Desa</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Kecamatan</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Kabupaten</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Provinsi</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>
        <tr>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Kode Pos</td>
            <td class="col-unit">: belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; h. Nomor Telepon / HP</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['no_telepon_ibu'] ? $row['no_telepon_ibu'] : 'belum ada di isi'; ?></td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; i. Keadaan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>

    </table>

    <div class="page-break"></div>
    <table>
        <tr>
            <td colspan="4" class="section-title">
                F. KETERANGAN PERKEMBANGAN PESERTA DIDIK
            </td>
        </tr>

        <tr>
            <td class="col-label">24 Menerima Beasiswa</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Tahun</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td class="col-unit">/TK dari</td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Tahun</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td class="col-unit">/TK dari</td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; c. Tahun</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td class="col-unit">/TK dari</td>
        </tr>

        <tr>
            <td class="col-label">25 Meninggalkan Sekolah</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Tanggal</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Alasan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">26 Akhir Pendidikan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Tanggal</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Nomor Ijazah</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>

    </table>

    <table>
        <tr>
            <td colspan="4" class="section-title">
                G. KETERANGAN SETELAH SELESAI PENDIDIKAN
            </td>
        </tr>

        <tr>
            <td class="col-label">27 Melanjutkan ke</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-unit"></td>
        </tr>

        <tr>
            <td class="col-label">28 Bekerja</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-unit"></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; a. Tanggal Mulai Bekerja</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-unit"></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; b. Nama Perusahaan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>

            <td class="col-unit"></td>
        </tr>

        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp; c. Penghasilan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td class="col-unit"></td>
        </tr>

    </table>


</body>

</html>