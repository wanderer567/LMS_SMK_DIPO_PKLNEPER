<?php
require_once '../Classes/xlsxwriter.class.php';
include "../config/koneksi.php";
cek_session_guru();

// Ambil parameter
<?php

if (
    !isset($_GET['kodejdwl']) || empty($_GET['kodejdwl']) ||
    !isset($_GET['tgl']) || empty($_GET['tgl'])
) {
    echo "<script>alert('Parameter tidak lengkap!'); history.back();</script>";
    exit;
}

$kodejdwl = mysql_real_escape_string($_GET['kodejdwl']);
$tgl      = mysql_real_escape_string($_GET['tgl']);

// ================= AMBIL JOURNAL =================
$j = mysql_fetch_array(mysql_query("
    SELECT * FROM rb_journal_list 
    WHERE kodejdwl='$kodejdwl'
    AND tanggal='$tgl'
"));

// ================= VALIDASI DATA =================
if (!$j) {
    echo "<script>alert('Data journal tidak ditemukan!'); history.back();</script>";
    exit;
}

// Query ambil data absensi berdasarkan kodejdwl + tanggal
$query = "
SELECT 
    a.kodejdwl,
    a.tanggal,
    a.nisn,
    s.nama,
    a.nilai_keterampilan,
    a.kode_kehadiran,
    a.nilai_pengetahuan,
    a.nilai_sikap
FROM rb_absensi_siswa a
LEFT JOIN rb_siswa s ON a.nisn = s.nisn
WHERE a.kodejdwl = '$kodejdwl'
AND a.tanggal = '$tgl'
AND s.status_siswa='Aktif'
ORDER BY s.nama ASC
";

$journal = mysql_fetch_array(mysql_query("SELECT * FROM rb_journal_list where kodejdwl="))

$result = mysql_query($query) or die(mysql_error());

// Buat Excel
$writer = new XLSXWriter();
$writer->setAuthor('Sistem Akademik');

// Header
$header = [
    'Kode Jadwal'   => 'string',
    'Tanggal'       => 'string',
    'NISN'          => 'string',
    'Nama'          => 'string',
    'Kode Kehadiran'          => 'string',
    'Keterampilan'  => 'string',
    'Pengetahuan'   => 'string',
    'Sikap'         => 'string'
];

$writer->writeSheetHeader('Data Absensi', $header);

// Isi data
while ($data = mysql_fetch_assoc($result)) {
    $writer->writeSheetRow('Data Absensi', [
        $data['kodejdwl'],
        $data['tanggal'],
        $data['nisn'],
        $data['nama'],
        $data['kode_kehadiran'],
        $data['nilai_keterampilan'],
        $data['nilai_pengetahuan'],
        $data['nilai_sikap']
    ]);
}

// Nama file
$label = (!empty($j['id_parent_journal'])) ? 'sub' : 'utama';
$filename = "export_absensi_{$kodejdwl}_{$tgl}_{$label}.xlsx";

// Bersihkan buffer
while (ob_get_level()) {
    ob_end_clean();
}

// Header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->writeToStdOut();
exit;