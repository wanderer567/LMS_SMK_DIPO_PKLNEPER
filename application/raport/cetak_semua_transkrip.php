<?php
// cetak_transkrip_kelas_by_angkatan.php
// Cetak transkrip semua siswa untuk 1 kelas berdasarkan kode kelas (id) dan angkatan (angkatan)
// Contoh: ?id=05&angkatan=2025

date_default_timezone_set('Asia/Jakarta');
include "../../config/koneksi.php";

// ======================
// Helper format tanggal
// ======================
function tgl_indo($tanggal)
{
    if (empty($tanggal) || $tanggal == '0000-00-00') return '-';
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $p = explode('-', $tanggal);
    if (count($p) < 3) return $tanggal;
    return intval($p[2]) . ' ' . $bulan[intval($p[1])] . ' ' . intval($p[0]);
}

// ======================
// Ambil parameter
// ======================
$id_raw = isset($_GET['id']) ? trim($_GET['id']) : '';
$angkatan_raw = isset($_GET['angkatan']) ? trim($_GET['angkatan']) : '';

if ($id_raw === '' || $angkatan_raw === '') {
    echo "<p style='color:red;'>Parameter <b>id</b> (kode kelas) dan <b>angkatan</b> harus diberikan. Contoh: ?id=05&angkatan=2025</p>";
    exit;
}

$id = mysql_real_escape_string($id_raw);
$angkatan = mysql_real_escape_string($angkatan_raw);

// ======================
// Data identitas sekolah
// ======================
$iden_q = mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1");
$iden = $iden_q ? mysql_fetch_assoc($iden_q) : [];

