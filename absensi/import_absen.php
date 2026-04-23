<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/SimpleXLSX.php';
include '../config/koneksi.php';

use Shuchkin\SimpleXLSX;

echo "<pre>";
echo "=== START IMPORT ===\n";

// ================= VALIDASI =================
if (!isset($_FILES['excel_file'])) {
    die("❌ FILE TIDAK ADA");
}

if ($_FILES['excel_file']['error'] !== 0) {
    die("❌ UPLOAD ERROR: " . $_FILES['excel_file']['error']);
}

if (!isset($_GET['tgl']) || empty($_GET['tgl'])) {
    die("❌ TANGGAL TIDAK ADA");
}

$file = $_FILES['excel_file']['tmp_name'];
$tanggal = mysql_real_escape_string($_GET['tgl']);

echo "✔ FILE OK\n";
echo "✔ TANGGAL: $tanggal\n";

// ================= TAHUN AKADEMIK =================
$tahun = mysql_fetch_array(mysql_query("
SELECT * FROM rb_tahun_akademik 
ORDER BY id_tahun_akademik DESC LIMIT 1
")) or die(mysql_error());

$id_tahun_akademik = $tahun['id_tahun_akademik'];
echo "✔ TAHUN AKADEMIK: $id_tahun_akademik\n";

// ================= PARSE EXCEL =================
if (!$xlsx = SimpleXLSX::parse($file)) {
    die("❌ GAGAL PARSE EXCEL");
}

echo "✔ EXCEL TERBACA\n";

$rows = $xlsx->rows();
echo "✔ TOTAL ROW: " . count($rows) . "\n";

// DEBUG SAMPLE
echo "\n=== SAMPLE ROW ===\n";
var_dump($rows[1]);

// ================= LOOP =================
for ($i = 1; $i < count($rows); $i++) {

    echo "\n-------------------------\n";
    echo "ROW KE-$i\n";

    // ================= SAFE MAPPING =================
    $kodejdwl = isset($rows[$i][0]) ? mysql_real_escape_string($rows[$i][0]) : '';
    $nisn     = isset($rows[$i][1]) ? mysql_real_escape_string($rows[$i][1]) : '';
    $kehadiran= isset($rows[$i][3]) ? mysql_real_escape_string($rows[$i][3]) : '';

    $raw_sikap = isset($rows[$i][4]) ? $rows[$i][4] : '';
    $raw_pengetahuan = isset($rows[$i][5]) ? $rows[$i][5] : '';
    $raw_keterampilan = isset($rows[$i][6]) ? $rows[$i][6] : '';

    echo "kodejdwl: $kodejdwl | nisn: $nisn\n";

    if ($kodejdwl == '' || $nisn == '') {
        echo "⛔ SKIP (data kosong)\n";
        continue;
    }

    // ================= NILAI =================
    $sikap = ($raw_sikap !== '' && is_numeric($raw_sikap)) ? $raw_sikap : NULL;
    $pengetahuan = ($raw_pengetahuan !== '' && is_numeric($raw_pengetahuan)) ? $raw_pengetahuan : NULL;
    $keterampilan = ($raw_keterampilan !== '' && is_numeric($raw_keterampilan)) ? $raw_keterampilan : NULL;

    echo "Nilai: S=$sikap P=$pengetahuan K=$keterampilan\n";

    // ================= TOTAL =================
    $s = ($sikap !== NULL) ? $sikap : 0;
    $p = ($pengetahuan !== NULL) ? $pengetahuan : 0;
    $k = ($keterampilan !== NULL) ? $keterampilan : 0;

    $total_nilai = round(($s + $p + $k) / 3);

    echo "Total: $total_nilai\n";

    // ================= CEK DATA =================
    $cek = mysql_query("
        SELECT * FROM rb_absensi_siswa 
        WHERE kodejdwl='$kodejdwl' 
        AND nisn='$nisn' 
        AND tanggal='$tanggal'
    ") or die("❌ ERROR CEK: " . mysql_error());

    echo "Jumlah data lama: " . mysql_num_rows($cek) . "\n";

    if (mysql_num_rows($cek) > 0) {

        echo "➡ UPDATE\n";

        mysql_query("
            UPDATE rb_absensi_siswa SET
                kode_kehadiran='$kehadiran',
                nilai_sikap=" . ($sikap !== NULL ? "'$sikap'" : "NULL") . ",
                nilai_pengetahuan=" . ($pengetahuan !== NULL ? "'$pengetahuan'" : "NULL") . ",
                nilai_keterampilan=" . ($keterampilan !== NULL ? "'$keterampilan'" : "NULL") . ",
                total='$total_nilai',
                id_tahun_akademik='$id_tahun_akademik'
            WHERE kodejdwl='$kodejdwl'
            AND nisn='$nisn'
            AND tanggal='$tanggal'
        ") or die("❌ ERROR UPDATE: " . mysql_error());

    } else {

        echo "➡ INSERT\n";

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
        ") or die("❌ ERROR INSERT: " . mysql_error());
    }

    // ================= JOURNAL =================
    $j = mysql_fetch_array(mysql_query("
        SELECT * FROM rb_journal_list 
        WHERE kodejdwl='$kodejdwl' 
        AND tanggal='$tanggal'
    "));

    if ($j && isset($j['id_parent_journal']) && $j['id_parent_journal']) {

        echo "➡ ADA PARENT\n";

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

                echo "➡ UPDATE PARENT\n";

                $nilai_sikap = $dataParent['nilai_sikap'] ? $dataParent['nilai_sikap'] : 0;
                $nilai_pengetahuan = $dataParent['nilai_pengetahuan'] ? $dataParent['nilai_pengetahuan'] : 0;
                $nilai_keterampilan = $dataParent['nilai_keterampilan'] ? $dataParent['nilai_keterampilan'] : 0;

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

echo "\n=== IMPORT SELESAI ===\n";

// ❌ JANGAN REDIRECT DULU (DEBUG MODE)
exit;