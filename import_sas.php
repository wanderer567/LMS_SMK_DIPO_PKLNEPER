<?php
if (!isset($_GET['kodejdwl']) || !isset($_GET['kode_kelas'])) {
    echo "<script>document.location='index.php';</script>";
    exit;
}
require_once 'Classes/PHPExcel.php';
require_once 'config/koneksi.php'; // koneksi ke MySQL



if ($_FILES['excel_file']['error'] == 0) {
    $file = $_FILES['excel_file']['tmp_name'];
    $excel = PHPExcel_IOFactory::load($file);
    $sheet = $excel->getActiveSheet();

    foreach ($sheet->getRowIterator() as $i => $row) {
        if ($i == 1) continue; // Lewati header

        $kodejdwl = trim($sheet->getCell("A$i")->getValue());
        $nisn = trim($sheet->getCell("B$i")->getValue());
        $nilai_sas = trim($sheet->getCell("D$i")->getValue());
        $deskripsi_tertinggi = trim($sheet->getCell("E$i")->getValue());
        $deskripsi_terendah = trim($sheet->getCell("F$i")->getValue());

        // Cek apakah data sudah ada
        $cek = mysql_query("SELECT * FROM rb_nilai_sas WHERE kodejdwl = '$kodejdwl' AND nisn = '$nisn'");
        if (!$cek) {
            die("Query cek gagal: " . mysql_error());
        }

        if (mysql_num_rows($cek) > 0) {
            // Update
            $query = "UPDATE rb_nilai_sas SET 
                        nilai = '$nilai_sas', 
                        deskripsi = '$deskripsi_tertinggi', 
                        deskripsi_terendah = '$deskripsi_terendah',
                        waktu_input = NOW()
                      WHERE kodejdwl = '$kodejdwl' AND nisn = '$nisn'";
        } else {
            // Insert
            $query = "INSERT INTO rb_nilai_sas (kodejdwl, nisn, nilai, deskripsi, deskripsi_terendah, waktu_input)
                      VALUES ('$kodejdwl', '$nisn', '$nilai_sas', '$deskripsi_tertinggi', '$deskripsi_terendah', NOW())";
        }

        if (!mysql_query($query)) {
            echo "Gagal menyimpan data baris ke-$i: " . mysql_error() . "<br>";
        }
    }

    echo "<script>alert('Import berhasil!'); history.back();</script>";
} else {
    echo "<script>alert('Upload gagal.'); history.back();</script>";
}