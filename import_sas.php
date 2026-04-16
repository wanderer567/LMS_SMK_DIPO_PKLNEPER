<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h2>DEBUG IMPORT NILAI SAS</h2>";

// =====================
// CEK PARAMETER GET
// =====================
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    die("ERROR: parameter GET tidak lengkap (kodejdwl / kode_kelas)");
}

echo "1. GET parameter OK<br>";
echo "kodejdwl: " . $_GET['kodejdwl'] . "<br>";
echo "kode_kelas: " . $_GET['kode_kelas'] . "<br>";

// =====================
// LOAD FILE
// =====================
if (!file_exists('Classes/SimpleXLSX.php')) {
    die("ERROR: SimpleXLSX.php tidak ditemukan");
}

require_once 'Classes/SimpleXLSX.php';

if (!file_exists('config/koneksi.php')) {
    die("ERROR: koneksi.php tidak ditemukan");
}

require_once 'config/koneksi.php';

echo "2. Library & koneksi OK<br>";

// =====================
// CEK UPLOAD
// =====================
if (!isset($_FILES['excel_file'])) {
    die("ERROR: File tidak dikirim");
}

echo "3. FILES:<br><pre>";
print_r($_FILES);
echo "</pre>";

if ($_FILES['excel_file']['error'] != 0) {
    die("ERROR upload code: " . $_FILES['excel_file']['error']);
}

$file = $_FILES['excel_file']['tmp_name'];

if (!file_exists($file)) {
    die("ERROR: file tmp tidak ditemukan");
}

echo "4. File ditemukan: $file <br>";

// =====================
// PARSE XLSX
// =====================
if ($xlsx = SimpleXLSX::parse($file)) {

    echo "5. Parse XLSX BERHASIL<br>";

    $rows = $xlsx->rows();
    $total = count($rows);

    echo "Total baris: $total <br>";

    if ($total <= 1) {
        die("ERROR: file kosong / hanya header");
    }

    echo "Header:<br><pre>";
    print_r($rows[0]);
    echo "</pre>";

    // =====================
    // LOOP DATA
    // =====================
    for ($i = 1; $i < $total; $i++) {

        echo "<hr>Baris ke-$i<br>";

        if (!isset($rows[$i])) {
            echo "Baris tidak ada<br>";
            continue;
        }

        echo "<pre>";
        print_r($rows[$i]);
        echo "</pre>";

        // AMANKAN INDEX
        $kodejdwl            = isset($rows[$i][0]) ? mysql_real_escape_string(trim($rows[$i][0])) : '';
        $nisn                = isset($rows[$i][1]) ? mysql_real_escape_string(trim($rows[$i][1])) : '';
        $nilai_sas           = isset($rows[$i][3]) ? mysql_real_escape_string(trim($rows[$i][3])) : '';
        $deskripsi_tertinggi = isset($rows[$i][4]) ? mysql_real_escape_string(trim($rows[$i][4])) : '';
        $deskripsi_terendah  = isset($rows[$i][5]) ? mysql_real_escape_string(trim($rows[$i][5])) : '';

        echo "Parsed:<br>";
        echo "kodejdwl = $kodejdwl<br>";
        echo "nisn = $nisn<br>";
        echo "nilai = $nilai_sas<br>";

        if ($kodejdwl == "" || $nisn == "") {
            echo "SKIP: kosong<br>";
            continue;
        }

        // =====================
        // CEK DATA
        // =====================
        $cek_query = "SELECT * FROM rb_nilai_sas 
                      WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'";

        echo "Query cek:<br>$cek_query<br>";

        $cek = mysql_query($cek_query);

        if (!$cek) {
            die("ERROR QUERY CEK: " . mysql_error());
        }

        $jumlah = mysql_num_rows($cek);
        echo "Jumlah data: $jumlah<br>";

        // =====================
        // INSERT / UPDATE
        // =====================
        if ($jumlah > 0) {

            $query = "UPDATE rb_nilai_sas SET 
                        nilai='$nilai_sas',
                        deskripsi='$deskripsi_tertinggi',
                        deskripsi_terendah='$deskripsi_terendah',
                        waktu_input=NOW()
                      WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'";

            echo "MODE: UPDATE<br>";

        } else {

            $query = "INSERT INTO rb_nilai_sas 
                        (kodejdwl, nisn, nilai, deskripsi, deskripsi_terendah, waktu_input)
                      VALUES 
                        ('$kodejdwl', '$nisn', '$nilai_sas', '$deskripsi_tertinggi', '$deskripsi_terendah', NOW())";

            echo "MODE: INSERT<br>";
        }

        echo "Query eksekusi:<br>$query<br>";

        $exec = mysql_query($query);

        if (!$exec) {
            echo "❌ ERROR simpan baris ke-$i: " . mysql_error() . "<br>";
            // bisa pakai die() kalau mau stop langsung
        } else {
            echo "✅ Berhasil baris ke-$i<br>";
        }
    }

    echo "<hr><h3>IMPORT SELESAI</h3>";

} else {
    echo "❌ ERROR PARSE: ";
    echo SimpleXLSX::parseError();
}