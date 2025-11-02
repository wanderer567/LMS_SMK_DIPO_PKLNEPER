<!DOCTYPE html>
<html lang="id">

<?php
include "../../config/koneksi.php";
$iden = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));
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
                <img src="/logo-sekolah.jpg" alt="Logo Sekolah" style="width:75px; height:auto;">
                <div>
                    <h2 style="font-size:17px; font-weight:bold; margin:1px 0;">YAYASAN WAKAF ISLAM DIPONEGORO</h2>
                    <h3 style="font-size:15px; font-weight:bold; margin:1px 0;">SMK ISLAM DIPONEGORO LOSARI</h3>
                    <p style="font-size:11px; margin:1px 0;">Jln. Jendral Sudirman No. 34 Telp. (0231) 8835558 Losari – Brebes 52255</p>
                    <p style="font-size:11px; margin:1px 0;">Email: smki.diponegoro@gmail.com | Website: smkisdip.mysch.id</p>
                    <p style="font-size:11px; margin:1px 0;">NPSN: 69968899 | NSS: 402032910097</p>
                </div>
            </div>
        </div>

        <!-- TITLE -->
        <div style="text-align:center; margin:18px 0;">
            <h1 style="font-size:17px; font-weight:bold; text-decoration:underline; margin-bottom:3px;">TRANSKRIP NILAI</h1>
            <p style="font-size:12px;">Nomor 400.3.14.5/125/SMKID/VI/2025</p>
        </div>

        <!-- STUDENT INFO -->
        <div style="margin:10px 0 18px; font-size:12px; line-height:1.3;">
            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:200px;">Satuan Pendidikan</td>
                    <td style="width:10px;">:</td>
                    <td>SMK Islam Diponegoro Losari</td>
                </tr>
                <tr>
                    <td>Nomor Pokok Sekolah Nasional</td>
                    <td>:</td>
                    <td>69968899</td>
                </tr>
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td>ABDUL RISKI</td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>:</td>
                    <td>Brebes, 27 Maret 2006</td>
                </tr>
                <tr>
                    <td>Nomor Induk Siswa Nasional</td>
                    <td>:</td>
                    <td>0067378030</td>
                </tr>
                <tr>
                    <td>Nomor Ijazah</td>
                    <td>:</td>
                    <td>141202510459057</td>
                </tr>
                <tr>
                    <td>Tanggal Kelulusan</td>
                    <td>:</td>
                    <td>5 Mei 2025</td>
                </tr>
                <tr>
                    <td>Program Keahlian</td>
                    <td>:</td>
                    <td>Teknik Otomotif</td>
                </tr>
                <tr>
                    <td>Konsentrasi Keahlian</td>
                    <td>:</td>
                    <td>Teknik Sepeda Motor</td>
                </tr>
            </table>
        </div>


        <?php
        include "../../config/koneksi.php";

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
-- paksa urutan: Kelompok Umum -> Muatan Lokal -> Kejuruan
ORDER BY 
    FIELD(TRIM(km.nama_kelompok_mata_pelajaran), 'Kelompok Umum', 'Muatan Lokal', 'Kejuruan'),
    km.jenis_kelompok_mata_pelajaran ASC,
    mp.namamatapelajaran ASC
";

        $result = mysql_query($query);
        if (!$result) {
            die('Query Error: ' . mysql_error());
        }

        if (mysql_num_rows($result) == 0) {
            echo "<p>Tidak ada data nilai untuk NISN <b>{$nisn}</b>.</p>";
            exit;
        }

        // ambil satu baris untuk info siswa lalu kembalikan pointer
        $first_row = mysql_fetch_assoc($result);
        echo "<h3>Nama: " . htmlspecialchars($first_row['nama_lengkap']) . " (NISN: " . htmlspecialchars($first_row['nisn']) . ")</h3>";
        mysql_data_seek($result, 0);

        echo "<table style='width:100%; border-collapse:collapse; font-size:12px;'>
