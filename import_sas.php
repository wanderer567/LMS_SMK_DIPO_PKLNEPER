<?php
phpinfo();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// var_dump(function_exists('simplexml_load_string'));
// die();

echo "<small style='color:gray'>[DEBUG START]</small><br>";

// =====================
// STEP 1: CEK GET
// =====================
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<span style='color:red'>❌ GET tidak lengkap</span><br>";
} else {
    echo "✅ GET OK<br>";
}

// =====================
// STEP 2: LOAD LIBRARY
// =====================
$pathXLSX = __DIR__ . '/Classes/SimpleXLSX.php';

if (!file_exists($pathXLSX)) {
    echo "<span style='color:red'>❌ SimpleXLSX tidak ditemukan</span><br>";
} else {
    require_once $pathXLSX;
    echo "✅ SimpleXLSX loaded<br>";
}

require_once 'config/koneksi.php';
echo "✅ koneksi loaded<br>";

// =====================
// STEP 3: CEK CLASS
// =====================
$classXLSX = null;

if (class_exists('Shuchkin\SimpleXLSX')) {
    $classXLSX = 'Shuchkin\SimpleXLSX';
    echo "✅ Pakai namespace<br>";
} elseif (class_exists('SimpleXLSX')) {
    $classXLSX = 'SimpleXLSX';
    echo "✅ Tanpa namespace<br>";
} else {
    echo "<span style='color:red'>❌ Class tidak ditemukan</span><br>";
}

// =====================
// STEP 4: CEK UPLOAD
// =====================
if (!isset($_FILES['excel_file'])) {
    echo "<span style='color:red'>❌ File tidak dikirim</span><br>";
} else {
    if ($_FILES['excel_file']['error'] != 0) {
        echo "<span style='color:red'>❌ Upload error code: " . $_FILES['excel_file']['error'] . "</span><br>";
    } else {
        echo "✅ Upload OK<br>";
    }
}

// =====================
// STEP 5: PARSE XLSX
// =====================
if (!empty($_FILES['excel_file']['tmp_name']) && $classXLSX) {

    $file = $_FILES['excel_file']['tmp_name'];

    if ($xlsx = $classXLSX::parse($file)) {

        echo "✅ Parse berhasil<br>";

        $rows = $xlsx->rows();
        $total = count($rows);

        echo "📊 Total baris: $total<br>";

        // =====================
        // LOOP DATA
        // =====================
        for ($i = 1; $i < $total; $i++) {

            // Ambil data dengan aman
            $kodejdwl = isset($rows[$i][0]) ? mysql_real_escape_string(trim($rows[$i][0])) : '';
            $nisn     = isset($rows[$i][1]) ? mysql_real_escape_string(trim($rows[$i][1])) : '';
            $nilai    = isset($rows[$i][3]) ? mysql_real_escape_string(trim($rows[$i][3])) : '';
            $desk_t   = isset($rows[$i][4]) ? mysql_real_escape_string(trim($rows[$i][4])) : '';
            $desk_r   = isset($rows[$i][5]) ? mysql_real_escape_string(trim($rows[$i][5])) : '';

            if ($kodejdwl == "" || $nisn == "") {
                echo "<small>⚠️ Baris $i dilewati (kosong)</small><br>";
                continue;
            }

            // CEK DATA
            $cek = mysql_query("SELECT * FROM rb_nilai_sas 
                                WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'");

            if (!$cek) {
                echo "<span style='color:red'>❌ Query cek error: " . mysql_error() . "</span><br>";
                continue;
            }

            if (mysql_num_rows($cek) > 0) {

                $query = "UPDATE rb_nilai_sas SET 
                            nilai='$nilai',
                            deskripsi='$desk_t',
                            deskripsi_terendah='$desk_r',
                            waktu_input=NOW()
                          WHERE kodejdwl='$kodejdwl' AND nisn='$nisn'";

                $mode = "UPDATE";

            } else {

                $query = "INSERT INTO rb_nilai_sas 
                            (kodejdwl, nisn, nilai, deskripsi, deskripsi_terendah, waktu_input)
                          VALUES 
                            ('$kodejdwl', '$nisn', '$nilai', '$desk_t', '$desk_r', NOW())";

                $mode = "INSERT";
            }

            if (!mysql_query($query)) {
                echo "<span style='color:red'>❌ Baris $i gagal ($mode): " . mysql_error() . "</span><br>";
            } else {
                echo "<small>✅ Baris $i berhasil ($mode)</small><br>";
            }
        }

        echo "<br><b>🎉 Import selesai</b>";

    } else {
        echo "<span style='color:red'>❌ Parse gagal: ";
        if (method_exists($classXLSX, 'parseError')) {
            echo $classXLSX::parseError();
        }
        echo "</span><br>";
    }

} else {
    echo "<span style='color:red'>❌ Tidak bisa proses file</span><br>";
}

echo "<br><small style='color:gray'>[DEBUG END]</small>";