<?php
// Aktifkan error reporting untuk debug
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/excel_error.log');

// Validasi parameter
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

require_once '../Classes/PHPExcel.php';
require_once '../config/koneksi.php';

// Cek koneksi MySQL
if (!mysql_ping()) {
    die("Koneksi database gagal.");
}

// Cek apakah file diupload
if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {
    $file = $_FILES['excel_file']['tmp_name'];

    try {
        $excel = PHPExcel_IOFactory::load($file);
    } catch (Exception $e) {
        die("Gagal membaca file Excel: " . $e->getMessage());
    }

    $sheet = $excel->getActiveSheet();

    foreach ($sheet->getRowIterator() as $i => $row) {
        if ($i == 1) continue; // Lewati header

        $kodejdwl  = trim($sheet->getCell("A$i")->getValue());
        $nisn      = trim($sheet->getCell("B$i")->getValue());
        $nilai     = trim($sheet->getCell("D$i")->getValue());
        $deskripsi = trim($sheet->getCell("E$i")->getValue());

        // Validasi data
        if (empty($kodejdwl) || empty($nisn)) {
            error_log("Baris $i dilewati: kodejdwl atau nisn kosong");
            continue;
        }

        // Cek apakah data sudah ada
        $cek = mysql_query("SELECT * FROM rb_nilai_uts WHERE kodejdwl = '$kodejdwl' AND nisn = '$nisn'");
        if (!$cek) { 
            die("Query cek gagal: " . mysql_error()); 
        }

        if (mysql_num_rows($cek) > 0) {
            // Update
            $query = "UPDATE rb_nilai_uts SET 
                        angka_pengetahuan = '$nilai', 
                        deskripsi = '$deskripsi', 
                        waktu_input_uts = NOW()
                      WHERE kodejdwl = '$kodejdwl' AND nisn = '$nisn'";
        } else {
            // Insert
            $query = "INSERT INTO rb_nilai_uts (kodejdwl, nisn, nilai, deskripsi, waktu_input_uts)
                      VALUES ('$kodejdwl', '$nisn', '$nilai', '$deskripsi', NOW())";
        }

        if (!mysql_query($query)) {
            error_log("Gagal menyimpan data baris ke-$i: " . mysql_error());
        }
    }

    echo "<script>alert('Import berhasil!'); history.back();</script>";
} else {
    echo "<script>alert('Upload gagal.'); history.back();</script>";
}
