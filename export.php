<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (file_exists('Classes/PHPExcel.php')) {
    echo "PHPExcel ditemukan.";
    require_once 'Classes/PHPExcel.php';
    echo "<br>PHPExcel berhasil di-load.";
} else {
    echo "PHPExcel TIDAK ditemukan.";
}
?>