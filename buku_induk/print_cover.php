<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cover Buku Induk</title>

<style>
@page{
    size: A4;
    margin: 2cm;
}

body{
    font-family: "Times New Roman", serif;
    font-size: 12px;
    text-align: center;
}

.box{
    display: inline-block;
    border: 1px solid #000;
    padding: 6px 20px;
    margin: 6px 0;
    font-weight: bold;
}

.logo{
    margin: 20px 0;
}

.logo img{
    width: 120px;
}

.judul{
    font-size: 18px;
    font-weight: bold;
    margin-top: 10px;
}

.subjudul{
    font-size: 16px;
    font-weight: bold;
    margin-top: 6px;
}

.box-sekolah{
    width: 70%;
    margin: 30px auto 0 auto;
    border: 2px solid #000;
    border-radius: 25px;
    padding: 20px;
    text-align: left;
    font-size: 12px;
}

.box-sekolah table{
    width: 100%;
}

.box-sekolah td{
    padding: 4px 6px;
    vertical-align: top;
}

.label{
    width: 40%;
}

.value{
    width: 60%;
}
</style>
</head>

<body>
<?php
include '../config/koneksi.php';
// Ambil data identitas sekolah dari tabel rb_identitas
$sql = "SELECT * FROM rb_identitas LIMIT 1";
$result = mysql_query($$sql);
$row = mysql_fetch_array($result);
?>

?>
<!-- ===== KOTAK ATAS ===== -->
<div class="box">Nomor Pokok Sekolah Nasional<br><?php echo $row['npsn']; ?> </div><br>
<div class="box">Kode Sekolah</div><br>
<div class="box">Nomor Statistik Sekolah</div>

<!-- ===== LOGO ===== -->
<div class="logo">
    <img src="logo.png" alt="Logo Sekolah">
</div>

<!-- ===== JUDUL ===== -->
<div class="judul">BUKU INDUK REGISTER</div>
<div class="judul">PESERTA DIDIK</div>
<div class="subjudul">KURIKULUM MERDEKA</div>
<div class="subjudul">SEKOLAH MENENGAH KEJURUAN</div>
<div class="subjudul">(SMK)</div>

<!-- ===== BOX IDENTITAS SEKOLAH ===== -->
<div class="box-sekolah">
<table>
<tr>
    <td class="label">NAMA SEKOLAH</td>
    <td class="value">: SMK ISLAM DIPONEGORO LOSARI</td>
</tr>
<tr>
    <td>ALAMAT SEKOLAH</td>
    <td>: JL. JENDERAL SUDIRMAN NO. 34</td>
</tr>
<tr>
    <td></td>
    <td>KEC. LOSARI KAB. BREBES</td>
</tr>
<tr>
    <td>KODE POS</td>
    <td>: 52255</td>
</tr>
<tr>
    <td>DESA/KELURAHAN</td>
    <td>: LOSARILOR</td>
</tr>
<tr>
    <td>KECAMATAN</td>
    <td>: LOSARILOR</td>
</tr>
<tr>
    <td>KOTA/KABUPATEN</td>
    <td>: BREBES</td>
</tr>
<tr>
    <td>PROVINSI</td>
    <td>: JAWA TENGAH</td>
</tr>
<tr>
    <td>TAHUN AJARAN</td>
    <td>: 2024 / 2025</td>
</tr>
</table>
</div>

</body>
</html>
