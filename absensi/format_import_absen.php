<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/xlsxwriter.class.php';
include '../config/koneksi.php';

echo "<pre>";

// ================= VALIDASI =================
if (
    !isset($_GET['kodejdwl']) || 
    !isset($_GET['kode_kelas']) || 
    !isset($_GET['id_journal'])
) {
    echo "PARAMETER TIDAK LENGKAP\n";
    exit;
}

$kode_kelas = mysql_real_escape_string($_GET['kode_kelas']);
$kodejdwl   = mysql_real_escape_string($_GET['kodejdwl']);
$id_journal = mysql_real_escape_string($_GET['id_journal']);

echo "kodejdwl: $kodejdwl\n";
echo "kode_kelas: $kode_kelas\n";
echo "id_journal: $id_journal\n\n";

// ================= AMBIL JOURNAL (FIX) =================
$j = mysql_fetch_array(mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE id_journal='$id_journal'
"));

echo "=== JOURNAL ===\n";
var_dump($j);

// VALIDASI JOURNAL
if (!$j) {
    echo "\n❌ JOURNAL TIDAK DITEMUKAN\n";
    exit;
}

// ================= CEK SUB =================
$is_sub = isset($j['id_parent_journal']) 
    && $j['id_parent_journal'] != '' 
    && $j['id_parent_journal'] != 0;

echo "\nIS SUB? ";
var_dump($is_sub);

$tujuan = mysql_real_escape_string($j['tujuan_pembelajaran']);

echo "\nTUJUAN: $tujuan\n";

// ================= CEK GLOBAL NILAI =================
$jadwal = mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE tujuan_pembelajaran='$tujuan'
");

$total_data = 0;
$sikap_kosong = 0;
$pengetahuan_kosong = 0;
$keterampilan_kosong = 0;

while ($row = mysql_fetch_assoc($jadwal)) {

    echo "\n--- CEK JADWAL ---\n";
    echo "kodejdwl: ".$row['kodejdwl']." | tanggal: ".$row['tanggal']."\n";

    $absensi = mysql_query("
        SELECT * FROM rb_absensi_siswa 
        WHERE kodejdwl='".$row['kodejdwl']."' 
        AND tanggal='".$row['tanggal']."'
    ");

    while ($absen = mysql_fetch_assoc($absensi)) {

        $total_data++;

        if (empty($absen['nilai_sikap']) || $absen['nilai_sikap'] == 0) {
            $sikap_kosong++;
        }

        if (empty($absen['nilai_pengetahuan']) || $absen['nilai_pengetahuan'] == 0) {
            $pengetahuan_kosong++;
        }

        if (empty($absen['nilai_keterampilan']) || $absen['nilai_keterampilan'] == 0) {
            $keterampilan_kosong++;
        }
    }
}

echo "\n=== HASIL GLOBAL ===\n";
echo "TOTAL DATA: $total_data\n";
echo "sikap_kosong: $sikap_kosong\n";
echo "pengetahuan_kosong: $pengetahuan_kosong\n";
echo "keterampilan_kosong: $keterampilan_kosong\n";

// ================= STATUS KOLOM =================
$sikap_set = false;
$pengetahuan_set = false;
$keterampilan_set = false;

if ($is_sub && $total_data > 0) {

    if ($sikap_kosong != $total_data) {
        $sikap_set = true;
    }

    if ($pengetahuan_kosong != $total_data) {
        $pengetahuan_set = true;
    }

    if ($keterampilan_kosong != $total_data) {
        $keterampilan_set = true;
    }
}

echo "\n=== STATUS KOLOM ===\n";
var_dump([
    'sikap_set' => $sikap_set,
    'pengetahuan_set' => $pengetahuan_set,
    'keterampilan_set' => $keterampilan_set
]);

// ================= HEADER =================
$header = [
    'kodejdwl',
    'nisn',
    'nama',
    'kode_kehadiran',
];

if (!$is_sub) {

    $header[] = 'nilai_sikap';
    $header[] = 'nilai_pengetahuan';
    $header[] = 'nilai_keterampilan';

} else {

    if (!$sikap_set) $header[] = 'nilai_sikap';
    if (!$pengetahuan_set) $header[] = 'nilai_pengetahuan';
    if (!$keterampilan_set) $header[] = 'nilai_keterampilan';
}

echo "\n=== HEADER FINAL ===\n";
print_r($header);

echo "\n=== DEBUG SELESAI ===\n";
exit;