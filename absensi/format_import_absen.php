<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/xlsxwriter.class.php';
include '../config/koneksi.php';

// ================= VALIDASI =================
if (
    !isset($_GET['kodejdwl']) || 
    !isset($_GET['kode_kelas']) || 
    !isset($_GET['id_journal'])
) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

$kode_kelas = mysql_real_escape_string($_GET['kode_kelas']);
$kodejdwl   = mysql_real_escape_string($_GET['kodejdwl']);
$id_journal = mysql_real_escape_string($_GET['id_journal']);

// ================= AMBIL JOURNAL =================
$j = mysql_fetch_array(mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE id_journal='$id_journal'
"));

if (!$j) {
    echo "Journal tidak ditemukan!";
    exit;
}

// ================= CEK SUB =================
$is_sub = isset($j['id_parent_journal']) 
    && $j['id_parent_journal'] != '' 
    && $j['id_parent_journal'] != 0;

$tujuan = mysql_real_escape_string($j['tujuan_pembelajaran']);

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

// ================= AMBIL SISWA =================
$query = mysql_query("
    SELECT * FROM rb_siswa 
    WHERE kode_kelas='$kode_kelas' 
    AND status_siswa='Aktif'
    ORDER BY nama ASC
");

// ================= EXCEL =================
$writer = new XLSXWriter();
$writer->setAuthor('Sistem Akademik');

// ================= HEADER DINAMIS =================
$header = [
    'kodejdwl' => 'string',
    'nisn' => 'string',
    'nama' => 'string',
    'kode_kehadiran' => 'string',
];

if (!$is_sub) {

    $header['nilai_sikap'] = 'string';
    $header['nilai_pengetahuan'] = 'string';
    $header['nilai_keterampilan'] = 'string';

} else {

    if (!$sikap_set) {
        $header['nilai_sikap'] = 'string';
    }

    if (!$pengetahuan_set) {
        $header['nilai_pengetahuan'] = 'string';
    }

    if (!$keterampilan_set) {
        $header['nilai_keterampilan'] = 'string';
    }
}

$writer->writeSheetHeader('Format Absensi', $header);

// ================= LOOP SISWA =================
while ($siswa = mysql_fetch_assoc($query)) {

    $row = [
        $kodejdwl,
        $siswa['nisn'],
        $siswa['nama'],
        ''
    ];

    if (!$is_sub) {

        $row[] = '';
        $row[] = '';
        $row[] = '';

    } else {

        if (!$sikap_set) {
            $row[] = '';
        }

        if (!$pengetahuan_set) {
            $row[] = '';
        }

        if (!$keterampilan_set) {
            $row[] = '';
        }
    }

    $writer->writeSheetRow('Format Absensi', $row);
}

// ================= OUTPUT =================
while (ob_get_level()) ob_end_clean();

$filename = "format_absensi_".$kodejdwl.".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->writeToStdOut();
exit;