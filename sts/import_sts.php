<?php
require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php'; // koneksi MySQL

if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

if (!isset($_FILES['excel_file'])) {
    die("Tidak ada file diupload.");
}

$file = $_FILES['excel_file']['tmp_name'];
$filename = $_FILES['excel_file']['name'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if ($ext !== 'xls') {
    die("File harus berekstensi .xls (Excel5). Format .xlsx tidak didukung tanpa ZipArchive.");
}

// Pakai Excel5 Reader
$reader = new PHPExcel_Reader_Excel5();
if (!$reader->canRead($file)) {
    die("File tidak bisa dibaca sebagai Excel5 (.xls)");
}

$excel = $reader->load($file);
$sheet = $excel->getActiveSheet();

// Loop setiap baris mulai dari baris 2 (lewati header)
foreach ($sheet->getRowIterator(2) as $i => $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false);

    $cells = [];
    foreach ($cellIterator as $cell) {
        $cells[] = trim($cell->getValue());
    }

    $kodejdwl  = isset($cells[0]) ? mysql_real_escape_string($cells[0]) : '';
    $nisn      = isset($cells[1]) ? mysql_real_escape_string($cells[1]) : '';
    $nilai     = isset($cells[3]) && $cells[3] !== '' ? mysql_real_escape_string($cells[3]) : '0';
    $deskripsi = isset($cells[4]) && $cells[4] !== '' ? mysql_real_escape_string($cells[4]) : '-';

    // Debug: tampilkan tiap variabel
    echo "<pre>";
    var_dump([
        'baris' => $i,
        'kodejdwl' => $kodejdwl,
        'nisn' => $nisn,
        'nilai' => $nilai,
        'deskripsi' => $deskripsi
    ]);
    echo "</pre>";

    // Skip jika kodejdwl atau nisn kosong
    if (empty($kodejdwl) || empty($nisn)) continue;

    // Cek apakah data sudah ada
    $cek = mysql_query("SELECT * FROM rb_nilai_uts WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'");
    if (!$cek) { 
        die("Query cek gagal: " . mysql_error() . "\nProses dihentikan."); 
    }

    if (mysql_num_rows($cek) > 0) {
        // Update
        $query = "UPDATE rb_nilai_uts SET 
                    angka_pengetahuan='$nilai', 
                    deskripsi='$deskripsi', 
                    waktu_input_uts=NOW()
                  WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'";
    } else {
        // Insert
        $query = "INSERT INTO rb_nilai_uts (kodejdwl, nisn, nilai, deskripsi, waktu_input_uts)
                  VALUES ('$kodejdwl', '$nisn', '$nilai', '$deskripsi', NOW())";
    }

    if (!mysql_query($query)) {
        die("Gagal menyimpan data baris ke-$i: " . mysql_error() . "\nProses dihentikan.");
    }
}

echo "<script>alert('Import berhasil!'); history.back();</script>";
