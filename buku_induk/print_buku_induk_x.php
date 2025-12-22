<?php
include "../config/koneksi.php";
$siswa = mysql_query("
    SELECT * 
    FROM rb_siswa a
    LEFT JOIN rb_kelas b ON a.kode_kelas=b.kode_kelas
    LEFT JOIN rb_jurusan c ON a.kode_jurusan=c.kode_jurusan
    WHERE a.nisn='$_GET[nisn]'
");
$r = mysql_fetch_array($siswa);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Buku Induk Siswa <?= $r['nama']; ?></title>

    <style>
        /* ================= GLOBAL ================= */
        body {
            font-family: "Times New Roman", serif;
            font-size: 11px;
            margin: 20px;
        }

        h3 {
            text-align: center;
            font-size: 14px;
            margin: 0;
        }

        /* ================= TABLE ================= */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: middle;
        }

        .no-border td {
            border: none;
            padding: 2px 4px;
        }

        /* ================= UTIL ================= */
        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        /* ================= SECTION ================= */
        .section {
            font-weight: bold;
            background: #f2f2f2;
        }

        /* ================= VERTICAL ================= */
        .vertical {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            text-align: center;
            padding: 4px 2px;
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

    <!-- ================= IDENTITAS ================= -->
    <table class="no-border">
        <tr>
            <td width="15%">Bidang Keahlian</td>
            <td width="35%">: <?= $r['kompetensi_umum']; ?></td>
            <td width="15%">Nama</td>
            <td width="35%">: <?= $r['nama']; ?></td>
        </tr>
        <tr>
            <td>Program Keahlian</td>
            <td>: <?= $r['nama_jurusan']; ?></td>
            <td>NIS / NISN</td>
            <td>: <?= $r['nipd'] . ' / ' . $r['nisn']; ?></td>
        </tr>
        <tr>
            <td>Konsentrasi</td>
            <td>: <?= $r['bidang_keahlian']; ?></td>
            <td>Tahun Ajaran</td>
            <td>: <?= $r['angkatan'] . ' / ' . ($r['angkatan'] + 1); ?></td>
        </tr>
    </table>

    <!-- ================= NILAI ================= -->
    <!-- <table>
        <tr>
            <th rowspan="2" width="4%">No</th>
            <th rowspan="2" width="26%">Mata Pelajaran</th>
            <th colspan="2">Semester 1 (Ganjil)</th>
            <th colspan="4">Semester 1 (Ganjil)</th>
            <th colspan="4">Semester 2 (Genap)</th>
        </tr>
        <tr>
            <th class="vertical">KKTP</th>
            <th>Nilai</th>
            <th colspan="2">Capaian Pembelajaran</th>
            <th class="vertical">KKTP</th>
            <th>Nilai</th>
            <th colspan="2">Capaian Pembelajaran</th>
        </tr>

        <tr>
            <td colspan="10" class="section">Kelompok Mata Pelajaran Umum</td>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Pendidikan Agama dan BP</td>
            <td class="center">75</td>
            <td class="center">80</td>
            <td colspan="2"></td>
            <td class="center">75</td>
            <td class="center">82</td>
            <td colspan="2"></td>
        </tr>

        <tr>
            <td colspan="10" class="section">Kelompok Mata Pelajaran Kejuruan</td>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Matematika</td>
            <td class="center">78</td>
            <td class="center">75</td>
            <td colspan="2"></td>
            <td class="center">80</td>
            <td class="center">75</td>
            <td colspan="2"></td>
        </tr>
    </table> -->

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

    <!-- ================= EKSTRAKURIKULER + KEPUTUSAN ================= -->
    <table>
        <tr>

            <!-- ===== KIRI ===== -->
            <td width="65.88%" style="border-top:none;" valign="top">
                <table>

                    <!-- <tr>
                        <td colspan="4" class="section">EKSTRAKURIKULER</td>
                    </tr> -->
                    <tr>
                        <th width="8%">No</th>
                        <th>Ekstrakurikuler</th>
                        <th width="18%">Semester 1</th>
                        <th width="18%">Semester 2</th>
                    </tr>
                    <?php for ($i = 1; $i <= 6; $i++) { ?>
                        <tr>
                            <td class="center"><?= $i ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    <?php } ?>

                    <tr>
                        <td colspan="4" class="section">KETIDAKHADIRAN</td>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Alasan Ketidakhadiran</th>
                        <th>Semester 1</th>
                        <th>Semester 2</th>
                    </tr>
                    <tr>
                        <td class="center">1</td>
                        <td>Sakit</td>
                        <td class="center">Hari</td>
                        <td class="center">Hari</td>
                    </tr>
                    <tr>
                        <td class="center">2</td>
                        <td>Izin</td>
                        <td class="center">Hari</td>
                        <td class="center">Hari</td>
                    </tr>
                    <tr>
                        <td class="center">3</td>
                        <td>Tanpa Keterangan</td>
                        <td class="center">Hari</td>
                        <td class="center">Hari</td>
                    </tr>

                </table>
            </td>

            <!-- ===== KANAN ===== -->
            <td width="35%" valign="top" style="padding-left:10px;border-top:none;">
                <table>
                    <tr>
                        <td style="padding:8px; border:none;">

                            <b>KEPUTUSAN :</b><br><br>
                            Berdasarkan hasil yang dicapai pada Semester 1 dan Semester 2,
                            peserta didik ditetapkan :
                            <br><br>

                            <b>NAIK / TINGGAL</b> ( .......... )
                            <br><br><br>

                            Brebes, .................... 20....
                            <br><br><br>

                            <div class="center">
                                Kepala Sekolah SMK<br><br><br><br>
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