function render_transkrip_for($iden, $nisn)
{
    $id_safe = mysql_real_escape_string($nisn);

    // ambil data siswa
    $sql = "SELECT
        s.*,
        j.nama_jurusan,
        j.bidang_keahlian
    FROM rb_siswa s
    LEFT JOIN rb_jurusan j ON s.kode_jurusan = j.kode_jurusan
    WHERE s.nisn = '{$id_safe}'
    LIMIT 1";
    $siswa_query = mysql_query($sql) or die('Query Error (siswa): ' . mysql_error());
    $siswa = mysql_fetch_assoc($siswa_query);
    if (!$siswa) return "<p>Data siswa NISN $nisn tidak ditemukan.</p>";

    // ambil nilai
    mysql_query("SET SESSION sql_mode = (SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");
    $q = "
    SELECT 
        s.*,
        mp.kode_pelajaran,
        mp.namamatapelajaran,
        km.nama_kelompok_mata_pelajaran,
        km.jenis_kelompok_mata_pelajaran,
        ROUND(AVG(np.nilai_akhir), 2) AS nilai_rata
    FROM rb_nilai_pengetahuan AS np
    JOIN rb_jadwal_pelajaran AS jp ON np.kodejdwl = jp.kodejdwl
    JOIN rb_mata_pelajaran AS mp ON jp.kode_pelajaran = mp.kode_pelajaran
    JOIN rb_kelompok_mata_pelajaran AS km ON mp.id_kelompok_mata_pelajaran = km.id_kelompok_mata_pelajaran
    JOIN rb_siswa AS s ON np.nisn = s.nisn
    WHERE s.nisn = '$id_safe'
    GROUP BY mp.kode_pelajaran
    ORDER BY km.nama_kelompok_mata_pelajaran ASC, mp.namamatapelajaran ASC";
    $res = mysql_query($q);
    if (!$res) return "<p>Query nilai error: " . mysql_error() . "</p>";

    // kelompokkan (sesuai aturan baru)
    $umum = [];
    $muatan = [];
    $kejuruan = [];

    while ($r = mysql_fetch_assoc($res)) {
        $kel = strtolower(trim($r['nama_kelompok_mata_pelajaran']));
        if (strpos($kel, 'kejuruan') !== false || strpos($kel, 'pilihan') !== false) {
            // Mata Pelajaran Pilihan digabung ke Kejuruan
            $kejuruan[] = $r;
        } elseif (strpos($kel, 'muatan') !== false) {
            // Muatan Lokal tetap dipisah, tapi nanti ditempatkan di bawah Umum
            $muatan[] = $r;
        } else {
            $umum[] = $r;
        }
    }

    // mulai render
    ob_start();
?>
    <div style="max-width:210mm; margin:0 auto; background:white; padding:15px;">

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

        <!-- SISWA INFO -->
        <div style="margin:10px 0 18px; font-size:12px;">
            <table style="width:100%; border-collapse:collapse;">
                <tr><td style="width:200px;">Satuan Pendidikan</td><td>:</td><td><?php echo $iden['nama_sekolah']; ?></td></tr>
                <tr><td>Nomor Pokok Sekolah Nasional</td><td>:</td><td><?php echo $iden['npsn']; ?></td></tr>
                <tr><td>Nama Lengkap</td><td>:</td><td><?php echo $siswa['nama']; ?></td></tr>
                <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td><?php echo $siswa['tempat_lahir']; ?>, <?php echo tgl_indo($siswa['tanggal_lahir']); ?></td></tr>
                <tr><td>NISN</td><td>:</td><td><?php echo $siswa['nisn']; ?></td></tr>
                <tr><td>Program Keahlian</td><td>:</td><td><?php echo $siswa['nama_jurusan']; ?></td></tr>
                <tr><td>Konsentrasi Keahlian</td><td>:</td><td><?php echo $siswa['bidang_keahlian']; ?></td></tr>
            </table>
        </div>

        <!-- TABEL NILAI -->
        <table style="width:100%; border-collapse:collapse; font-size:14px; margin-bottom:18px;">
            <tr>
                <th style="border:1px solid black; text-align:center;">NO</th>
                <th style="border:1px solid black; text-align:center;">MATA PELAJARAN</th>
                <th style="border:1px solid black; text-align:center;">NILAI</th>
            </tr>
            <?php
            $no = 1;
            // UMUM
            $current_kelompok = '';
            foreach ($umum as $row) {
                if ($current_kelompok != $row['nama_kelompok_mata_pelajaran']) {
                    echo "<tr><td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold; padding:6px;'>{$row['jenis_kelompok_mata_pelajaran']}. {$row['nama_kelompok_mata_pelajaran']}</td></tr>";
                    $current_kelompok = $row['nama_kelompok_mata_pelajaran'];
                }
                echo "<tr><td style='border:1px solid black; text-align:center;'>{$no}</td><td style='border:1px solid black;'>{$row['namamatapelajaran']}</td><td style='border:1px solid black; text-align:center;'>{$row['nilai_rata']}</td></tr>";
                $no++;
            }

            // MUATAN LOKAL (sub dari umum)
            if (!empty($muatan)) {
                echo "<tr><td colspan='3' style='border:1px solid black; font-weight:bold; background:#f5f5f5; padding:6px;'>Muatan Lokal</td></tr>";
                foreach ($muatan as $ml) {
                    echo "<tr><td style='border:1px solid black; text-align:center;'>{$no}</td><td style='border:1px solid black; padding-left:25px;'>{$ml['namamatapelajaran']}</td><td style='border:1px solid black; text-align:center;'>{$ml['nilai_rata']}</td></tr>";
                    $no++;
                }
            }

            // KEJURUAN + PILIHAN (gabung)
            $current_kelompok = '';
            echo "<tr><td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold; padding:6px;'>B. Kelompok Kejuruan</td></tr>";
            foreach ($kejuruan as $kj) {
                echo "<tr><td style='border:1px solid black; text-align:center;'>{$no}</td><td style='border:1px solid black;'>{$kj['namamatapelajaran']}</td><td style='border:1px solid black; text-align:center;'>{$kj['nilai_rata']}</td></tr>";
                $no++;
            }
            ?>
        </table>

        <!-- TANDA TANGAN -->
        <div style="display:flex; justify-content:space-between; font-size:12px; margin-top:20px;">
            <div style="text-align:center; width:45%;"></div>
            <div style="text-align:center; width:45%;">
                <p>Kabupaten Brebes, <?php echo tgl_indo(date('Y-m-d')); ?></p>
                <p>Kepala Sekolah</p>
                <div style="height:55px;"></div>
                <p style="text-decoration:underline; font-weight:bold;">Aida Mawaddah, S.Si., M.Sc.</p>
            </div>
        </div>
    </div>
<?php
    return ob_get_clean();
}
