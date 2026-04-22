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

$file = $_FILES['excel_file']['tmp_name'];
$tanggal = mysql_real_escape_string($_GET['tgl']);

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
        $kehadiran = mysql_real_escape_string($rows[$i][3]);

        $raw_sikap = $rows[$i][4];
        $raw_pengetahuan = $rows[$i][5];
        $raw_keterampilan = $rows[$i][6];

        // ================= SKIP TOTAL KOSONG =================
        if (
            $kehadiran == '' &&
            $raw_sikap == '' &&
            $raw_pengetahuan == '' &&
            $raw_keterampilan == ''
        ) {
            continue;
        }

        // ================= VALIDASI WAJIB =================
        if ($kodejdwl == '' || $nisn == '') {
            continue;
        }

        // ================= CONVERT NILAI =================
        $sikap = ($raw_sikap !== '' && is_numeric($raw_sikap)) ? $raw_sikap : NULL;
        $pengetahuan = ($raw_pengetahuan !== '' && is_numeric($raw_pengetahuan)) ? $raw_pengetahuan : NULL;
        $keterampilan = ($raw_keterampilan !== '' && is_numeric($raw_keterampilan)) ? $raw_keterampilan : NULL;

        // ================= HITUNG TOTAL DINAMIS =================
        $nilai_array = [];

        if ($sikap !== NULL) $nilai_array[] = $sikap;
        if ($pengetahuan !== NULL) $nilai_array[] = $pengetahuan;
        if ($keterampilan !== NULL) $nilai_array[] = $keterampilan;

        $total_nilai = NULL;
        if (count($nilai_array) > 0) {
            $total_nilai = round(array_sum($nilai_array) / count($nilai_array));
        }

        // ================= CEK DATA =================
        $cek = mysql_query("
            SELECT * FROM rb_absensi_siswa 
            WHERE kodejdwl='$kodejdwl' 
            AND nisn='$nisn' 
            AND tanggal='$tanggal'
        ");

        if (mysql_num_rows($cek) > 0) {

            // ================= UPDATE =================
            mysql_query("
                UPDATE rb_absensi_siswa SET
                    kode_kehadiran='$kehadiran',
                    nilai_sikap=" . ($sikap !== NULL ? "'$sikap'" : "NULL") . ",
                    nilai_pengetahuan=" . ($pengetahuan !== NULL ? "'$pengetahuan'" : "NULL") . ",
                    nilai_keterampilan=" . ($keterampilan !== NULL ? "'$keterampilan'" : "NULL") . ",
                    total=" . ($total_nilai !== NULL ? "'$total_nilai'" : "NULL") . ",
                    id_tahun_akademik='$id_tahun_akademik'
                WHERE kodejdwl='$kodejdwl'
                AND nisn='$nisn'
                AND tanggal='$tanggal'
            ");
        } else {

            // ================= INSERT =================
            mysql_query("
                INSERT INTO rb_absensi_siswa VALUES (
                    NULL,
                    '$kodejdwl',
                    '$nisn',
                    '$kehadiran',
                    " . ($sikap !== NULL ? "'$sikap'" : "NULL") . ",
                    " . ($pengetahuan !== NULL ? "'$pengetahuan'" : "NULL") . ",
                    " . ($keterampilan !== NULL ? "'$keterampilan'" : "NULL") . ",
                    " . ($total_nilai !== NULL ? "'$total_nilai'" : "NULL") . ",
                    '$tanggal',
                    '$id_tahun_akademik',
                    NOW()
                )
            ");
        }

        // ================= AMBIL JOURNAL =================
        $j = mysql_fetch_array(mysql_query("
            SELECT * FROM rb_journal_list 
            WHERE kodejdwl='$kodejdwl' 
            AND tanggal='$tanggal'
        "));

        // ================= HANDLE PARENT =================
        if ($j && $j['id_parent_journal']) {

            $parent = mysql_fetch_array(mysql_query("
                SELECT * FROM rb_journal_list 
                WHERE id_journal='$j[id_parent_journal]'
            "));

            if ($parent) {

                $dataParent = mysql_fetch_array(mysql_query("
                    SELECT * FROM rb_absensi_siswa 
                    WHERE nisn='$nisn' 
                    AND kodejdwl='$kodejdwl' 
                    AND tanggal='$parent[tanggal]'
                "));

                if ($dataParent) {

                    $nilai_sikap = $dataParent['nilai_sikap'];
                    $nilai_pengetahuan = $dataParent['nilai_pengetahuan'];
                    $nilai_keterampilan = $dataParent['nilai_keterampilan'];

                    if ($sikap !== NULL) $nilai_sikap += $sikap;
                    if ($pengetahuan !== NULL) $nilai_pengetahuan += $pengetahuan;
                    if ($keterampilan !== NULL) $nilai_keterampilan += $keterampilan;

                    $arr = [];
                    if ($nilai_sikap !== NULL) $arr[] = $nilai_sikap;
                    if ($nilai_pengetahuan !== NULL) $arr[] = $nilai_pengetahuan;
                    if ($nilai_keterampilan !== NULL) $arr[] = $nilai_keterampilan;

                    $total_parent = NULL;
                    if (count($arr) > 0) {
                        $total_parent = round(array_sum($arr) / count($arr));
                    }

                    mysql_query("
                        UPDATE rb_absensi_siswa SET
                            nilai_sikap=" . ($nilai_sikap !== NULL ? "'$nilai_sikap'" : "NULL") . ",
                            nilai_pengetahuan=" . ($nilai_pengetahuan !== NULL ? "'$nilai_pengetahuan'" : "NULL") . ",
                            nilai_keterampilan=" . ($nilai_keterampilan !== NULL ? "'$nilai_keterampilan'" : "NULL") . ",
                            total=" . ($total_parent !== NULL ? "'$total_parent'" : "NULL") . "
                        WHERE nisn='$nisn'
                        AND kodejdwl='$kodejdwl'
                        AND tanggal='$parent[tanggal]'
                    ");
                }
            }
        }
    }

    echo "<script>
document.location='https://{$_SERVER['HTTP_HOST']}/index.php?view=rekapsrl&id=" . $_GET['kode_kelas'] . "&kd=" . $_GET['pelajaran'] . "&idjr=" . $_GET['kodejdwl'] . "&tgl=" . $_GET['tgl'] . "&jam=" . $_GET['jam'] . "&tahun=" . $_GET['tahun'] . "&id_journal=" . $_GET['id_journal'] . "&absen=true';
</script>";
} else {
    echo "<script>alert('File tidak bisa dibaca'); history.back();</script>";
}