// ======================
// Ambil semua siswa
// ======================
$siswa_q = mysql_query("
    SELECT s.* 
    FROM rb_siswa s
    WHERE s.kode_kelas = '$id'
      AND s.angkatan = '$angkatan'
    ORDER BY s.nama ASC
") or die('Query Error (siswa): ' . mysql_error());

if (mysql_num_rows($siswa_q) == 0) {
    echo "<p>Tidak ditemukan siswa untuk kelas <b>$id_raw</b> dan angkatan <b>$angkatan_raw</b>.</p>";
    exit;
}

// ======================
// Fungsi render per siswa
// ======================
function render_transkrip_for($iden, $nisn)
{
    $id_safe = mysql_real_escape_string($nisn);

    // Ambil data siswa
    $sql = "SELECT s.*, j.nama_jurusan, j.bidang_keahlian
            FROM rb_siswa s 
            LEFT JOIN rb_jurusan j ON s.kode_jurusan = j.kode_jurusan
            WHERE s.nisn = '$id_safe'
            LIMIT 1";
    $siswa_q = mysql_query($sql) or die('Query Error (siswa): ' . mysql_error());
    $siswa = mysql_fetch_assoc($siswa_q);

    if (!$siswa) return "<p>Data siswa NISN $nisn tidak ditemukan.</p>";

    // Ambil nilai siswa
    mysql_query("SET SESSION sql_mode = (SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");
    $q = "SELECT 
            s.*,
            mp.kode_pelajaran,
            mp.namamatapelajaran,
            km.nama_kelompok_mata_pelajaran,
            km.jenis_kelompok_mata_pelajaran,
            ROUND(AVG(np.nilai_akhir), 2) AS nilai_rata
        FROM rb_nilai_pengetahuan np
        JOIN rb_jadwal_pelajaran jp ON np.kodejdwl = jp.kodejdwl
        JOIN rb_mata_pelajaran mp ON jp.kode_pelajaran = mp.kode_pelajaran
        JOIN rb_kelompok_mata_pelajaran km ON mp.id_kelompok_mata_pelajaran = km.id_kelompok_mata_pelajaran
        JOIN rb_siswa s ON np.nisn = s.nisn
        WHERE s.nisn = '$id_safe'
        GROUP BY mp.kode_pelajaran
        ORDER BY km.nama_kelompok_mata_pelajaran ASC, mp.namamatapelajaran ASC";
    $res = mysql_query($q) or die('Query nilai error: ' . mysql_error());

    // Kelompokkan data
    $umum = [];
    $muatan = [];
    $kejuruan = [];

    while ($r = mysql_fetch_assoc($res)) {
        $kel = strtolower(trim($r['nama_kelompok_mata_pelajaran']));
        if (strpos($kel, 'kejuruan') !== false || strpos($kel, 'pilihan') !== false) {
            $kejuruan[] = $r; // gabung "pilihan" ke "kejuruan"
        } elseif (strpos($kel, 'muatan') !== false) {
            $muatan[] = $r; // muatan lokal nanti tampil di bawah umum
        } else {
            $umum[] = $r;
        }
    }

    // =======================
    // Render tampilan HTML
    // =======================
    $html = "<div style='max-width:210mm; margin:0 auto; background:white; padding:15px;'>
    <div style='text-align:center; border-bottom:2.5px solid black; padding-bottom:10px; margin-bottom:15px;'>
        <div style='display:flex; align-items:center; justify-content:center; gap:18px;'>
            <img src='../../files/logo.png' style='width:75px; height:auto;'>
            <div>
                <h2 style='font-size:17px; font-weight:bold; margin:1px 0;'>YAYASAN WAKAF ISLAM DIPONEGORO</h2>
                <h3 style='font-size:15px; font-weight:bold; margin:1px 0;'>" . strtoupper($iden['nama_sekolah']) . "</h3>
                <p style='font-size:11px; margin:1px 0;'>" . $iden['alamat_sekolah'] . " Telp. " . $iden['no_telpon'] . " " . $iden['kecamatan'] . " – " . $iden['kabupaten_kota'] . " " . $iden['kode_pos'] . "</p>
                <p style='font-size:11px; margin:1px 0;'>Email: " . $iden['email'] . " | Website: " . $iden['website'] . "</p>
                <p style='font-size:11px; margin:1px 0;'>NPSN: " . $iden['npsn'] . " | NSS: " . $iden['nss'] . "</p>
            </div>
        </div>
    </div>

    <div style='text-align:center; margin:18px 0;'>
        <h1 style='font-size:17px; font-weight:bold; text-decoration:underline;'>TRANSKRIP NILAI</h1>
        <p style='font-size:12px;'>Nomor 400.3.14.5/125/SMKID/VI/" . date('Y') . "</p>
    </div>

    <div style='margin:10px 0 18px; font-size:12px;'>
        <table style='width:100%; border-collapse:collapse;'>
            <tr><td style='width:200px;'>Satuan Pendidikan</td><td>:</td><td>{$iden['nama_sekolah']}</td></tr>
            <tr><td>NPSN</td><td>:</td><td>{$iden['npsn']}</td></tr>
            <tr><td>Nama Lengkap</td><td>:</td><td>{$siswa['nama']}</td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{$siswa['tempat_lahir']}, " . tgl_indo($siswa['tanggal_lahir']) . "</td></tr>
            <tr><td>NISN</td><td>:</td><td>{$siswa['nisn']}</td></tr>
            <tr><td>Program Keahlian</td><td>:</td><td>{$siswa['nama_jurusan']}</td></tr>
            <tr><td>Konsentrasi Keahlian</td><td>:</td><td>{$siswa['bidang_keahlian']}</td></tr>
        </table>
    </div>

    <table style='width:100%; border-collapse:collapse; font-size:14px;'>
        <tr>
            <th style='border:1px solid black; text-align:center;'>NO</th>
            <th style='border:1px solid black; text-align:center;'>MATA PELAJARAN</th>
            <th style='border:1px solid black; text-align:center;'>NILAI</th>
        </tr>";

    $no = 1;
    $current_kelompok = '';

    // === UMUM ===
    foreach ($umum as $row) {
        if ($current_kelompok != $row['nama_kelompok_mata_pelajaran']) {
            $html .= "<tr><td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold;'>{$row['jenis_kelompok_mata_pelajaran']}. {$row['nama_kelompok_mata_pelajaran']}</td></tr>";
            $current_kelompok = $row['nama_kelompok_mata_pelajaran'];
        }
        $html .= "<tr><td style='border:1px solid black; text-align:center;'>$no</td><td style='border:1px solid black;'>{$row['namamatapelajaran']}</td><td style='border:1px solid black; text-align:center;'>{$row['nilai_rata']}</td></tr>";
        $no++;
    }

    // === MUATAN LOKAL (sub dari umum) ===
    if (!empty($muatan)) {
        $html .= "<tr><td colspan='3' style='border:1px solid black; font-weight:bold; background:#f5f5f5;'>Muatan Lokal</td></tr>";
        foreach ($muatan as $ml) {
            $html .= "<tr><td style='border:1px solid black; text-align:center;'>$no</td><td style='border:1px solid black; padding-left:25px;'>{$ml['namamatapelajaran']}</td><td style='border:1px solid black; text-align:center;'>{$ml['nilai_rata']}</td></tr>";
            $no++;
        }
    }

    // === KEJURUAN (termasuk PILIHAN) ===
    if (!empty($kejuruan)) {
        $html .= "<tr><td colspan='3' style='border:1px solid black; background:#eee; font-weight:bold;'>B. Kelompok Kejuruan</td></tr>";
        foreach ($kejuruan as $kj) {
            $html .= "<tr><td style='border:1px solid black; text-align:center;'>$no</td><td style='border:1px solid black;'>{$kj['namamatapelajaran']}</td><td style='border:1px solid black; text-align:center;'>{$kj['nilai_rata']}</td></tr>";
            $no++;
        }
    }

    $html .= "</table>
        <div style='display:flex; justify-content:space-between; font-size:12px; margin-top:20px;'>
            <div style='text-align:center; width:45%;'></div>
            <div style='text-align:center; width:45%;'>
                <p>Kabupaten Brebes, " . tgl_indo(date('Y-m-d')) . "</p>
                <p>Kepala Sekolah</p>
                <div style='height:55px;'></div>
                <p style='text-decoration:underline; font-weight:bold;'>Aida Mawaddah, S.Si., M.Sc.</p>
            </div>
        </div>
    </div>";

    return $html;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Cetak Transkrip Kelas <?php echo htmlspecialchars($id_raw . ' - ' . $angkatan_raw); ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: white;
            color: black;
            padding: 15px;
        }

        .sheet {
            page-break-after: always;
            margin-bottom: 20px;
        }

        @media print {
            .no-print {
                display: none;
            }

            .sheet {
                page-break-after: always;
            }
        }
    </style>
</head>

<body>
    <div style="margin-bottom:12px;" class="no-print">
        <button onclick="window.print()">Print</button>
        <span style="margin-left:12px;">Cetak Transkrip Kelas <b><?php echo htmlspecialchars($id_raw); ?></b> — Angkatan <b><?php echo htmlspecialchars($angkatan_raw); ?></b></span>
    </div>

    <?php while ($s = mysql_fetch_assoc($siswa_q)) {
        echo '<div class="sheet">';
        echo render_transkrip_for($iden, $s['nisn']);
        echo '</div>';
    } ?>
</body>

</html>