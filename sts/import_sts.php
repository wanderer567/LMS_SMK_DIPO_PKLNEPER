<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}

require_once '../Classes/PHPExcel.php'; // pastikan path benar
include '../config/koneksi.php'; // koneksi MySQL

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== 0) {
    echo "<script>alert('Upload gagal atau file tidak ada.'); history.back();</script>";
    exit;
}

$file = $_FILES['excel_file']['tmp_name'];

// Load file Excel
$excel = PHPExcel_IOFactory::load($file);
$sheet = $excel->getActiveSheet();
$rows = $sheet->toArray();

$total = count($rows);

for ($i = 1; $i < $total; $i++) { // mulai dari baris ke-2 (header baris 1)
    
    $kodejdwl_row        = mysql_real_escape_string(trim($rows[$i][0]));
    $nisn                = mysql_real_escape_string(trim($rows[$i][1]));
    $nilai_sas           = mysql_real_escape_string(trim($rows[$i][3]));
    $deskripsi_tertinggi = mysql_real_escape_string(trim($rows[$i][4]));
    $deskripsi_terendah  = mysql_real_escape_string(trim($rows[$i][5]));

    if ($kodejdwl_row === "" || $nisn === "") continue;

    // Cek data sudah ada
    $cek = mysql_query("SELECT * FROM rb_nilai_sas WHERE kodejdwl='$kodejdwl_row' AND nisn='$nisn'");
    if (!$cek) die("Query cek gagal: " . mysql_error());

    if (mysql_num_rows($cek) > 0) {
        // Update
        $query = "UPDATE rb_nilai_sas SET 
                    nilai='$nilai_sas', 
                    deskripsi='$deskripsi_tertinggi', 
                    deskripsi_terendah='$deskripsi_terendah', 
                    waktu_input=NOW()
                  WHERE kodejdwl='$kodejdwl_row' AND nisn='$nisn'";
    } else {
        // Insert
        $query = "INSERT INTO rb_nilai_sas 
                    (kodejdwl, nisn, nilai, deskripsi, deskripsi_terendah, waktu_input)
                  VALUES 
                    ('$kodejdwl_row', '$nisn', '$nilai_sas', '$deskripsi_tertinggi', '$deskripsi_terendah', NOW())";
    }

    if (!mysql_query($query)) {
        echo "Gagal menyimpan data baris ke-$i: " . mysql_error() . "<br>";
    }
}

echo "<script>alert('Import berhasil!'); history.back();</script>";
