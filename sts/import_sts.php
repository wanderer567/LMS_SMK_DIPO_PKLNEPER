<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h3>DEBUG MODE IMPORT XLSX</h3>";

require_once '../Classes/SimpleXLSX.php';
include '../config/koneksi.php';

echo "1. File koneksi & library OK<br>";

// =====================
// CEK UPLOAD
// =====================
if (!isset($_FILES['excel_file'])) {
    die("ERROR: File tidak dikirim");
}

if ($_FILES['excel_file']['error'] !== 0) {
    die("ERROR upload: " . $_FILES['excel_file']['error']);
}

echo "2. Upload OK<br>";
echo "<pre>";
var_dump($_FILES);
echo "</pre>";

$file = $_FILES['excel_file']['tmp_name'];

if (!file_exists($file)) {
    die("ERROR: File tmp tidak ditemukan");
}

echo "3. File ditemukan: $file <br>";

// =====================
// PARSE XLSX
// =====================
if ($xlsx = SimpleXLSX::parse($file)) {

    echo "4. Parse XLSX BERHASIL<br>";

    $rows = $xlsx->rows();
    $total = count($rows);

    echo "Total baris: $total <br>";

    if ($total <= 1) {
        die("ERROR: Data kosong atau hanya header");
    }

    echo "<pre>";
    print_r($rows[0]); // header
    echo "</pre>";

    // =====================
    // LOOP DATA
    // =====================
    for ($i = 1; $i < $total; $i++) {

        echo "<hr>";
        echo "Processing baris ke-$i <br>";

        if (!isset($rows[$i])) {
            echo "Baris tidak ada<br>";
            continue;
        }

        echo "<pre>";
        print_r($rows[$i]);
        echo "</pre>";

        // CEK INDEX AMAN
        $kodejdwl_row        = isset($rows[$i][0]) ? mysql_real_escape_string(trim($rows[$i][0])) : '';
        $nisn                = isset($rows[$i][1]) ? mysql_real_escape_string(trim($rows[$i][1])) : '';
        $nilai_sas           = isset($rows[$i][3]) ? mysql_real_escape_string(trim($rows[$i][3])) : '';
        $deskripsi_tertinggi = isset($rows[$i][4]) ? mysql_real_escape_string(trim($rows[$i][4])) : '';
        $deskripsi_terendah  = isset($rows[$i][5]) ? mysql_real_escape_string(trim($rows[$i][5])) : '';

        echo "Data parsed:<br>";
        echo "kodejdwl: $kodejdwl_row <br>";
        echo "nisn: $nisn <br>";
        echo "nilai: $nilai_sas <br>";

        if ($kodejdwl_row === "" || $nisn === "") {
            echo "SKIP: kodejdwl atau nisn kosong<br>";
            continue;
        }

        // =====================
        // CEK DATA DI DB
        // =====================
        $cek_query = "SELECT * FROM rb_nilai_sas WHERE kodejdwl='$kodejdwl_row' AND nisn='$nisn'";
        echo "Query cek: $cek_query <br>";

        $cek = mysql_query($cek_query);

        if (!$cek) {
            die("ERROR query cek: " . mysql_error());
        }

        $jumlah = mysql_num_rows($cek);
        echo "Jumlah ditemukan: $jumlah <br>";

        // =====================
        // INSERT / UPDATE
        // =====================
        if ($jumlah > 0) {
            $query = "UPDATE rb_nilai_sas SET 
                        nilai='$nilai_sas', 
                        deskripsi='$deskripsi_tertinggi', 
                        deskripsi_terendah='$deskripsi_terendah', 
                        waktu_input=NOW()
                      WHERE kodejdwl='$kodejdwl_row' AND nisn='$nisn'";
            echo "MODE: UPDATE<br>";
        } else {
            $query = "INSERT INTO rb_nilai_sas 
                        (kodejdwl, nisn, nilai, deskripsi, deskripsi_terendah, waktu_input)
                      VALUES 
                        ('$kodejdwl_row', '$nisn', '$nilai_sas', '$deskripsi_tertinggi', '$deskripsi_terendah', NOW())";
            echo "MODE: INSERT<br>";
        }

        echo "Query eksekusi:<br>$query <br>";

        $exec = mysql_query($query);

        if (!$exec) {
            echo "❌ ERROR simpan baris ke-$i: " . mysql_error() . "<br>";
            // optional: stop langsung
            // die();
        } else {
            echo "✅ Berhasil simpan baris ke-$i<br>";
        }
    }

    echo "<hr><h3>SELESAI IMPORT</h3>";

} else {
    echo "ERROR PARSE XLSX: ";
    echo SimpleXLSX::parseError();
}