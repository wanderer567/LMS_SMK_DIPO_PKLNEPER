<?php
include "../config/koneksi.php";
$siswa = mysql_query("SELECT * FROM rb_siswa a LEFT JOIN rb_kelas b ON a.kode_kelas=b.kode_kelas LEFT JOIN rb_jurusan c ON a.kode_jurusan=c.kode_jurusan WHERE a.nisn='$_GET[nisn]'");
$r = mysql_fetch_array($siswa);
// var_dump($r);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Buku Induk Siswa <?php echo $r[nama]; ?></title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 11px;
            margin: 20px;
        }

        h3 {
            text-align: center;
            margin: 0;
            font-size: 14px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: middle;
        }

        th {
            text-align: center;
            font-weight: bold;
        }

        .no-border td {
            border: none;
            padding: 2px 4px;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .section-title {
            background: #f2f2f2;
            font-weight: bold;
        }

        .vertical {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            /* biar bacanya dari bawah ke atas */
            text-align: center;
            vertical-align: middle;
            padding: 6px 2px;
        }

        @media print {
            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <h3>DATA NILAI SISWA SMK</h3>

    <!-- IDENTITAS -->
    <table class="no-border">
        <tr>
            <td width="15%">Bidang Keahlian</td>
            <td width="35%">: <?php echo $r[kompetensi_umum]; ?></td>
            <td width="15%">Nama</td>
            <td width="35%">: <?php echo $r[nama]; ?></td>
        </tr>
        <tr>
            <td>Program Keahlian</td>
            <td>: <?php echo $r[nama_jurusan]; ?></td>
            <td>NIS / NISN</td>
            <td>: <?php echo $r[nipd] . ' / ' . $r[nisn]; ?></td>
        </tr>
        <tr>
            <td>Konsentrasi</td>
            <td>: <?php echo $r[bidang_keahlian]; ?></td>
            <td>Tahun Ajaran</td>
            <td>: <?php echo ($r[angkatan] . ' - ' . ($r[angkatan] + 1)); ?></td>
        </tr>
    </table>

    <!-- NILAI RAPORT -->
    <table>
        <tr>
            <th rowspan="2" width="4%">No</th>
            <th rowspan="2" width="26%">Mata Pelajaran</th>
            <th colspan="2">KELAS</th>
            <th colspan="2">10 (Sepuluh)</th>
            <th colspan="2">SEMESTER</th>
            <th colspan="2">1 (Ganjil)</th>


            <th colspan="2">KELAS</th>
            <th colspan="2">10 (Sepuluh)</th>
            <th colspan="2">SEMESTER</th>
            <th colspan="2">2 (Genap)</th>
        </tr>
        <tr>
            <th class="vertical" width="6%" colspan="1">KKTP</th>
            <th width="6%">Nilai</th>
            <th width="24%" colspan="6">Capaian Pembelajaran</th>
            <th class="vertical" width="6%" colspan="1">KKTP</th>
            <th width="6%">Nilai</th>
            <th width="24%" colspan="6">Capaian Pembelajaran</th>
        </tr>

        <tr class="section-title">
            <td colspan="18">Kelompok Mata Pelajaran Umum</td>
        </tr>

        <tr>
            <td class="center">1</td>
            <td>Pendidikan Agama dan BP</td>
            <td class="center">75</td>
            <td class="center">80</td>
            <td colspan="6">asajshajsahsajsh</td>
            <td class="center">75</td>
            <td class="center">82</td>
            <td colspan="6">asajshajsahsajsh</td>

        </tr>

        <tr class="section-title">
            <td colspan="18">Kelompok Mata Pelajaran Kejuruan</td>
        </tr>

        <tr>
            <td class="center">1</td>
            <td>Matematika</td>
            <td class="center">78</td>
            <td class="center">75</td>
            <td colspan="6">asajshajsahsajsh</td>

            <td class="center">80</td>
            <td class="center">75</td>
            <td colspan="6">asajshajsahsajsh</td>

        </tr>
    </table>

    <table style="width:100%; border-collapse:collapse; margin:0;">
        <tr>

            <!-- ================= KIRI ================= -->
            <td width="65%" style="vertical-align:top; padding:0;">

                <table style="width:100%; border-collapse:collapse;">

                    <!-- ================= EKSTRAKURIKULER ================= -->
                    <tr>
                        <td colspan="4"
                            style="border-left:1px solid #000;
               border-right:1px solid #000;
               border-bottom:1px solid #000;
               font-weight:bold;
               padding:4px;">
                            EKSTRAKURIKULER
                        </td>
                    </tr>
                    <tr>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">No</th>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">Kegiatan</th>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">Semester 1</th>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">Semester 2</th>
                    </tr>

                    <tr>
                        <td style="border:1px solid #000; text-align:center;">1</td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">2</td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">3</td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">4</td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">5</td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">6</td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                        <td style="border:1px solid #000;"></td>
                    </tr>

                    <!-- ================= KETIDAKHADIRAN ================= -->
                    <tr>
                        <td colspan="4"
                            style="border-left:1px solid #000;
               border-right:1px solid #000;
               border-bottom:1px solid #000;
               font-weight:bold;
               padding:4px;">
                            KETIDAKHADIRAN
                        </td>
                    </tr>
                    <tr>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">No</th>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">Alasan</th>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">Semester 1</th>
                        <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000;">Semester 2</th>
                    </tr>

                    <tr>
                        <td style="border:1px solid #000; text-align:center;">1</td>
                        <td style="border:1px solid #000;">Sakit</td>
                        <td style="border:1px solid #000; text-align:center;">Hari</td>
                        <td style="border:1px solid #000; text-align:center;">Hari</td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">2</td>
                        <td style="border:1px solid #000;">Izin</td>
                        <td style="border:1px solid #000; text-align:center;">Hari</td>
                        <td style="border:1px solid #000; text-align:center;">Hari</td>
                    </tr>
                    <tr>
                        <td style="border:1px solid #000; text-align:center;">3</td>
                        <td style="border:1px solid #000;">Tanpa Keterangan</td>
                        <td style="border:1px solid #000; text-align:center;">Hari</td>
                        <td style="border:1px solid #000; text-align:center;">Hari</td>
                    </tr>

                    <!-- ================= FILLER ================= -->
                    <tr>
                        <td colspan="4"
                            style="border-left:1px solid #000;
               border-right:1px solid #000;
               border-bottom:1px solid #000;
               height:140px;">
                        </td>
                    </tr>

                </table>
            </td>

            <!-- ================= KANAN ================= -->
            <td width="35%" style="vertical-align:top; padding-left:10px;">

                <table style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td style="border:1px solid #000; vertical-align:top; padding:6px;">

                            <b>KEPUTUSAN :</b><br><br>
                            Berdasarkan hasil yang dicapai pada Semester 1 dan Semester 2,
                            peserta didik ditetapkan :
                            <br><br>

                            <b>NAIK / TINGGAL</b> ( &nbsp;&nbsp;&nbsp;&nbsp; )
                            <br><br><br>

                            Brebes, .................... 20....
                            <br><br><br>

                            <div style="text-align:center;">
                                Kepala Sekolah SMK<br><br><br><br><br>
                                <b>Aida Mawaddah, S.Si., M.Sc</b><br>
                                NIP. .....................................
                            </div>

                        </td>
                    </tr>
                </table>

            </td>

        </tr>
    </table>




</body>

</html>