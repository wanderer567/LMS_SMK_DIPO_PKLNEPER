<!DOCTYPE html>
<html lang="id">

<?php
include "../../config/koneksi.php";
$iden = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));
$id = mysql_real_escape_string($_GET['id']);
$siswa = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa siswa LEFT JOIN rb_jurusan jurusan ON siswa.kode_jurusan = jurusan.kode_jurusan WHERE nisn = '$id' LIMIT 1"));

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai - <?php echo $iden['nama_sekolah']; ?></title>

</head>

<body style="font-family:'Times New Roman', Times, serif; background:white; color:black; padding:35px; font-size:12px;">

    <div style="max-width:210mm; margin:0 auto; background:white;">

        <!-- HEADER -->
        <div style="text-align:center; border-bottom:2.5px solid black; padding-bottom:10px; margin-bottom:15px;">
            <div style="display:flex; align-items:center; justify-content:center; gap:18px;">
                <img src="../../files/logo.png" alt="Logo Sekolah" style="width:75px; height:auto;">
                <div>
                    <h2 style="font-size:17px; font-weight:bold; margin:1px 0;">YAYASAN WAKAF ISLAM DIPONEGORO</h2>
                    <h3 style="font-size:15px; font-weight:bold; margin:1px 0;"><?php echo strtoupper($iden['nama_sekolah']); ?></h3>
                    <p style="font-size:11px; margin:1px 0;"><?php echo $iden['alamat_sekolah']; ?> Telp. <?php echo $iden['no_telpon']; ?> <?php echo $iden['kecamatan']; ?> – <?php echo $iden['kabupaten_kota']; ?> <?php echo $iden['kode_pos']; ?></p>
                    <p style="font-size:11px; margin:1px 0;">Email: <?php echo $iden['email']; ?> | Website: <?php echo $iden['website']; ?></p>
                    <p style="font-size:11px; margin:1px 0;">NPSN: <?php echo $iden['npsn']; ?> | NSS: <?php echo $iden['nss']; ?></p>
                </div>
            </div>
        </div>

        <!-- TITLE -->
        <div style="text-align:center; margin:18px 0;">
            <h1 style="font-size:17px; font-weight:bold; text-decoration:underline; margin-bottom:3px;">TRANSKRIP NILAI</h1>
            <p style="font-size:12px;">Nomor 400.3.14.5/125/SMKID/VI/<?php echo date('Y'); ?></p>
        </div>

        <!-- STUDENT INFO -->
        <div style="margin:10px 0 18px; font-size:12px; line-height:1.3;">
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:200px;">Satuan Pendidikan</td>
                    <td style="width:10px;">:</td>
                    <td><?php echo $iden['nama_sekolah']; ?></td>
                </tr>
                <tr>
                    <td>Nomor Pokok Sekolah Nasional</td>
                    <td>:</td>
                    <td><?php echo $iden['npsn']; ?></td>
                </tr>
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><?php echo $siswa['nama']; ?></td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>:</td>
                    <td><?php echo $siswa['tempat_lahir']; ?>, <?php echo date('d F Y', strtotime($siswa['tanggal_lahir'])); ?>
                    </td>
                </tr>
                <tr>
                    <td>Nomor Induk Siswa Nasional</td>
                    <td>:</td>
                    <td><?php echo $siswa['nisn']; ?></td>
                </tr>
                <tr>
                    <td>Nomor Ijazah</td>
                    <td>:</td>
                    <td>0000000000000</td>
                </tr>
                <tr>
                    <td>Tanggal Kelulusan</td>
                    <td>:</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Program Keahlian</td>
                    <td>:</td>
                    <td><?php echo $siswa['nama_jurusan']; ?></td>
                </tr>
                <tr>
                    <td>Konsentrasi Keahlian</td>
                    <td>:</td>
                    <td><?php echo $siswa['bidang_keahlian']; ?></td>
                </tr>
            </table>
        </div>


        <?php

        $nisn = isset($_GET['id']) ? mysql_real_escape_string($_GET['id']) : '';
        if (empty($nisn)) {
            echo "<p style='color:red;'>NISN tidak ditemukan di URL.</p>";
            exit;
        }

        mysql_query("SET SESSION sql_mode = (SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $query = "
SELECT 
    s.*,
    mp.kode_pelajaran,
    mp.namamatapelajaran,
    km.nama_kelompok_mata_pelajaran,
    km.jenis_kelompok_mata_pelajaran,
    ROUND(AVG(np.nilai_akhir), 0) AS nilai_rata
FROM rb_nilai_pengetahuan AS np
JOIN rb_jadwal_pelajaran AS jp ON np.kodejdwl = jp.kodejdwl
JOIN rb_mata_pelajaran AS mp ON jp.kode_pelajaran = mp.kode_pelajaran
JOIN rb_kelompok_mata_pelajaran AS km ON mp.id_kelompok_mata_pelajaran = km.id_kelompok_mata_pelajaran
JOIN rb_siswa AS s ON np.nisn = s.nisn
WHERE s.nisn = '$nisn'
GROUP BY mp.kode_pelajaran
ORDER BY km.nama_kelompok_mata_pelajaran ASC, mp.namamatapelajaran ASC
";

        $result = mysql_query($query);
        if (!$result) {
            die('Query Error: ' . mysql_error());
        }

        if (mysql_num_rows($result) == 0) {
            echo "<p>Tidak ada data nilai untuk NISN <b>$nisn</b>.</p>";
            exit;
        }

        $first_row = mysql_fetch_assoc($result);
        echo "<h3>Nama: {$first_row['nama_lengkap']} (NISN: {$first_row['nisn']})</h3>";
        mysql_data_seek($result, 0);


        echo "<table style='width:100%; border-collapse:collapse; font-size:14px;'>
<tr>
    <th style='border:1px solid black; text-align:center;'>NO</th>
    <th style='border:1px solid black; text-align:center;'>MATA PELAJARAN</th>
    <th style='border:1px solid black; text-align:center;'>NILAI</th>
</tr>";

        $no = 1;
        $umum = [];
        $muatan_lokal = [];
        $kejuruan = [];
        $pilihan = []; // untuk menampung mapel pilihan

        // === Pisahkan kelompok (tanpa pusing variasi nama) ===
        while ($row = mysql_fetch_assoc($result)) {
            $kel = strtolower(trim($row['nama_kelompok_mata_pelajaran']));

            // jika mengandung kata 'pilihan' atau 'pilih' -> masuk ke pilihan (jangan ditampilkan per-mapel)
            if (strpos($kel, 'pilihan') !== false || strpos($kel, 'pilih') !== false) {
                $pilihan[] = $row;
            }
            // jika kejuruan (tapi bukan 'pilihan') -> kejuruan
            elseif (strpos($kel, 'kejuruan') !== false) {
                $kejuruan[] = $row;
            }
            // muatan lokal
            elseif (strpos($kel, 'muatan') !== false) {
                $muatan_lokal[] = $row;
            }
            // sisanya dianggap umum
            else {
                $umum[] = $row;
            }
        }

        // =====================
        // KELOMPOK UMUM
        // =====================
        $current_kelompok = '';
        foreach ($umum as $row) {
            if ($current_kelompok != $row['nama_kelompok_mata_pelajaran']) {
                echo "<tr>
            <td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold;'>
                {$row['jenis_kelompok_mata_pelajaran']}. {$row['nama_kelompok_mata_pelajaran']}
            </td>
        </tr>";
                $current_kelompok = $row['nama_kelompok_mata_pelajaran'];
            }

            echo "<tr>
        <td style='border:1px solid black; text-align:center;'>{$no}</td>
        <td style='border:1px solid black;'>{$row['namamatapelajaran']}</td>
        <td style='border:1px solid black; text-align:center;'>{$row['nilai_rata']}</td>
    </tr>";
            $no++;
        }

        // =====================
        // MUATAN LOKAL (dipaksa muncul setelah umum)
        // =====================
        if (!empty($muatan_lokal)) {
            // header Muatan Lokal tanpa nomor (kolom NO kosong)
            echo "<tr>
        <td colspan='3' style='border:1px solid black; font-weight:bold; background:#f5f5f5; padding:6px;'>Muatan Lokal</td>
    </tr>";

            // penomoran sub a, b, c ... (NO utama dibiarkan kosong)
            $sub = 'a';
            foreach ($muatan_lokal as $ml) {
                echo "<tr>
            <td style='border:1px solid black; text-align:center;'>&nbsp;</td>
            <td style='border:1px solid black; padding-left:25px;'>{$sub}. {$ml['namamatapelajaran']}</td>
            <td style='border:1px solid black; text-align:center;'>{$ml['nilai_rata']}</td>
        </tr>";
                $sub++;
            }
            // jangan ubah $no di sini; $no hanya untuk penomoran utama
        }

        // =====================
        // KELOMPOK KEJURUAN (terakhir) + tampilkan rata-rata pilihan jika ada
        // =====================

        // Hitung rata-rata untuk kelompok PILIHAN (jika ada)
        $pilihan_avg = null;
        if (!empty($pilihan)) {
            $sum = 0;
            $cnt = 0;
            foreach ($pilihan as $p) {
                $sum += floatval($p['nilai_rata']);
                $cnt++;
            }
            if ($cnt > 0) $pilihan_avg = round($sum / $cnt, 2);
        }

        // Tampilkan header kejuruan sekali (jika ada data kejuruan atau pilihan)
        if (!empty($kejuruan) || $pilihan_avg !== null) {
            // tampilkan header kelompok kejuruan (pakai jenis dari first kejuruan jika ada, else default)
            $header_text = 'B. Kelompok Kejuruan';
            if (!empty($kejuruan) && !empty($kejuruan[0]['jenis_kelompok_mata_pelajaran'])) {
                $header_text = $kejuruan[0]['jenis_kelompok_mata_pelajaran'] . '. ' . $kejuruan[0]['nama_kelompok_mata_pelajaran'];
            }
            echo "<tr>
        <td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold; padding:6px;'>{$header_text}</td>
    </tr>";
        }

        // Tampilkan mapel kejuruan (yang bukan 'pilihan')
        $current_kelompok = '';
        foreach ($kejuruan as $kj) {
            if ($current_kelompok != $kj['nama_kelompok_mata_pelajaran']) {
                // already displayed header_text above, so don't duplicate per-sub-kelompok header
                $current_kelompok = $kj['nama_kelompok_mata_pelajaran'];
            }

            echo "<tr>
        <td style='border:1px solid black; text-align:center;'>{$no}</td>
        <td style='border:1px solid black;'>{$kj['namamatapelajaran']}</td>
        <td style='border:1px solid black; text-align:center;'>{$kj['nilai_rata']}</td>
    </tr>";
            $no++;
        }

        // Tampilkan 1 baris gabungan untuk Mata Pelajaran Pilihan (jika ada)
        if ($pilihan_avg !== null) {
            echo "<tr>
        <td style='border:1px solid black; text-align:center;'>{$no}</td>
        <td style='border:1px solid black;'><strong>Mata Pelajaran Pilihan</strong></td>
        <td style='border:1px solid black; text-align:center;'><strong>" . number_format($pilihan_avg, 2) . "</strong></td>
    </tr>";
            $no++;
        }

        echo "</table>";
        ?>









        <!-- SIGNATURE -->
        <div style="display:flex; justify-content:space-between; font-size:12px;">
            <div style="text-align:center; width:45%;">
                <!-- <p>Mengetahui,</p>
                <p>Wali Kelas</p>
                <div style="height:55px;"></div>
                <p style="text-decoration:underline; font-weight:bold;">Teguh Priyanto, S.Pd.</p> -->
            </div>
            <div style="text-align:center; width:45%;">
                <p>Kabupaten Brebes, 2 Juni 2025</p>
                <p>Kepala Sekolah</p>
                <div style="height:55px;"></div>
                <p style="text-decoration:underline; font-weight:bold;">Aida Mawaddah, S.Si., M.Sc.</p>
            </div>
        </div>

    </div>

    <script>
        window.print();
    </script>
</body>

</html>