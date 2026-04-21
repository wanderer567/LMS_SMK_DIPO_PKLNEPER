<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/SimpleXLSX.php';
include '../config/koneksi.php';

use Shuchkin\SimpleXLSX;

echo "<pre>";

// ================= 1. CEK FILE =================
echo "=== STEP 1: FILE ===\n";
var_dump($_FILES);

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== 0) {
    echo "❌ FILE TIDAK VALID\n";
    exit;
}

$file = $_FILES['excel_file']['tmp_name'];


// ================= 2. PARSE EXCEL =================
echo "\n=== STEP 2: PARSE ===\n";

if (!$xlsx = SimpleXLSX::parse($file)) {
    echo "❌ GAGAL PARSE EXCEL\n";
    exit;
}

echo "✔ Excel terbaca\n";

$rows = $xlsx->rows();

echo "\nTOTAL ROW:\n";
var_dump(count($rows));

echo "\nHEADER:\n";
var_dump($rows[0]);

echo "\nROW SAMPLE (1):\n";
var_dump($rows[1]);


// ================= 3. CEK TAHUN AKADEMIK =================
echo "\n=== STEP 3: TAHUN AKADEMIK ===\n";

$tahun = mysql_fetch_array(mysql_query("
SELECT * FROM rb_tahun_akademik 
ORDER BY id_tahun_akademik DESC LIMIT 1
"));

var_dump($tahun);

$id_tahun_akademik = $tahun['id_tahun_akademik'];


// ================= 4. LOOP DATA =================
echo "\n=== STEP 4: LOOP DATA ===\n";

for ($i = 1; $i < count($rows); $i++) {

    echo "\n-----------------------------\n";
    echo "ROW KE-$i\n";

    // RAW DATA
    var_dump($rows[$i]);

    // ================= MAPPING =================
    $kodejdwl = mysql_real_escape_string($rows[$i][0]);
    $nisn     = mysql_real_escape_string($rows[$i][1]);
    $kehadiran= mysql_real_escape_string($rows[$i][3]);

    $sikap = is_numeric($rows[$i][4]) ? $rows[$i][4] : 0;
    $pengetahuan = is_numeric($rows[$i][5]) ? $rows[$i][5] : 0;
    $keterampilan = is_numeric($rows[$i][6]) ? $rows[$i][6] : 0;

    $tanggal_raw = $rows[$i][8];

    // ================= FIX TANGGAL =================
    if (is_numeric($tanggal_raw)) {
        $tanggal = date('Y-m-d', ($tanggal_raw - 25569) * 86400);
        echo "Tanggal dari angka Excel\n";
    } else {
        $tanggal = date('Y-m-d', strtotime($tanggal_raw));
        echo "Tanggal dari string\n";
    }

    echo "\n=== MAPPING ===\n";
    var_dump($kodejdwl, $nisn, $kehadiran, $sikap, $pengetahuan, $keterampilan, $tanggal);


    // ================= VALIDASI =================
    if ($kodejdwl == '' || $nisn == '' || $tanggal == '') {
        echo "❌ SKIP (DATA KOSONG)\n";
        continue;
    }


    // ================= HITUNG NILAI =================
    $total_nilai = round(($sikap + $pengetahuan + $keterampilan) / 3);

    echo "\nTOTAL NILAI:\n";
    var_dump($total_nilai);


    // ================= CEK ABSENSI =================
    $qcek = "
    SELECT * FROM rb_absensi_siswa 
    WHERE kodejdwl='$kodejdwl' 
    AND nisn='$nisn' 
    AND tanggal='$tanggal'
    ";

    echo "\nQUERY CEK ABSENSI:\n$qcek\n";

    $cek = mysql_query($qcek) or die(mysql_error());

    echo "JUMLAH DATA:\n";
    var_dump(mysql_num_rows($cek));


    // ================= CEK JOURNAL =================
    $qj = "
    SELECT * FROM rb_journal_list 
    WHERE kodejdwl='$kodejdwl' 
    AND tanggal='$tanggal'
    ";

    echo "\nQUERY JOURNAL:\n$qj\n";

    $j = mysql_fetch_array(mysql_query($qj));

    echo "HASIL JOURNAL:\n";
    var_dump($j);


    // ================= CEK PARENT =================
    if ($j && $j['id_parent_journal']) {

        echo "\nINI SUB TUJUAN (ADA PARENT)\n";

        $parent = mysql_fetch_array(mysql_query("
        SELECT * FROM rb_journal_list 
        WHERE id_journal='$j[id_parent_journal]'
        "));

        echo "DATA PARENT:\n";
        var_dump($parent);

        if ($parent) {
            $qParent = "
            SELECT * FROM rb_absensi_siswa 
            WHERE nisn='$nisn' 
            AND kodejdwl='$kodejdwl' 
            AND tanggal='$parent[tanggal]'
            ";

            echo "QUERY PARENT ABSENSI:\n$qParent\n";

            $dataParent = mysql_fetch_array(mysql_query($qParent));

            echo "HASIL PARENT:\n";
            var_dump($dataParent);
        }

    } else {
        echo "\nINI TUJUAN UTAMA (TIDAK ADA PARENT)\n";
    }


    // ================= STOP 1 DATA =================
    echo "\n=== STOP DEBUG DI SINI ===\n";
    exit;
}