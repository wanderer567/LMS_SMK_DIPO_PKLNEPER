<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../Classes/xlsxwriter.class.php';
include '../config/koneksi.php';

if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

$kode_kelas = mysql_real_escape_string($_GET['kode_kelas']);
$kodejdwl   = mysql_real_escape_string($_GET['kodejdwl']);
$tgl        = mysql_real_escape_string($_GET['tgl']);

// ================= AMBIL JOURNAL =================
$j = mysql_fetch_array(mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE kodejdwl='$kodejdwl'
"));

$tujuan = mysql_real_escape_string($j['tujuan_pembelajaran']);

// ================= CEK SEMUA DATA =================
$jadwal = mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE tujuan_pembelajaran='$tujuan'
");

// simpan data existing
$data_nilai = [];

while ($row = mysql_fetch_assoc($jadwal)) {

    $absensi = mysql_query("
        SELECT * FROM rb_absensi_siswa 
        WHERE kodejdwl='$row[kodejdwl]' 
        AND tanggal='$row[tanggal]'
    ");

    while ($absen = mysql_fetch_assoc($absensi)) {
        $data_nilai[$absen['nisn']] = [
            'sikap' => $absen['nilai_sikap'],
            'pengetahuan' => $absen['nilai_pengetahuan'],
            'keterampilan' => $absen['nilai_keterampilan']
        ];
    }
}

// ================= AMBIL SISWA =================
$query  = mysql_query("
    SELECT * FROM rb_siswa 
    WHERE kode_kelas='$kode_kelas' 
    AND status_siswa='Aktif'
    ORDER BY nama ASC
");

// ================= EXCEL =================
$writer = new XLSXWriter();
$writer->setAuthor('Sistem Akademik');

$header = [
    'kodejdwl' => 'string',
    'nisn' => 'string',
    'nama' => 'string',
    'kode_kehadiran' => 'string',
    'nilai_sikap' => 'string',
    'nilai_pengetahuan' => 'string',
    'nilai_keterampilan' => 'string',
];

$writer->writeSheetHeader('Format Absensi', $header);

// ================= LOOP SISWA =================
while ($siswa = mysql_fetch_assoc($query)) {

    $nisn = $siswa['nisn'];

    $nilai_sikap = '';
    $nilai_pengetahuan = '';
    $nilai_keterampilan = '';

    if (isset($data_nilai[$nisn])) {

        // ================= LOGIKA SUB =================
        if ($j['id_parent_journal']) {

            // kalau SUDAH ADA NILAI → tampilkan (LOCK)
            if (!empty($data_nilai[$nisn]['sikap'])) {
                $nilai_sikap = $data_nilai[$nisn]['sikap'];
            }

            if (!empty($data_nilai[$nisn]['pengetahuan'])) {
                $nilai_pengetahuan = $data_nilai[$nisn]['pengetahuan'];
            }

            if (!empty($data_nilai[$nisn]['keterampilan'])) {
                $nilai_keterampilan = $data_nilai[$nisn]['keterampilan'];
            }

        }
    }

    $writer->writeSheetRow('Format Absensi', [
        $kodejdwl,
        $nisn,
        $siswa['nama'],
        '', // kehadiran
        $nilai_sikap,
        $nilai_pengetahuan,
        $nilai_keterampilan,
    ]);
}

// ================= OUTPUT =================
while (ob_get_level()) ob_end_clean();

$filename = "format_absensi_{$kodejdwl}.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->writeToStdOut();
exit;