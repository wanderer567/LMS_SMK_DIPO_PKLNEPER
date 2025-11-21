<?php
ob_start();

// coba cek apakah ada output sebelum header
echo "DEBUG_START\n";

// Nonaktif error
error_reporting(E_ALL);

// load PHPExcel
require_once '../Classes/PHPExcel.php';

// Cek apakah ada output yang keluar
$buffer = ob_get_contents();
file_put_contents("debug_output.txt", $buffer);

while (ob_get_level()) ob_end_clean();

echo "CEK debug_output.txt di folder yang sama";
exit;
