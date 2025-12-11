<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
error_reporting(0);
include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";
$skp = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_sikap_semester where id_tahun_akademik='$_GET[tahun]' AND nisn='$_GET[id]' AND kode_kelas='$_GET[kelas]'"));
?>
<html>

<head>
  <title>Hal 6 - Raport Siswa</title>
  <script>
    function handlePrint() {
      // Membuka dialog cetak
      window.print();

      // Setelah dialog cetak ditutup, kembali ke halaman sebelumnya
      setTimeout(() => {
        window.close();
      }, 500); // Tambahkan sedikit jeda untuk memastikan dialog selesai ditutup
    }
  </script>
  <link rel="stylesheet" href="../bootstrap/css/printer.css">
</head>

<body onload="handlePrint()">
  <?php
  $t = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik where id_tahun_akademik='$_GET[tahun]'"));
  $s = mysql_fetch_array(mysql_query("SELECT a.*, b.*, c.nama_guru as walikelas, c.nip FROM rb_siswa a 
                                      JOIN rb_kelas b ON a.kode_kelas=b.kode_kelas 
                                        LEFT JOIN rb_guru c ON b.nip=c.nip where a.nisn='$_GET[id]'"));
  $kepsek = mysql_fetch_array(mysql_query("SELECT * FROM rb_users where level!='superuser' AND jabatan='Kepala Sekolah' ORDER BY id_user DESC"));
  $identitas = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah"));
  if (substr($_GET[tahun], 4, 5) == '1') {
    $semester = 'Ganjil';
  } else {
    $semester = 'Genap';
  }
  $iden = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));
  echo "<table width=100%>
        <tr><td>Nama Peserta Didik</td>       <td> : <b>$s[nama]</b> </td>       <td width=140px>Kelas </td>   <td>: $s[nama_kelas]</td></tr>
        <tr><td>NIS/NISN</td>                 <td> : $s[nisn]</td>        <td>Fase </td> <td>: $s[fase]</td></tr>
        <tr><td width=140px>Sekolah</td> <td> : $iden[nama_sekolah] </td>     <td>Semester </td> <td>: $semester</td></tr>
        <tr>   <td>Alamat</td>                <td> : $iden[alamat_sekolah] </td>         <td>Tahun Ajaran </td> <td>: $t[keterangan]</td></tr>
      </table><br>";

  echo "<b>C. Ektrakulikuler</b>
      <table id='tablemodul1' width=100% border=1>
          <tr>
            <th width='40px'>No</th>
            <th width='30%'>Ektrakulikuler</th>
            <th>Keterangan</th>
          </tr>";

  $extra = mysql_query("SELECT * FROM rb_nilai_extrakulikuler where id_tahun_akademik='$_GET[tahun]' AND nisn='$_GET[id]' AND kode_kelas='$_GET[kelas]'");
  if (mysql_num_rows($extra) > 0) {
    $no = 1;
    while ($ex = mysql_fetch_array($extra)) {
      echo "<tr>
                      <td>$no</td>
                      <td>$ex[kegiatan]</td>
                      <td align='center'>$ex[deskripsi]</td>
                    </tr>";
      $no++;
    }
  } else {
    echo "<tr>
            <td  align='center'>-</td>
            <td  align='center'>-</td>
            <td  align='center'>-</td>
            </tr>";
  }
  echo "</table>";

  // echo "<b>D. Prestasi</b>
  //       <table id='tablemodul1' width=100% border=1>
  //           <tr>
  //             <th width='40px'>No</th>
  //             <th width='30%'>Jenis Kegiatan</th>
  //             <th>Keterangan</th>
  //           </tr>";

  //           $prestasi = mysql_query("SELECT * FROM rb_nilai_prestasi where id_tahun_akademik='$_GET[tahun]' AND nisn='$_GET[id]' AND kode_kelas='$_GET[kelas]'");
  //           $no = 1;
  //           while ($pr = mysql_fetch_array($prestasi)){
  //             echo "<tr>
  //                     <td>$no</td>
  //                     <td>$pr[jenis_kegiatan]</td>
  //                     <td>$pr[keterangan]</td>
  //                   </tr>";
  //               $no++;
  //           }
  //       echo "</table>";
  $rekapAbsen = mysql_fetch_array(mysql_query("
    SELECT 
        tanggal,
        SUM(CASE WHEN kode_kehadiran = 'S' THEN 1 ELSE 0 END) AS sakit,
        SUM(CASE WHEN kode_kehadiran = 'I' THEN 1 ELSE 0 END) AS izin,
        SUM(CASE WHEN kode_kehadiran = 'A' THEN 1 ELSE 0 END) AS alpa
    FROM (
        SELECT DISTINCT tanggal, kode_kehadiran 
        FROM rb_absensi_siswa 
        WHERE id_tahun_akademik = '$_GET[tahun]' 
        AND nisn = '$_GET[id]'
    ) AS distinct_absen
"));



  echo "<b>D. Ketidak hadiran</b>
      <table id='tablemodul1' width=85% border=1>
        <tr><td width='70%'>Sakit</td>  <td width='30px' align=center>{$rekapAbsen['sakit']}</td> <td align=center>Hari</td> </tr>
        <tr><td>Izin</td>               <td align=center>{$rekapAbsen['izin']}</td> <td align=center>Hari</td> </tr>
        <tr><td>Tanpa Keterangan</td>   <td align=center>{$rekapAbsen['alpa']}</td> <td align=center>Hari</td> </tr>
      </table>";

  // echo "<b>E. Catatan Wali Kelas</b>
  //       <table id='tablemodul1' width=100% height=80px border=1>
  //         <tr><td></td></tr>
  //       </table>";

  // echo "<b>G. Tanggapan Orang tua / Wali</b>
  //       <table id='tablemodul1' width=100% height=80px border=1>
  //         <tr><td></td></tr>
  //       </table><br/>";

  ?>
  <?php
  if (strpos($t['nama_tahun'], 'Genap') !== false) {
    echo "<table border='0' width='100%'>
            <tr>
                <td>Berdasarkan hasil pencapaian kompetensi peserta didik dinyatakan: Naik / Tinggal di Kelas X / XI / XII</td>
            </tr>
            <tr>
                <td>*) Coret yang tidak perlu.</td>
            </tr>
          </table><br/>";
  }
  ?>
  <table border="0" width="100%">
    <tr>
      <!-- Orang Tua / Wali — rata kiri -->
      <td width="50%" align="left" style="text-align:left;">
        Orang Tua / Wali
      </td>

      <!-- Wali Kelas — rata kanan -->
      <td width="50%" align="right" style="text-align:right;">
        Brebes, <?php echo tgl_raport(date("Y-06-21")); ?><br>
        Wali Kelas
      </td>
    </tr>

    <tr>
      <!-- Tanda tangan Orang Tua / Wali — tetap kiri -->
      <td align="left" style="text-align:left;">
        <br><br><br>
        ...................................<br><br>
      </td>

      <!-- Tanda tangan Wali Kelas — kanan -->
      <td align="right" style="text-align:right;" valign="top">
        <br><br><br>
        <b style="text-align:left;"><?php echo $s['walikelas']; ?><br>
          <span style="float:left;">NIP : -</span></b>
      </td>
    </tr>

    <tr>
      <!-- Kepala sekolah — tengah -->
      <td colspan="2" align="center" style="text-align:center;" valign="top">
        <br><br><br>
        Mengetahui<br>
        Kepala <?php echo $identitas['nama_sekolah']; ?><br><br><br><br><br>
        <b><?php echo $kepsek['nama_lengkap']; ?><br>
          NIP : -</b>
      </td>
    </tr>
  </table>


</body>

</html>