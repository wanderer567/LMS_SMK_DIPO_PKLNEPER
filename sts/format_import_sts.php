<?php

require_once '../Classes/PHPExcel.php';
if (!file_exists('../Classes/PHPExcel.php')) {
    die('File PHPExcel.php tidak ditemukan!');
}

// Bersihkan output buffer untuk mencegah error headers
while (ob_get_level()) {
    ob_end_clean();
}

// Debug info sebelum download
error_log('Jumlah siswa: ' . ($row - 2)); // baris - 2 karena baris pertama header
error_log('Nama file Excel: ' . $filename);

// Pastikan objek PHPExcel ada
if (!isset($objPHPExcel)) {
    error_log('Error: Objek PHPExcel tidak dibuat!');
    die('Terjadi kesalahan saat membuat file Excel.');
}

// Header untuk download Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Coba tulis file Excel ke output dengan try/catch
try {
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    error_log('File Excel berhasil dikirim ke browser.');
} catch (Exception $e) {
    error_log('Error PHPExcel: ' . $e->getMessage());
    die('Terjadi kesalahan saat menulis file Excel.');
}

exit;
