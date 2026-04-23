<?php
require_once '../Classes/SimpleXLSX.php';
include '../config/koneksi.php';

use Shuchkin\SimpleXLSX;

// ================= VALIDASI =================
if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== 0) {
    echo "<script>alert('Upload gagal'); history.back();</script>";
    exit;
}

if (!isset($_GET['tgl']) || empty($_GET['tgl'])) {
    echo "Tanggal tidak ditemukan!";
    exit;
}

$file     = $_FILES['excel_file']['tmp_name'];
$tanggal  = mysql_real_escape_string($_GET['tgl']);
$kodejdwl_param = mysql_real_escape_string($_GET['kodejdwl']);
$jam_param      = mysql_real_escape_string($_GET['jam']);

// ================= FLAG GURU =================
$absensi_guru_done = false;

// ================= TAHUN AKADEMIK =================
$tahun = mysql_fetch_array(mysql_query("
SELECT * FROM rb_tahun_akademik 
ORDER BY id_tahun_akademik DESC LIMIT 1
"));
$id_tahun_akademik = $tahun['id_tahun_akademik'];

if ($xlsx = SimpleXLSX::parse($file)) {

    $rows = $xlsx->rows();

    for ($i = 1; $i < count($rows); $i++) {

        // ================= MAPPING =================
        $kodejdwl = mysql_real_escape_string($rows[$i][0]);
        $nisn     = mysql_real_escape_string($rows[$i][1]);

        // ================= VALIDASI KEHADIRAN =================
        $kehadiran_raw = isset($rows[$i][3]) ? strtoupper(trim($rows[$i][3])) : '';
        $allowed = array('H','I','S','A');

        if (in_array($kehadiran_raw, $allowed)) {
            $kehadiran = mysql_real_escape_string($kehadiran_raw);
        } else {
            // Only alert if the value is not empty and not a case-insensitive match
            if ($kehadiran_raw !== '') {
                echo "<script>alert('Kode kehadiran yang diperbolehkan hanya huruf H, I, S, A. Periksa Kembali Data Anda'); history.back();</script>";
                exit;
            }
            // If empty or only case difference, treat as valid and set NULL
            $kehadiran = NULL;
        }

        // ================= VALIDASI NILAI =================
        $raw_sikap = isset($rows[$i][4]) ? trim($rows[$i][4]) : '';
        $raw_pengetahuan = isset($rows[$i][5]) ? trim($rows[$i][5]) : '';
        $raw_keterampilan = isset($rows[$i][6]) ? trim($rows[$i][6]) : '';

        $sikap = is_numeric($raw_sikap) ? $raw_sikap : NULL;
        $pengetahuan = is_numeric($raw_pengetahuan) ? $raw_pengetahuan : NULL;
        $keterampilan = is_numeric($raw_keterampilan) ? $raw_keterampilan : NULL;

        if ($kodejdwl == '' || $nisn == '') continue;

        // ================= TOTAL =================
        $s = ($sikap !== NULL) ? $sikap : 0;
        $p = ($pengetahuan !== NULL) ? $pengetahuan : 0;
        $k = ($keterampilan !== NULL) ? $keterampilan : 0;

        $total_nilai = round(($s + $p + $k) / 3);

        // ================= CEK DATA =================
        $cek = mysql_query("
            SELECT * FROM rb_absensi_siswa 
            WHERE kodejdwl='$kodejdwl' 
            AND nisn='$nisn' 
            AND tanggal='$tanggal'
        ");

        if (mysql_num_rows($cek) > 0) {

            mysql_query("
                UPDATE rb_absensi_siswa SET
                    kode_kehadiran=" . ($kehadiran !== NULL ? "'$kehadiran'" : "NULL") . ",
                    nilai_sikap=" . ($sikap !== NULL ? "'$sikap'" : "NULL") . ",
                    nilai_pengetahuan=" . ($pengetahuan !== NULL ? "'$pengetahuan'" : "NULL") . ",
                    nilai_keterampilan=" . ($keterampilan !== NULL ? "'$keterampilan'" : "NULL") . ",
                    total='$total_nilai',
                    id_tahun_akademik='$id_tahun_akademik'
                WHERE kodejdwl='$kodejdwl'
                AND nisn='$nisn'
                AND tanggal='$tanggal'
            ");

        } else {

            mysql_query("
                INSERT INTO rb_absensi_siswa VALUES (
                    NULL,
                    '$kodejdwl',
                    '$nisn',
                    " . ($kehadiran !== NULL ? "'$kehadiran'" : "NULL") . ",
                    " . ($sikap !== NULL ? "'$sikap'" : "NULL") . ",
                    " . ($pengetahuan !== NULL ? "'$pengetahuan'" : "NULL") . ",
                    " . ($keterampilan !== NULL ? "'$keterampilan'" : "NULL") . ",
                    '$total_nilai',
                    '$tanggal',
                    '$id_tahun_akademik',
                    NOW()
                )
            ");
        }

        // ================= ABSENSI GURU =================
        if (!$absensi_guru_done) {

            $getGuru = mysql_fetch_array(mysql_query("
                SELECT nip FROM rb_jadwal_pelajaran 
                WHERE kodejdwl='$kodejdwl_param'
            "));

            $nip = isset($getGuru['nip']) ? $getGuru['nip'] : '';
            $kdhadir = 'H';

            $cekGuru = mysql_query("
                SELECT * FROM rb_absensi_guru 
                WHERE kodejdwl='$kodejdwl_param' 
                AND tanggal='$tanggal'
            ");

            if (mysql_num_rows($cekGuru) == 0) {

                mysql_query("
                    INSERT INTO rb_absensi_guru 
                    VALUES (
                        NULL,
                        '$kodejdwl_param',
                        '$nip',
                        '$kdhadir',
                        '$jam_param',
                        '$tanggal',
                        NOW()
                    )
                ");
            }

            $absensi_guru_done = true;
        }
    }

    // ================= REDIRECT FIX =================
    $host = $_SERVER['HTTP_HOST'];

    echo "<script>
    document.location='https://$host/index.php?view=rekapsrl&id=".$_GET['kode_kelas']."&kd=".$_GET['pelajaran']."&idjr=".$_GET['kodejdwl']."&tgl=".$_GET['tgl']."&jam=".$_GET['jam']."&tahun=".$_GET['tahun']."&id_journal=".$_GET['id_journal']."&absen=true';
    </script>";

} else {
    echo "<script>alert('File tidak bisa dibaca'); history.back();</script>";
}