<tr>
    <th style='border:1px solid black; text-align:center;'>NO</th>
    <th style='border:1px solid black; text-align:center;'>MATA PELAJARAN</th>
    <th style='border:1px solid black; text-align:center;'>RATA-RATA NILAI</th>
</tr>";

        $no = 1;
        $muatan_lokal = [];
        $kejuruan = [];
        $umum = [];

        // Pisahkan kelompok data (menggunakan compare case-insensitive & trim)
        while ($row = mysql_fetch_assoc($result)) {
            $kelompok = trim($row['nama_kelompok_mata_pelajaran']);
            if (strcasecmp($kelompok, 'Kejuruan') === 0) {
                $kejuruan[] = $row;
            } elseif (strcasecmp($kelompok, 'Muatan Lokal') === 0) {
                $muatan_lokal[] = $row;
            } else {
                $umum[] = $row;
            }
        }

        // =====================
        // TAMPILKAN KELOMPOK UMUM
        // =====================
        $current_kelompok = '';
        foreach ($umum as $row) {
            $nama_kel = $row['nama_kelompok_mata_pelajaran'];
            if ($current_kelompok != $nama_kel) {
                // header kelompok (mis. "A. Kelompok Umum")
                echo "<tr>
            <td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold; padding:6px;'>" .
                    htmlspecialchars($row['jenis_kelompok_mata_pelajaran']) . " " . htmlspecialchars($nama_kel) .
                    "</td>
        </tr>";
                $current_kelompok = $nama_kel;
            }

            echo "<tr>
        <td style='border:1px solid black; text-align:center;'>" . $no . "</td>
        <td style='border:1px solid black; padding-left:6px;'>" . htmlspecialchars($row['namamatapelajaran']) . "</td>
        <td style='border:1px solid black; text-align:center;'>" . htmlspecialchars($row['nilai_rata']) . "</td>
    </tr>";
            $no++;
        }

        // =====================
        // MUATAN LOKAL SETELAH UMUM
        // =====================
        if (!empty($muatan_lokal)) {
            // header Muatan Lokal tanpa nomor (kolom NO kosong)
            echo "<tr>
        <td style='border:1px solid black; text-align:center;'>&nbsp;</td>
        <td colspan='2' style='border:1px solid black; font-weight:bold; padding-left:15px;'>Muatan Lokal</td>
    </tr>";

            // sub-penomoran huruf: 'a', 'b', ...
            $sub_no = 'a';
            foreach ($muatan_lokal as $ml) {
                echo "<tr>
            <td style='border:1px solid black; text-align:center;'>&nbsp;</td>
            <td style='border:1px solid black; padding-left:30px;'>" . htmlspecialchars($sub_no) . ". " . htmlspecialchars($ml['namamatapelajaran']) . "</td>
            <td style='border:1px solid black; text-align:center;'>" . htmlspecialchars($ml['nilai_rata']) . "</td>
        </tr>";
                $sub_no++;
            }
            // $no tidak berubah di sini (penomoran utama tetap lanjut setelah muatan lokal)
        }

        // =====================
        // KELOMPOK KEJURUAN DI BAWAHNYA
        // =====================
        $current_kelompok = '';
        foreach ($kejuruan as $kj) {
            $nama_kel = $kj['nama_kelompok_mata_pelajaran'];
            if ($current_kelompok != $nama_kel) {
                echo "<tr>
            <td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold; padding:6px;'>" .
                    htmlspecialchars($kj['jenis_kelompok_mata_pelajaran']) . " " . htmlspecialchars($nama_kel) .
                    "</td>
        </tr>";
                $current_kelompok = $nama_kel;
            }

            echo "<tr>
        <td style='border:1px solid black; text-align:center;'>" . $no . "</td>
        <td style='border:1px solid black; padding-left:6px;'>" . htmlspecialchars($kj['namamatapelajaran']) . "</td>
        <td style='border:1px solid black; text-align:center;'>" . htmlspecialchars($kj['nilai_rata']) . "</td>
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
</body>

</html>