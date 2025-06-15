<?php
require_once 'Classes/PHPExcel.php';
require_once 'config/koneksi.php'; // koneksi ke MySQL

if ($_FILES['excel_file']['error'] == 0) {
    $file = $_FILES['excel_file']['tmp_name'];
    $excel = PHPExcel_IOFactory::load($file);
    $sheet = $excel->getActiveSheet();

    foreach ($sheet->getRowIterator() as $i => $row) {
        if ($i == 1) continue; // Lewati header

        $kodejdwl = $sheet->getCell("A$i")->getValue();
        $nisn = $sheet->getCell("B$i")->getValue();
        // $nama = $sheet->getCell("C$i")->getValue();
        $nilai_sas = $sheet->getCell("D$i")->getValue();
        $deskripsi_tertinggi = $sheet->getCell("E$i")->getValue();
        $deskripsi_terendah = $sheet->getCell("F$i")->getValue();

        $query = "INSERT INTO nilai_sas (kodejdwl, nisn, nilai_sas, deskripsi_tertinggi, deskripsi_terendah, waktu_input)
                  VALUES ('$kodejdwl', '$nisn', '$nilai_sas', '$deskripsi_tertinggi', '$deskripsi_terendah', NOW())";
        mysql_query($query);
    }

    echo "Import berhasil!";
} else {
    echo "Upload gagal.";
}
