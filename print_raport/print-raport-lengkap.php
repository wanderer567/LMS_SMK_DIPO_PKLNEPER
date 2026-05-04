<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
error_reporting(0);
include "../config/koneksi.php";
include "../config/fungsi_indotgl.php";
$s = mysql_fetch_array(mysql_query("SELECT * FROM rb_siswa where nisn='$_GET[id]'"));
$identitas = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));

$logo_path = !empty($identitas['logo']) ? "../images/logo/" . $identitas['logo'] : "logo.png";
?>

<!DOCTYPE html>
<html>

<head>
  <title>Raport Lengkap Siswa</title>
  <link rel="stylesheet" href="../bootstrap/css/printer.css">
  <style>
    body {
      margin: 0;
      padding: 0;
    }

    @media print {
      .page-break {
        page-break-before: always;
      }

      @page :first {
        margin-top: 2.5cm;
        margin-bottom: 2.5cm;
        margin-left: 2cm;
        margin-right: 2cm;
      }

      body {
        margin: 0;
      }
    }

    header {
      text-align: center;
      margin-top: 30px;
    }

    header h1 {
      font-size: 24px;
      line-height: 1.3;
    }

    .content-wrapper {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: center;
      min-height: 51vh;
      /* bisa disesuaikan */
      text-align: center;
      margin-top: 35px;
      margin-bottom: 150px;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      font-size: 18px;
    }

    .logo-sekolah {
      width: 170px;
      display: block;
      margin: 40px auto 40px auto;
      /* atas dan bawah sama agar benar-benar di tengah */
    }
  </style>
  <script>
    function handlePrint() {
      window.print();
      setTimeout(() => {
        // window.close();
      }, 500);
    }
  </script>
</head>

