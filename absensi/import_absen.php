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

        // ================= SKIP JIKA TIDAK ADA NILAI =================
        if ($raw_sikap == '' && $raw_pengetahuan == '' && $raw_keterampilan == '') {
            continue;
        }

        if ($kodejdwl == '' || $nisn == '') continue;

        // ================= NILAI =================
        $sikap = ($raw_sikap !== '' && is_numeric($raw_sikap)) ? $raw_sikap : NULL;
        $pengetahuan = ($raw_pengetahuan !== '' && is_numeric($raw_pengetahuan)) ? $raw_pengetahuan : NULL;
        $keterampilan = ($raw_keterampilan !== '' && is_numeric($raw_keterampilan)) ? $raw_keterampilan : NULL;

        // ================= TOTAL (SELALU BAGI 3) =================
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

            // 🔥 UPDATE HANYA FIELD YANG ADA ISINYA
            $update = [];

            if ($kehadiran !== '') {
                $update[] = "kode_kehadiran='$kehadiran'";
            }

            if ($sikap !== NULL) {
                $update[] = "nilai_sikap='$sikap'";
            }

            if ($pengetahuan !== NULL) {
                $update[] = "nilai_pengetahuan='$pengetahuan'";
            }

            if ($keterampilan !== NULL) {
                $update[] = "nilai_keterampilan='$keterampilan'";
            }

            // total update jika ada nilai
            if ($sikap !== NULL || $pengetahuan !== NULL || $keterampilan !== NULL) {
                $update[] = "total='$total_nilai'";
            }

            $update[] = "id_tahun_akademik='$id_tahun_akademik'";

            if (!empty($update)) {
                $query_update = "
                    UPDATE rb_absensi_siswa SET
                    " . implode(", ", $update) . "
                    WHERE kodejdwl='$kodejdwl'
                    AND nisn='$nisn'
                    AND tanggal='$tanggal'
                ";

                mysql_query($query_update);
            }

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
                    '$total_nilai',
                    '$tanggal',
                    '$id_tahun_akademik',
                    NOW()
                )
            ");
        }

        // ================= JOURNAL =================
        $j = mysql_fetch_array(mysql_query("
            SELECT * FROM rb_journal_list 
            WHERE kodejdwl='$kodejdwl' 
            AND tanggal='$tanggal'
        "));

        // ================= PARENT =================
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

                    $nilai_sikap = ($dataParent['nilai_sikap'] !== NULL) ? $dataParent['nilai_sikap'] : 0;
                    $nilai_pengetahuan = ($dataParent['nilai_pengetahuan'] !== NULL) ? $dataParent['nilai_pengetahuan'] : 0;
                    $nilai_keterampilan = ($dataParent['nilai_keterampilan'] !== NULL) ? $dataParent['nilai_keterampilan'] : 0;

                    if ($sikap !== NULL) $nilai_sikap += $sikap;
                    if ($pengetahuan !== NULL) $nilai_pengetahuan += $pengetahuan;
                    if ($keterampilan !== NULL) $nilai_keterampilan += $keterampilan;

                    $total_parent = round(($nilai_sikap + $nilai_pengetahuan + $nilai_keterampilan) / 3);

                    mysql_query("
                        UPDATE rb_absensi_siswa SET
                            nilai_sikap='$nilai_sikap',
                            nilai_pengetahuan='$nilai_pengetahuan',
                            nilai_keterampilan='$nilai_keterampilan',
                            total='$total_parent'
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