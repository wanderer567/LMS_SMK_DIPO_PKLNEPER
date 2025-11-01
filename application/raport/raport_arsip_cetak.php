<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai - SMK Islam Diponegoro Losari</title>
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

        // Ambil NISN dari URL
        $nisn = isset($_GET['id']) ? mysql_real_escape_string($_GET['id']) : '';
        if (empty($nisn)) {
            echo "<p style='color:red;'>NISN tidak ditemukan di URL.</p>";
            exit;
        }

        // Hilangkan mode ONLY_FULL_GROUP_BY
        mysql_query("SET SESSION sql_mode = (SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        // Ambil data nilai, kelompok mapel, dan rata-rata nilai_akhir
        $query = "SELECT 
                    s.*,
                    mp.namamatapelajaran,
                    km.nama_kelompok_mata_pelajaran,
                    jp.id_tahun_akademik,
                    ROUND(AVG(np.nilai_akhir), 2) AS nilai_rata,
                    (
                        SELECT COUNT(DISTINCT mp2.kode_pelajaran)
                        FROM rb_nilai_pengetahuan AS np2
                        JOIN rb_jadwal_pelajaran AS jp2 ON np2.kodejdwl = jp2.kodejdwl
                        JOIN rb_mata_pelajaran AS mp2 ON jp2.kode_pelajaran = mp2.kode_pelajaran
                        WHERE jp2.id_tahun_akademik = jp.id_tahun_akademik
                        AND np2.nisn = s.nisn
                    ) AS jumlah_mapel
                FROM rb_nilai_pengetahuan AS np
                JOIN rb_jadwal_pelajaran AS jp ON np.kodejdwl = jp.kodejdwl
                JOIN rb_mata_pelajaran AS mp ON jp.kode_pelajaran = mp.kode_pelajaran
                JOIN rb_kelompok_mata_pelajaran AS km ON mp.id_kelompok_mata_pelajaran = km.id_kelompok_mata_pelajaran
                JOIN rb_siswa AS s ON np.nisn = s.nisn
                WHERE s.nisn = '$nisn'
                GROUP BY s.nisn, jp.id_tahun_akademik, km.id_kelompok_mata_pelajaran, mp.kode_pelajaran
                HAVING jumlah_mapel = 6
                ORDER BY jp.id_tahun_akademik, km.nama_kelompok_mata_pelajaran, mp.namamatapelajaran
;

        $result = mysql_query($query);

        if (!$result) {
            die('Query Error: ' . mysql_error());
        }

        if (mysql_num_rows($result) == 0) {
            echo "<p>Tidak ada data nilai untuk NISN <b>$nisn</b> dengan jumlah mapel tepat 6.</p>";
            exit;
        }

        $current_tahun = '';
        $current_kelompok = '';
        $no = 1;

        while ($row = mysql_fetch_array($result)) {

            // Header baru setiap ganti tahun akademik
            if ($current_tahun != $row['id_tahun_akademik']) {
                if ($current_tahun != '') {
                    echo "</table><br>";
                }

                echo "<h3>Nama: {$row['nama_lengkap']} (NISN: {$row['nisn']})</h3>";
                echo "<p><b>Tahun Akademik:</b> {$row['id_tahun_akademik']}</p>";

                $current_tahun = $row['id_tahun_akademik'];
            }

            // Header baru setiap ganti kelompok mapel
            if ($current_kelompok != $row['nama_kelompok_mata_pelajaran']) {
                if ($current_kelompok != '') {
                    echo "</table><br>";
                }

                echo "<h4>Kelompok: {$row['nama_kelompok_mata_pelajaran']}</h4>";
                echo "
        <table style='width:100%; border-collapse:collapse; font-size:12px;'>
            <tr>
                <th style='border:1px solid black; text-align:center;'>NO</th>
                <th style='border:1px solid black; text-align:center;'>MATA PELAJARAN</th>
                <th style='border:1px solid black; text-align:center;'>RATA-RATA NILAI</th>
            </tr>";

                $no = 1;
                $current_kelompok = $row['nama_kelompok_mata_pelajaran'];
            }

            echo "
    <tr>
        <td style='border:1px solid black; text-align:center;'>{$no}</td>
        <td style='border:1px solid black;'>{$row['namamatapelajaran']}</td>
        <td style='border:1px solid black; text-align:center;'>{$row['nilai_rata']}</td>
    </tr>";

            $no++;
        }

        // Tutup tabel terakhir
        if ($current_kelompok != '') {
            echo "</table>";
        }
        ?>


        <!-- SIGNATURE -->
        <div style="display:flex; justify-content:space-between; font-size:12px;">
            <div style="text-align:center; width:45%;">
                <p>Mengetahui,</p>
                <p>Wali Kelas</p>
                <div style="height:55px;"></div>
                <p style="text-decoration:underline; font-weight:bold;">Teguh Priyanto, S.Pd.</p>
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