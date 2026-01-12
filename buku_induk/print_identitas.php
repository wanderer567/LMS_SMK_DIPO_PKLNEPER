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
            margin: 0;
            padding: 0;
        }

        h3 {
            text-align: center;
            margin-bottom: 10px;
            margin-top: 0;
        }

        /* ===== TABLE GLOBAL ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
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
            width: 38%;
            text-align: left;
            padding-left: 8px;
        }

        .col-sep {
            width: 2%;
            text-align: center;
            font-weight: bold;
            border-left: none;
            border-right: none;
        }

        .col-val {
            width: 60%;
            padding-left: 4px;
        }

        /* ===== UTILITAS ===== */
        .no-border td {
            border: none;
            padding: 2px 4px;
        }

        .section-title {
            font-weight: bold;
            background-color: #f2f2f2;
            text-align: center;
            padding: 6px;
        }

        .page-break {
            page-break-before: always;
        }

        /* ===== ALIGNMENT FIXES ===== */
        .row-fix {
            height: 25px;
        }

        .sub-label {
            padding-left: 20px !important;
        }

        /* ===== FOTO & TTD STYLING ===== */
        .foto-container {
            border: 1px solid #000;
            width: 120px;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 13px;
            text-align: center;
            line-height: 1.4;
        }

        .ttd-container {
            margin-top: 40px;
            text-align: center;
        }

        /* ===== STYLE KHUSUS ALAMAT ===== */
        .alamat-container {
            margin: 0;
            padding: 0;
        }

        .alamat-row {
            display: flex;
            align-items: center;
        }

        .alamat-label {
            width: 80px;
            padding-left: 20px;
        }

        .alamat-sep {
            width: 20px;
            text-align: center;
            font-weight: bold;
        }

        .alamat-value {
            flex: 1;
            padding-left: 4px;
        }
    </style>
</head>

<?php
include '../config/koneksi.php';
$siswa = mysql_query("SELECT s.*, a.nama_agama FROM rb_siswa s LEFT JOIN rb_agama a ON s.id_agama = a.id_agama WHERE s.nisn = '" . $_GET['nisn'] . "'");
$row = mysql_fetch_array($siswa);
?>

