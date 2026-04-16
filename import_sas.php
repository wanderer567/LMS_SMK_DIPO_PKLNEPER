<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h2>DEBUG IMPORT XLSX</h2>";

// =====================
// STEP 1: CEK GET
// =====================
echo "<b>STEP 1: CEK GET</b><br>";

if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    die("❌ ERROR: GET tidak lengkap");
}

echo "✅ GET OK<br>";
echo "kodejdwl: " . $_GET['kodejdwl'] . "<br>";
echo "kode_kelas: " . $_GET['kode_kelas'] . "<br><hr>";


// =====================
// STEP 2: LOAD FILE
// =====================
echo "<b>STEP 2: LOAD LIBRARY</b><br>";

$pathXLSX = __DIR__ . '/../Classes/SimpleXLSX.php';

if (!file_exists($pathXLSX)) {
    die("❌ ERROR: SimpleXLSX.php tidak ditemukan di: $pathXLSX");
}

require_once $pathXLSX;

echo "✅ SimpleXLSX loaded<br>";

require_once 'config/koneksi.php';
echo "✅ koneksi.php loaded<br><hr>";


// =====================
// STEP 3: CEK CLASS
// =====================
echo "<b>STEP 3: CEK CLASS</b><br>";

echo "SimpleXLSX (tanpa namespace): ";
var_dump(class_exists('SimpleXLSX'));

echo "SimpleXLSX (namespace): ";
var_dump(class_exists('Shuchkin\SimpleXLSX'));

if (class_exists('Shuchkin\SimpleXLSX')) {
    echo "✅ Pakai namespace<br>";
    $classXLSX = 'Shuchkin\SimpleXLSX';
} elseif (class_exists('SimpleXLSX')) {
    echo "✅ Tanpa namespace<br>";
    $classXLSX = 'SimpleXLSX';
} else {
    die("❌ ERROR: Class SimpleXLSX tidak ditemukan");
}

echo "<hr>";


// =====================
// STEP 4: CEK UPLOAD
// =====================
echo "<b>STEP 4: CEK UPLOAD</b><br>";

if (!isset($_FILES['excel_file'])) {
    die("❌ ERROR: File tidak dikirim");
}

echo "<pre>";
print_r($_FILES);
echo "</pre>";

if ($_FILES['excel_file']['error'] != 0) {
    die("❌ ERROR upload code: " . $_FILES['excel_file']['error']);
}

$file = $_FILES['excel_file']['tmp_name'];

if (!file_exists($file)) {
    die("❌ ERROR: file tmp tidak ditemukan");
}

echo "✅ Upload OK<br>";
echo "File path: $file<br><hr>";


// =====================
// STEP 5: PARSE XLSX
// =====================
echo "<b>STEP 5: PARSE XLSX</b><br>";

if ($xlsx = $classXLSX::parse($file)) {
    echo "✅ Parse berhasil<br>";
} else {
    echo "❌ Parse gagal: ";
    if (method_exists($classXLSX, 'parseError')) {
        echo $classXLSX::parseError();
    } else {
        echo "Unknown error";
    }
    die();
}

echo "<hr>";


// =====================
// STEP 6: AMBIL DATA
// =====================
echo "<b>STEP 6: AMBIL DATA</b><br>";

$rows = $xlsx->rows();
$total = count($rows);

echo "Total baris: $total<br>";

if ($total <= 1) {
    die("❌ ERROR: Data kosong / hanya header");
}

echo "Header:<br><pre>";
print_r($rows[0]);
echo "</pre><hr>";


// =====================
// STEP 7: LOOP DATA
// =====================
echo "<b>STEP 7: LOOP DATA</b><br>";

for ($i = 1; $i < $total; $i++) {

    echo "<hr><b>Baris ke-$i</b><br>";

    if (!isset($rows[$i])) {
        echo "⚠️ Baris tidak ada<br>";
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
    echo "kodejdwl: $kodejdwl<br>";
    echo "nisn: $nisn<br>";
    echo "nilai: $nilai_sas<br>";

    if ($kodejdwl == "" || $nisn == "") {
        echo "⚠️ SKIP (kosong)<br>";
        continue;
    }

    // =====================
    // STEP 8: CEK DB
    // =====================
    $cek_query = "SELECT * FROM rb_nilai_sas 
                  WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'";

    echo "Query cek:<br>$cek_query<br>";

    $cek = mysql_query($cek_query);

    if (!$cek) {
        die("❌ ERROR query cek: " . mysql_error());
    }

    $jumlah = mysql_num_rows($cek);
    echo "Jumlah ditemukan: $jumlah<br>";

    // =====================
    // STEP 9: INSERT / UPDATE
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

    echo "Query:<br>$query<br>";

    $exec = mysql_query($query);

    if (!$exec) {
        echo "❌ ERROR simpan: " . mysql_error() . "<br>";
    } else {
        echo "✅ Berhasil simpan<br>";
    }
}

echo "<hr><h3>SELESAI</h3>";