<body onload="handlePrint()">

  <div id="cover">
    <!-- Cover -->
    <header>
      <h1>
        LAPORAN <br>
        HASIL BELAJAR PESERTA DIDIK <br>
        SEKOLAH MENENGAH KEJURUAN (SMK)
      </h1>
    </header>

    <div class="content-wrapper">
      <img src="<?php echo $logo_path; ?>" class="logo-sekolah">

      <div style="margin: 20px 0;">
        <div>
          <span style="font-size: 16px; display: block;">Nama Siswa :</span>
          <h3 style="border:1px solid #000; width:400px; padding:10px; margin:10px auto;">
            <?= $s['nama']; ?>
          </h3>
        </div>
        <div>
          <span style="font-size: 16px; display: block;">NIS / NISN :</span>
          <h3 style="border:1px solid #000; width:400px; padding:8px; margin:10px auto;">
            <?= $s['nipd'] . ' / ' . $s['nisn']; ?>
          </h3>
        </div>
      </div>

    </div>

    <footer>
      <p style="font-size: 20px; font-weight: bold; margin-bottom: 5px;">
        YAYASAN WAKAF ISLAM DIPONEGORO <br>
        <?= strtoupper($identitas['nama_sekolah']); ?>
      </p>

      <p style="font-style: italic; font-size: 18px; margin-top: 0;">
        Alamat : <?= $identitas['alamat_sekolah']; ?> Telp. <?= $identitas['no_telpon']; ?> <br>
        <?= $identitas['kecamatan']; ?> - <?= $identitas['kabupaten_kota']; ?> <?= $identitas['kode_pos']; ?> |
        Email : <?= $identitas['email']; ?>
      </p>
    </footer>
  </div>

  <div class="page-break"></div>


  <!-- Halaman 1 -->
  <h1 align=center>RAPORT <br>SEKOLAH MENENGAH KEJURUAN <br> (SMK)</h1><br>

  <table style='font-size:23px' width='100%'>
    <tr>
      <td width='180px'>Nama Sekolah</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[nama_sekolah]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>NPSN/NSS</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[npsn]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>NSS</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[nss]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>Alamat Sekolah</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[alamat_sekolah]"; ?></td>
    </tr>
    <tr>
      <td width='180px'></td>
      <td width='10px'> </td>
      <td> <?php echo "Kode Pos $identitas[kode_pos], Telp. $identitas[no_telpon]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>Kelurahan</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[kelurahan]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>Kecamatan</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[kecamatan]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>Kabupaten/Kota</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[kabupaten_kota]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>Provinsi</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[provinsi]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>Website</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[website]"; ?></td>
    </tr>
    <tr>
      <td width='180px'>E-Mail</td>
      <td width='10px'> : </td>
      <td> <?php echo "$identitas[email]"; ?></td>
    </tr>
  </table>

  <div class="page-break"></div>
  <h1 align=center>IDENTITAS PESERTA DIDIK</h1><br>

  <table style='font-size:15px' width='100%'>
    <tr>
      <td width='25px'>1.</td>
      <td width='190px'>Nama Lengkap Peserta Didik</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nama]"; ?></td>
    </tr>
    <tr>
      <td>2.</td>
      <td width='190px'>Nomor Induk/NISN</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nipd] / $s[nisn]"; ?></td>
    </tr>
    <tr>
      <td>3.</td>
      <td width='190px'>Tempat,Tanggal Lahir</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[tempat_lahir], " . tgl_raport($s[tanggal_lahir]); ?></td>
    </tr>
    <tr>
      <td>4.</td>
      <td width='190px'>Jenis Kelamin</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[jenis_kelamin]"; ?></td>
    </tr>
    <tr>
      <td>5.</td>
      <td width='190px'>Agama</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nama_agama]"; ?></td>
    </tr>
    <tr>
      <td>6.</td>
      <td width='190px'>Status dalam Keluarga</td>
      <td width='10px'> : </td>
      <td> <?php echo "Anak Kandung"; ?></td>
    </tr>
    <tr>
      <td>7.</td>
      <td width='190px'>Anak ke</td>
      <td width='10px'> : </td>
      <td> <?php echo "-"; ?></td>
    </tr>
    <tr>
      <td>8.</td>
      <td width='190px'>Alamat Peserta Didik</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[alamat]"; ?></td>
    </tr>
    <tr>
      <td>9.</td>
      <td width='190px'>Nomor Telepon Rumah</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[telepon]"; ?></td>
    </tr>
    <tr>
      <td>10.</td>
      <td width='190px'>Sekolah Asal (SMP/MTs)</td>
      <td width='10px'> : </td>
      <td> <?php echo ""; ?></td>
    </tr>
    <tr>
      <td>11.</td>
      <td width='190px'>Diterima di sekolah ini</td>
      <td width='10px'> : </td>
      <td> <?php echo ""; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>Di Kelas</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nama_kelas]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>Pada Tanggal</td>
      <td width='10px'> : </td>
      <td>
        <?php
        // echo tgl_raport(date('Y-m-d')); 

        // Ambil prefix kelas
        $prefix = strtoupper(substr(trim($s['nama_kelas']), 0, 3));
        if ($prefix == 'X') {
          echo tgl_raport('2025-07-22');
        } elseif ($prefix == 'XI') {
          echo tgl_raport('2024-07-22');
        } elseif ($prefix == 'XII') {
          echo tgl_raport('2023-07-22');
        } else {
          echo tgl_raport('2025-07-22');
        }

        ?>

      </td>
    </tr>
    <tr>
      <td>12.</td>
      <td width='190px'>Orang Tua</td>
      <td width='10px'> : </td>
      <td> <?php echo ""; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>a. Nama Ayah</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nama_ayah]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>b. Nama Ibu</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nama_ibu]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>c. Alamat</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[alamat]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>d. Nomor Telepon/HP</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[no_telpon_ayah]"; ?></td>
    </tr>
    <tr>
      <td>13.</td>
      <td width='190px'>Pekerjaan Orang Tua</td>
      <td width='10px'> : </td>
      <td> <?php echo ""; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>a. Ayah</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[pekerjaan_ayah]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>b. Ibu</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[pekerjaan_ibu]"; ?></td>
    </tr>
    <tr>
      <td>14.</td>
      <td width='190px'>Wali Peserta Didik</td>
      <td width='10px'> : </td>
      <td> <?php echo ""; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>a. Nama Wali</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[nama_wali]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>b. No Telepon/HP</td>
      <td width='10px'> : </td>
      <td> <?php echo "-"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>c. Alamat</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[alamat]"; ?></td>
    </tr>
    <tr>
      <td></td>
      <td width='190px'>d. Pekerjaan</td>
      <td width='10px'> : </td>
      <td> <?php echo "$s[pekerjaan_wali]"; ?></td>
    </tr>
  </table>
  <br><br><br>
  <table width='40%' style='float:right'>

    <?php
    $kepsek = mysql_fetch_array(mysql_query("SELECT * FROM rb_users where level!='superuser' AND jabatan='Kepala Sekolah' ORDER BY id_user DESC"));

    ?>
    <?php
    $sekolah = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah"));
    ?>
    <tr>
      <td>Brebes, <?php echo tgl_raport(date('Y-m-d', strtotime($sekolah['tanggal_cetak_identitas_raport']))); ?> <br>
        Kepala Sekolah,<br><br><br><br>


        <b><?php echo $kepsek['nama_lengkap'] ?><br>
          NIP : <?php echo $kepsek['username'] ?></b>
      </td>
    </tr>
  </table>
  <div class="page-break"></div>




  <!-- Halaman 2 -->
  <?php
  $t = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik where id_tahun_akademik='$_GET[tahun]'"));
  $s = mysql_fetch_array(mysql_query("SELECT a.*, b.*, c.nama_guru as walikelas, c.nip FROM rb_siswa a 
                                      JOIN rb_kelas b ON a.kode_kelas=b.kode_kelas 
                                        LEFT JOIN rb_guru c ON b.nip=c.nip where a.nisn='$_GET[id]'"));
  if (substr($_GET[tahun], 4, 5) == '1') {
    $semester = 'Ganjil';
  } else {
    $semester = 'Genap';
  }
  $iden = mysql_fetch_array(mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1"));
  echo "<table width=100%>
        <tr><td>Nama Peserta Didik</td>       <td> : <b>$s[nama]</b> </td>       <td width=140px>Kelas </td>   <td>: $s[nama_kelas]</td></tr>
        <tr><td>NIPD/NISN</td>                 <td> : $s[nipd]/$s[nisn]</td>        <td>Fase </td> <td>: $s[fase]</td></tr>
        <tr><td width=140px>Sekolah</td> <td> : $iden[nama_sekolah] </td>     <td>Semester </td> <td>: $semester</td></tr>
        <tr>   <td>Alamat</td>                <td> : $iden[alamat_sekolah] </td>         <td>Tahun Ajaran </td> <td>: $t[keterangan]</td></tr>
      </table><br>";

  echo "<table id='tablemodul1' width='100%' border='1'>
          <thead>
          <tr>
            <th width='40px' rowspan='2' style='text-align:center;'>No</th>
            <th colspan='2' rowspan='2' style='text-align:center;'>Mata Pelajaran</th>

            <th colspan='1' rowspan='2' style='text-align:center;'>Nilai Akhir</th>
            <th colspan='1' rowspan='2' style='text-align:center;'>Capaian Kompetensi</th>
          </tr>
          </thead>
          <tbody>";

  $kelompok = mysql_query("SELECT * FROM rb_kelompok_mata_pelajaran");



  while ($k = mysql_fetch_array($kelompok)) {
    if ($s[fase] == 'E' && strtolower($k['nama_kelompok_mata_pelajaran']) == 'mata pelajaran pilihan') {
      continue;
    }

    // if ($s[fase] == 'F' && strtolower($k['nama_kelompok_mata_pelajaran']) == 'muatan lokal') {

    //   continue;
    // }



    echo "<tr>
    
  <td colspan='6'><b>$k[nama_kelompok_mata_pelajaran]</b></td>
  </tr>";
    $mapel = mysql_query("SELECT * FROM rb_jadwal_pelajaran a 
                          JOIN rb_mata_pelajaran b ON a.kode_pelajaran=b.kode_pelajaran 
                          WHERE a.kode_kelas='$_GET[kelas]' 
                          AND a.id_tahun_akademik='$_GET[tahun]' 
                          AND b.id_kelompok_mata_pelajaran='$k[id_kelompok_mata_pelajaran]' ORDER BY b.urutan ASC");
    $no = 1;
    while ($m = mysql_fetch_array($mapel)) {
      $rapot = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='$m[kodejdwl]' AND nisn='$s[nisn]'"));
      $rapn = mysql_fetch_array(mysql_query("SELECT SUM((nilai1+nilai2+nilai3+nilai4+nilai5)/5)/COUNT(nisn) AS raport FROM rb_nilai_pengetahuan WHERE kodejdwl='$m[kodejdwl]' AND nisn='$s[nisn]'"));
      $rapnk = mysql_fetch_array(mysql_query("SELECT SUM(GREATEST(nilai1,nilai2,nilai3,nilai4,nilai5,nilai6))/COUNT(nisn) AS raport FROM rb_nilai_keterampilan WHERE kodejdwl='$m[kodejdwl]' AND nisn='$s[nisn]'"));

      echo "<tr>
              <td rowspan='2' align='center'>$no</td>
              <td colspan='2' rowspan='2'>$m[namamatapelajaran]</td>";

      // Periksa apakah nilai raport kurang dari KKTp
      // if ($rapot['nilai_akhir'] <= $m['kktp']) {
      //     echo "<script>
      //         alert('Nilai raport mapel $m[namamatapelajaran] kurang dari KKTp. Harap periksa kembali.');
      //         window.close();
      //     </script>";
      //     exit;
      // }

      // Jika nilai raport mencukupi, lanjutkan menampilkan data
      echo "<td rowspan='2' align='center'>
              " . number_format($rapot['nilai_akhir']) . "
            </td>
            <td align='center'>$rapot[deskripsi_tertinggi]</td>
          </tr>
          <tr>
            <td align='center'>$rapot[deskripsi_terendah]</td>
          </tr>";

      $no++;
    }
  }
  echo "</tbody></table><br/>";
  ?>

  <div class="page-break"></div>

  <!-- Halaman 4 -->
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
        <tr><td>NIPD/NISN</td>                 <td> : $s[nipd]/$s[nisn]</td>        <td>Fase </td> <td>: $s[fase]</td></tr>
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
  $no = 1;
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
        SUM(CASE WHEN kode_kehadiran = 'S' THEN 1 ELSE 0 END) AS sakit,
        SUM(CASE WHEN kode_kehadiran = 'I' THEN 1 ELSE 0 END) AS izin,
        SUM(CASE WHEN kode_kehadiran = 'A' THEN 1 ELSE 0 END) AS alpa
    FROM (
        SELECT DISTINCT tanggal, kode_kehadiran 
        FROM rb_absensi_siswa 
        WHERE id_tahun_akademik = '$_GET[tahun]' 
        AND nisn = '$_GET[id]'
    ) AS distinct_absen
  ")) or die(mysql_error());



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
    echo "<table border='0' width='100%'>";

    if (strpos($s['nama_kelas'], 'XII') !== false) {
      echo "<tr>
                <td>Berdasarkan hasil pencapaian kompetensi peserta didik dinyatakan: Lulus / Tidak Lulus</td>
            </tr>";
    } else {
      echo "<tr>
                <td>Berdasarkan hasil pencapaian kompetensi peserta didik dinyatakan: Naik / Tinggal di Kelas X / XI / XII</td>
            </tr>";
    }
    echo "<tr>
                <td>*) Coret yang tidak perlu.</td>
            </tr>
          </table><br/>";
  }
  ?>
  <div style="width:100%; display:flex; justify-content:space-between;">

    <!-- Orang Tua / Wali -->
    <div style="width:30%; text-align:left;">
      Orang Tua / Wali
      <br><br><br><br><br><br>
      ...................................
    </div>

    <!-- Wali Kelas -->
    <div style="width:30%; text-align:left;">
      Brebes, <?php echo tgl_raport(date('Y-m-d', strtotime($identitas['tanggal_cetak_identitas_raport']))); ?><br>
      Wali Kelas
      <br><br><br><br><br>
      <b><?php echo $s['walikelas']; ?></b><br>
      NIP : -
    </div>

  </div>

  <!-- Kepala Sekolah -->
  <div style="width:90%; text-align:center; margin-top:60px;">
    Mengetahui<br>
    Kepala <?php echo $identitas['nama_sekolah']; ?>
    <br><br><br><br><br>
    <div style="display:inline-block; text-align:left;">
      <b><?php echo $kepsek['nama_lengkap']; ?></b><br>
      NIP : -
    </div>
  </div>


  <!-- <div class="page-break"></div> -->

</body>

</html>