<body>

    <h3>LEMBAR BUKU INDUK SISWA</h3>

    <!-- IDENTITAS SISWA -->
    <table class="no-border">
        <tr>
            <td width="15%">NIS</td>
            <td width="2%" style="text-align:center">:</td>
            <td width="33%"><?php echo $row['nipd']; ?></td>
            <td width="15%">NISN</td>
            <td width="2%" style="text-align:center">:</td>
            <td width="33%"><?php echo $row['nisn']; ?></td>
        </tr>
    </table>

    <br>

    <!-- ================= HALAMAN 1 ================= -->
    <table>
        <!-- A. KETERANGAN PESERTA DIDIK -->
        <tr>
            <td colspan="4" class="section-title">
                A. KETERANGAN PESERTA DIDIK
            </td>
        </tr>

        <tr>
            <td class="col-label">1 a. Nama Lengkap</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama']; ?></td>
            <td rowspan="12" style="vertical-align:top; text-align:center; width:35%">
                <div class="foto-container">
                    Pas Foto<br>3 x 4
                </div>
                <div class="ttd-container">
                    <div>Tanda Tangan</div>
                    <div style="margin-top:30px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr>
            <td class="col-label sub-label">b. Nama Panggilan</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama']; ?></td>
        </tr>

        <tr>
            <td class="col-label">2 Jenis Kelamin</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo ($row['id_jenis_kelamin'] == 1 ? 'Laki-laki' : ($row['id_jenis_kelamin'] == 2 ? 'Perempuan' : '')); ?></td>
        </tr>

        <tr>
            <td class="col-label">3 a. Tempat Lahir</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['tempat_lahir']; ?></td>
        </tr>

        <tr>
            <td class="col-label sub-label">b. Tanggal Lahir</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo date('d F Y', strtotime($row['tanggal_lahir'])); ?></td>
        </tr>

        <tr>
            <td class="col-label">4 Agama</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['nama_agama']; ?></td>
        </tr>

        <tr>
            <td class="col-label">5 Kewarganegaraan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">6 Anak ke</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">7 Jumlah Saudara Kandung</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada</td>
        </tr>

        <tr>
            <td class="col-label">8 Jumlah Saudara Tiri</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">9 Jumlah Saudara Angkat</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">10 Anak Yatim/Yatim Piatu</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <!-- B. KETERANGAN TEMPAT TINGGAL -->
        <tr>
            <td colspan="4" class="section-title">
                B. KETERANGAN TEMPAT TINGGAL
            </td>
        </tr>

        <!-- FORMAT KHUSUS UNTUK ALAMAT SESUAI GAMBAR -->
        <tr>
            <td class="col-label">12 Alamat</td>
            <td class="col-sep">:</td>
            <td colspan="2" style="padding: 0;">
                <table style="width:100%; border:none; border-collapse:collapse;">
                    <!-- Baris pertama: "Jalan" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">Jalan</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;"><?php echo $row['alamat']; ?></td>
                    </tr>
                    <!-- Baris kedua: "RT / RW" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">RT / RW</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;"><?php echo $row['rt'] . '/' . $row['rw']; ?></td>
                    </tr>
                    <!-- Baris ketiga: "Desa" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">Desa</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;"><?php echo $row['kelurahan']; ?></td>
                    </tr>
                    <!-- Baris keempat: "Kecamatan" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">Kecamatan</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;"><?php echo $row['kecamatan']; ?></td>
                    </tr>
                    <!-- Baris kelima: "Kabupaten" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">Kabupaten</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;">belum ada di db</td>
                    </tr>
                    <!-- Baris keenam: "Provinsi" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">Provinsi</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;">Belum ada di db</td>
                    </tr>
                    <!-- Baris ketujuh: "Kode Pos" -->
                    <tr style="border:none;">
                        <td style="width:80px; border:none; padding-left:20px;">Kode Pos</td>
                        <td style="width:20px; border:none; text-align:center; font-weight:bold;">:</td>
                        <td style="border:none;"><?php echo $row['kode_pos']; ?></td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td class="col-label">Nomor Telepon / HP</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['no_hp']; ?></td>
            <td rowspan="3" style="vertical-align:top; text-align:center; width:35%">
                <div class="foto-container">
                    Pas Foto<br>3 x 4
                </div>
                <div class="ttd-container">
                    <div>Tanda Tangan</div>
                    <div style="margin-top:30px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr>
            <td class="col-label">13 Tinggal bersama</td>
            <td class="col-sep">:</td>
            <td class="col-val"><?php echo $row['jenis_tinggal']; ?></td>
        </tr>

        <tr>
            <td class="col-label">14 Jarak ke sekolah</td>
            <td class="col-sep">:</td>
            <td class="col-val">Belum ada di db</td>
        </tr>

        <!-- C. KETERANGAN KESEHATAN -->
        <tr>
            <td colspan="4" class="section-title">
                C. KETERANGAN KESEHATAN
            </td>
        </tr>

        <tr>
            <td class="col-label">15 Golongan Darah</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td rowspan="5" style="vertical-align:top; text-align:center; width:35%">
                <div class="foto-container">
                    Pas Foto<br>3 x 4
                </div>
                <div class="ttd-container">
                    <div>Tanda Tangan</div>
                    <div style="margin-top:30px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr>
            <td class="col-label">16 Penyakit yang Pernah Diderita</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">17 Kelainan Jasmani</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">18 Keadaan Fisik</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label sub-label">a. Tinggi Badan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label sub-label">b. Berat Badan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td></td>
        </tr>
    </table>

    <!-- Sisanya tetap sama seperti kode sebelumnya -->
    <div class="page-break"></div>

    <!-- ================= HALAMAN 2 ================= -->
    <table>
        <!-- D. KETERANGAN PENDIDIKAN -->
        <tr>
            <td colspan="4" class="section-title">
                D. KETERANGAN PENDIDIKAN
            </td>
        </tr>

        <tr>
            <td class="col-label">19 Pendidikan Sebelumnya</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
            <td rowspan="12" style="vertical-align:top; text-align:center; width:35%">
                <div class="foto-container">
                    Pas Foto<br>3 x 4
                </div>
                <div class="ttd-container">
                    <div>Tanda Tangan</div>
                    <div style="margin-top:30px;">(.....................)</div>
                </div>
            </td>
        </tr>

        <tr>
            <td class="col-label sub-label">a. Sekolah Asal</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label sub-label">b. Tanggal dan Nomor Ijazah</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label sub-label">c. Lama Belajar</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label">20 Pindahan</td>
            <td class="col-sep">:</td>
            <td class="col-val">belum ada di db</td>
        </tr>

        <tr>
            <td class="col-label sub-label">a. Dari Sekolah</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
        </tr>

        <tr>
            <td class="col-label sub-label">b. Alasan</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
        </tr>

        <tr>
            <td class="col-label">21 Diterima di Sekolah Ini</td>
            <td class="col-sep">:</td>
            <td class="col-val"></td>
        </tr>

        <tr>
            <td class="col-label sub-label">a. Di Kelas</td>
            <td class="col-sep">:</td>
            <td class="col-val">X / Sepuluh</td>
        </tr>

        <tr>
            <td class="col-label sub-label">b. Program Keahlian</td>
            <td class="col-sep">:</td>
            <td class="col-val">Perhotelan</td>
        </tr>

        <tr>
            <td class="col-label sub-label">c. Konsentrasi Keahlian</td>
            <td class="col-sep">:</td>
            <td class="col-val">Perhotelan</td>
        </tr>

        <tr>
            <td class="col-label sub-label">d. Tanggal</td>
            <td class="col-sep">:</td>
            <td class="col-val">17 Juli 2022</td>
        </tr>
    </table>

