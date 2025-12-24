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
        }

        /* kolom titik dua dipersempit */
        .col-sep {
            width: 10px;
            text-align: center;
            font-weight: bold;
            padding: 0 8px;
        }

        .col-val {
            width: 44%;
        }

        .col-unit {
            width: 15%;
        }

        /* ===== UTILITAS ===== */
        .no-border td {
            border: none;
            padding: 2px;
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


<body>

    <h3>LEMBAR BUKU INDUK SISWA</h3>

    <!-- IDENTITAS SISWA -->
    <table class="no-border">
        <tr>
            <td width="20%">NIS</td>
            <td width="30%">: 2223.6029</td>
            <td width="20%">NISN</td>
            <td width="30%">: 0073831148</td>
        </tr>
    </table>

    <br>
    <!-- ================= HALAMAN 1 ================= -->
    <table>

        <!-- A -->
        <tr>
            <td colspan="4" class="section-title">A. KETERANGAN PESERTA DIDIK</td>
        </tr>

        <tr>
            <td class="col-label">1 a. Nama Lengkap</td>
            <td class="col-sep">:</td>
            <td class="col-val">TRI NURASIH</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Nama Panggilan</td>
            <td class="col-sep">:</td>
            <td class="col-val">TRI</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">2 Jenis Kelamin</td>
            <td class="col-sep">:</td>
            <td class="col-val">Perempuan</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">3 a. Tempat Lahir</td>
            <td class="col-sep">:</td>
            <td class="col-val">Brebes</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Tanggal Lahir</td>
            <td class="col-sep">:</td>
            <td class="col-val">04 April 2007</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">4 Agama</td>
            <td class="col-sep">:</td>
            <td class="col-val">Islam</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">5 Kewarganegaraan</td>
            <td class="col-sep">:</td>
            <td class="col-val">WNI</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">6 Anak ke</td>
            <td class="col-sep">:</td>
            <td class="col-val">1</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">7 Jumlah Saudara Kandung</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">8 Jumlah Saudara Tiri</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">9 Jumlah Saudara Angkat</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">10 Anak Yatim/Yatim Piatu</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">11 Bahasa sehari-hari</td>
            <td class="col-sep">:</td>
            <td class="col-val">Jawa</td>
            <td></td>
        </tr>


        <!-- B -->
        <tr>
            <td colspan="4" class="section-title">
                B. KETERANGAN TEMPAT TINGGAL
            </td>
        </tr>

        <tr>
            <td class="col-no">12</td>
            <td class="col-label">Alamat</td>
            <td class="col-sep">:</td>
            <td class="col-val">Jalan</td>
            <td class="col-sep">:</td>
            <td class="col-val">Prapag Kidul</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">RT/RW</td>
            <td class="col-sep">:</td>
            <td class="col-val">3 / 5</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Desa</td>
            <td class="col-sep">:</td>
            <td class="col-val">Prapag Kidul</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Kecamatan</td>
            <td class="col-sep">:</td>
            <td class="col-val">Kec. Losari</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Kabupaten</td>
            <td class="col-sep">:</td>
            <td class="col-val">Kab. Brebes</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Provinsi</td>
            <td class="col-sep">:</td>
            <td class="col-val">Jawa Tengah</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label"></td>
            <td class="col-sep"></td>
            <td class="col-val">Kode Pos</td>
            <td class="col-sep">:</td>
            <td class="col-val">52255</td>
        </tr>

        <tr>
            <td class="col-no"></td>
            <td class="col-label">Nomor Telepon/HP</td>
            <td class="col-sep">:</td>
            <td class="col-val">0859121481224</td>
            <td></td>
            <td></td>
        </tr>


        <!-- C -->
        <tr>
            <td colspan="4" class="section-title">
                C. KETERANGAN KESEHATAN
            </td>
        </tr>

        <tr>
            <td class="col-label">Golongan Darah</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">Penyakit yang Pernah Diderita</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">Kelainan Jasmani</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">a. Tinggi Badan</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td class="col-unit">cm</td>
        </tr>

        <tr>
            <td class="col-label">b. Berat Badan</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td class="col-unit">kg</td>
        </tr>

        <tr>
            <td colspan="4" class="section-title">
                D. KETERANGAN PENDIDIKAN
            </td>
        </tr>
        <tr>
            <td class="col-label">1 a. Sekolah Asal</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Tanggal & Nomor Ijazah</td>
            <td class="col-sep">:</td>
            <td class="col-val">00 Januari 1900</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;c. Lama Belajar</td>
            <td class="col-sep">:</td>
            <td class="col-val">0</td>
            <td>tahun</td>
        </tr>
    </table>

    <div class="page-break"></div>
    <table>
        <tr>
            <td colspan="4" class="section-title">E. KETERANGAN PERKEMBANGAN</td>
        </tr>

        <tr>
            <td class="col-label">1 Menerima Beasiswa</td>
            <td class="col-sep">:</td>
            <td class="col-val">Tahun ___ / TK ___ dari ___</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;</td>
            <td class="col-sep"></td>
            <td class="col-val">Tahun ___ / TK ___ dari ___</td>
            <td></td>
        </tr>
        <tr>
            <td colspan="4" class="section-title">F. MENINGGALKAN SEKOLAH</td>
        </tr>

        <tr>
            <td class="col-label">1 a. Tanggal</td>
            <td class="col-sep">:</td>
            <td class="col-val">-</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Alasan</td>
            <td class="col-sep">:</td>
            <td class="col-val">-</td>
            <td></td>
        </tr>

        <tr>
            <td colspan="4" class="section-title">G. SETELAH SELESAI PENDIDIKAN</td>
        </tr>

        <tr>
            <td class="col-label">1 Melanjutkan ke</td>
            <td class="col-sep">:</td>
            <td class="col-val">-</td>
            <td></td>
        </tr>

        <tr>
            <td class="col-label">2 a. Tanggal Mulai Bekerja</td>
            <td class="col-sep">:</td>
            <td class="col-val">-</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;b. Nama Perusahaan</td>
            <td class="col-sep">:</td>
            <td class="col-val">-</td>
            <td></td>
        </tr>
        <tr>
            <td class="col-label">&nbsp;&nbsp;&nbsp;c. Penghasilan</td>
            <td class="col-sep">:</td>
            <td class="col-val">-</td>
            <td></td>
        </tr>

    </table>


</body>

</html>