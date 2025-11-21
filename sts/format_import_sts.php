<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "debug start<br>";

require_once "../Classes/PHPExcel.php";

echo "debug after load<br>";

$obj = new PHPExcel();

echo "debug object created<br>";