<!-- E. KETERANGAN ORANG TUA KANDUNG -->
<table>
    <tr>
        <td colspan="4" class="section-title">
            E. KETERANGAN ORANG TUA KANDUNG
        </td>
    </tr>

    <!-- AYAH -->
    <tr>
        <td class="col-label">22 Ayah Kandung</td>
        <td class="col-sep">:</td>
        <td class="col-val"></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">a. Nama</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['nama_ayah']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">b. Agama</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">c. Kewarganegaraan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">d. Pendidikan Terakhir</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['pendidikan_ayah']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">e. Pekerjaan</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['pekerjaan_ayah']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">f. Penghasilan per bulan</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['penghasilan_ayah']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">g. Alamat</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Jalan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">RT / RW</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Desa</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Kecamatan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Kabupaten</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Provinsi</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Kode Pos</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">h. Nomor Telepon / HP</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['no_telepon_ayah'] ? $row['no_telepon_ayah'] : 'belum ada di isi'; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">i. Keadaan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <!-- IBU -->
    <tr>
        <td class="col-label">23 Ibu Kandung</td>
        <td class="col-sep">:</td>
        <td class="col-val"></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">a. Nama</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['nama_ibu'] ? $row['nama_ibu'] : 'belum ada di isi'; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">b. Agama</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">c. Kewarganegaraan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">d. Pendidikan Terakhir</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['pendidikan_ibu']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">e. Pekerjaan</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['pekerjaan_ibu']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">f. Penghasilan per bulan</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['penghasilan_ibu']; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">g. Alamat</td>
        <td class="col-sep">:</td>
        <td class="col-val">Jalan</td>
        <td class="col-val" style="width: 25%">: belum ada di db</td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">RT / RW</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Desa</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Kecamatan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Kabupaten</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Provinsi</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label" style="padding-left: 40px !important;">Kode Pos</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">h. Nomor Telepon / HP</td>
        <td class="col-sep">:</td>
        <td class="col-val"><?php echo $row['no_telepon_ibu'] ? $row['no_telepon_ibu'] : 'belum ada di isi'; ?></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">i. Keadaan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>
</table>

<div class="page-break"></div>

<!-- ================= HALAMAN 3 ================= -->
<!-- F. KETERANGAN PERKEMBANGAN PESERTA DIDIK -->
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
        <td class="col-label sub-label">a. Tahun</td>
        <td class="col-sep">:</td>
        <td class="col-val"></td>
        <td class="col-val" style="width: 25%">/TK dari</td>
    </tr>

    <tr>
        <td class="col-label sub-label">b. Tahun</td>
        <td class="col-sep">:</td>
        <td class="col-val"></td>
        <td class="col-val" style="width: 25%">/TK dari</td>
    </tr>

    <tr>
        <td class="col-label sub-label">c. Tahun</td>
        <td class="col-sep">:</td>
        <td class="col-val"></td>
        <td class="col-val" style="width: 25%">/TK dari</td>
    </tr>

    <tr>
        <td class="col-label">25 Meninggalkan Sekolah</td>
        <td class="col-sep">:</td>
        <td class="col-val"></td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">a. Tanggal</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">b. Alasan</td>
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
        <td class="col-label sub-label">a. Tanggal</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">b. Nomor Ijazah</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>
</table>

<!-- G. KETERANGAN SETELAH SELESAI PENDIDIKAN -->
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
        <td></td>
    </tr>

    <tr>
        <td class="col-label">28 Bekerja</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">a. Tanggal Mulai Bekerja</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">b. Nama Perusahaan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>

    <tr>
        <td class="col-label sub-label">c. Penghasilan</td>
        <td class="col-sep">:</td>
        <td class="col-val">belum ada di db</td>
        <td></td>
    </tr>
</table>

</body>

</html>