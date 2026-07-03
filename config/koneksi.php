<?php
// prod
date_default_timezone_set('Asia/Jakarta');
// $server = "127.0.0.1";
// $username = "root";
// $password = "";
// $database = "perpus-dipo";
// $server = "127.0.0.1";
// $username = "u610515881_db_diponegoro";
// $password = "SMKI-Dipo@1";
// $database = "u610515881_db_diponegoro";


// PRODUCTION VPS
$server2 = "127.0.0.1";
$username2 = "diponegoro_db";
$password2 = "diponegoro@123smk";
$database2 = "diponegoro_db";

// DEVELOPMENT VPS
$server3 = getenv('DB_HOST') ?: "127.0.0.1";
$username3 = getenv('DB_USER') ?: "diponegoro";
$password3 = getenv('DB_PASS') ?: "diponegoro@12smk";
$database3 = getenv('DB_NAME') ?: "diponegoro";

$mode = "dev";

if ($mode == "prod") {
	mysql_connect($server, $username, $password);
	mysql_select_db($database);
}elseif($mode == "prod-vps"){
	mysql_connect($server2, $username2, $password2);
	mysql_select_db($database2);
}
else{
	mysql_connect($server3, $username3, $password3);
	mysql_select_db($database3);
}

function anti_injection($data)
{
	$filter = mysql_real_escape_string(stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES))));
	return $filter;
}

function average($arr)
{
	if (!is_array($arr))
		return false;
	return array_sum($arr) / count($arr);
}

function cek_session_admin()
{
	$level = $_SESSION[level];
	if ($level != 'superuser' and $level != 'kepala' and $_SESSION['is_penjamin_mutu'] != true) {
		echo "<script>document.location='index.php';</script>";
	}
}

function cek_walikelas()
{
	session_start();
	$id = $_SESSION['id'];
	$kd = isset($_GET['id']) ? $_GET['id'] : '';

	$cek = mysql_query("SELECT kode_kelas FROM rb_kelas WHERE nip='$id'");
	if (mysql_num_rows($cek) > 0) {
		$data = mysql_fetch_array($cek);
		$_SESSION['walikelas'] = true;

		// Jika parameter kd tidak cocok dengan kode_kelas, tendang
		if ($kd != '' && $kd != $data['kode_kelas']) {
			echo "<script>alert('Akses ditolak!'); document.location='index.php';</script>";
			exit;
		}
	} else {
		unset($_SESSION['walikelas']);
		echo "<script>document.location='index.php';</script>";
		exit;
	}
}

function cek_session_adminkhusus()
{
	session_start();

	$level = $_SESSION['level'];

	// Izinkan hanya jika level termasuk allowed ATAU punya flag tertentu
	if (
		$level == 'admin' || $level == 'superuser' || $level == 'kepala' ||
		isset($_SESSION['is_bk']) && $_SESSION['is_bk'] == true ||
		isset($_SESSION['is_kurikulum']) && $_SESSION['is_kurikulum'] == true ||
		isset($_SESSION['is_penjamin_mutu']) && $_SESSION['is_penjamin_mutu'] == true ||
		isset($_SESSION['is_kesiswaan']) && $_SESSION['is_kesiswaan'] == true
	) {
		// Akses diperbolehkan
		return;
	}

	// Selain itu, tendang
	echo "<script>alert('Akses ditolak!'); document.location='index.php';</script>";
	exit;
}




function cek_session_guru()
{
	$level = $_SESSION[level];
	if ($level != 'guru' and $level != 'superuser' and $level != 'kepala') {
		echo "<script>document.location='index.php';</script>";
	}
}

function cek_session_siswa()
{
	$level = $_SESSION[level];
	if ($level != 'siswa') {
		echo "<script>document.location='index.php';</script>";
	}
}

?>