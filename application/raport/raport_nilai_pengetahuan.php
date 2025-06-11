<?php
if (isset($_POST['simpan-pengetahuan'])) {
  $jumls = mysql_num_rows(mysql_query("SELECT * FROM rb_siswa where kode_kelas='" . mysql_real_escape_string($_GET['id']) . "'"));
  $kode_jdwl = $_GET['jdwl']; // Pindahkan ini ke luar loop karena nilainya sama untuk semua siswa
  $user_akses = $_SESSION['id'];
  $waktu = date('Y-m-d H:i:s');

  for ($ia = 1; $ia <= $jumls; $ia++) {
    // Ambil semua data untuk siswa ke-$ia
    $nisn = isset($_POST['nisn' . $ia]) ? $_POST['nisn' . $ia] : '';
    $nilai_uh = isset($_POST['nilai_uh' . $ia]) ? $_POST['nilai_uh' . $ia] : '';
    $sts = isset($_POST['sts' . $ia]) ? $_POST['sts' . $ia] : '';
    $sas = isset($_POST['sas' . $ia]) ? $_POST['sas' . $ia] : '';
    $nilai_akhir = isset($_POST['nilai_akhir' . $ia]) ? $_POST['nilai_akhir' . $ia] : '';
    $nilai_tertinggi = isset($_POST['nilai_tertinggi' . $ia]) ? $_POST['nilai_tertinggi' . $ia] : '';
    $nilai_terendah = isset($_POST['nilai_terendah' . $ia]) ? $_POST['nilai_terendah' . $ia] : '';
    $deskripsi_tertinggi = isset($_POST['deskripsi_tertinggi' . $ia]) ? $_POST['deskripsi_tertinggi' . $ia] : '';
    $deskripsi_terendah = isset($_POST['deskripsi_terendah' . $ia]) ? $_POST['deskripsi_terendah' . $ia] : '';

    // Pastikan data tidak kosong sebelum diproses
    if (!empty($nisn)) {
      // Cek apakah data sudah ada
      $query = mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='" . mysql_real_escape_string($kode_jdwl) . "' AND nisn='" . mysql_real_escape_string($nisn) . "'");

      if (mysql_num_rows($query) > 0) {
        // Update data yang ada
        $sql = mysql_query("UPDATE rb_nilai_pengetahuan 
                         SET nilai_ulangan_harian='" . mysql_real_escape_string($nilai_uh) . "', 
                             nilai_sts='" . mysql_real_escape_string($sts) . "', 
                             nilai_sas='" . mysql_real_escape_string($sas) . "', 
                             nilai_akhir='" . mysql_real_escape_string($nilai_akhir) . "', 
                             nilai_tertinggi='" . mysql_real_escape_string($nilai_tertinggi) . "', 
                             nilai_terendah='" . mysql_real_escape_string($nilai_terendah) . "', 
                             deskripsi_tertinggi='" . mysql_real_escape_string($deskripsi_tertinggi) . "', 
                             deskripsi_terendah='" . mysql_real_escape_string($deskripsi_terendah) . "', 
                             user_akses='" . mysql_real_escape_string($user_akses) . "', 
                             waktu='" . mysql_real_escape_string($waktu) . "' 
                         WHERE kodejdwl='" . mysql_real_escape_string($kode_jdwl) . "' 
                         AND nisn='" . mysql_real_escape_string($nisn) . "'");

        if (!mysql_query($sql)) {
          echo "UPDATE rb_nilai_pengetahuan 
                         SET nilai_ulangan_harian='" . mysql_real_escape_string($nilai_uh) . "', 
                             nilai_sts='" . mysql_real_escape_string($sts) . "', 
                             nilai_sas='" . mysql_real_escape_string($sas) . "', 
                             nilai_akhir='" . mysql_real_escape_string($nilai_akhir) . "', 
                             nilai_tertinggi='" . mysql_real_escape_string($nilai_tertinggi) . "', 
                             nilai_terendah='" . mysql_real_escape_string($nilai_terendah) . "', 
                             deskripsi_tertinggi='" . mysql_real_escape_string($deskripsi_tertinggi) . "', 
                             deskripsi_terendah='" . mysql_real_escape_string($deskripsi_terendah) . "', 
                             user_akses='" . mysql_real_escape_string($user_akses) . "', 
                             waktu='" . mysql_real_escape_string($waktu) . "' 
                         WHERE kodejdwl='" . mysql_real_escape_string($kode_jdwl) . "' 
                         AND nisn='" . mysql_real_escape_string($nisn) . "'";
          die('Query Error update: ' . mysql_error());
        }
      } else {
        // Insert data baru
        $sql = mysql_query("INSERT INTO rb_nilai_pengetahuan 
                         (kodejdwl, nisn, nilai_ulangan_harian, nilai_sts, nilai_sas, nilai_akhir, 
                          nilai_tertinggi, nilai_terendah, deskripsi_tertinggi, deskripsi_terendah, 
                          user_akses, waktu) 
                         VALUES 
                         ('" . mysql_real_escape_string($kode_jdwl) . "', 
                          '" . mysql_real_escape_string($nisn) . "', 
                          '" . mysql_real_escape_string($nilai_uh) . "', 
                          '" . mysql_real_escape_string($sts) . "', 
                          '" . mysql_real_escape_string($sas) . "', 
                          '" . mysql_real_escape_string($nilai_akhir) . "', 
                          '" . mysql_real_escape_string($nilai_tertinggi) . "', 
                          '" . mysql_real_escape_string($nilai_terendah) . "', 
                          '" . mysql_real_escape_string($deskripsi_tertinggi) . "', 
                          '" . mysql_real_escape_string($deskripsi_terendah) . "', 
                          '" . mysql_real_escape_string($user_akses) . "', 
                          '" . mysql_real_escape_string($waktu) . "')");
        if (!mysql_query($sql)) {
          die('Query Error: ' . mysql_error());
        }
      }
    }
  }

  // Redirect setelah semua data diproses
  echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=$kode_jdwl&id=$_GET[id]&tahun=$_GET[tahun]';</script>";
  exit;
}

// if ($_POST['status'] == 'Update') {
//     // Update data jika status adalah 'Update'
//     mysql_query("UPDATE rb_nilai_pengetahuan 
//                  SET nilai_uh='$_POST[nilai_uh]', sts='$_POST[sts]', sas='$_POST[sas]', 
//                      nilai_akhir='$_POST[nilai_akhir]', nilai_tertinggi='$_POST[nilai_tertinggi]', 
//                      nilai_terendah='$_POST[nilai_terendah]', deskripsi_tertinggi='$_POST[deskripsi_tertinggi]', 
//                      deskripsi_terendah='$_POST[deskripsi_terendah]', id_user='$_SESSION[id]', 
//                      waktu='" . date('Y-m-d H:i:s') . "' 
//                  WHERE id_nilai_pengetahuan='$_POST[id]'");
// } 

if (isset($_GET['delete_pengetahuan'])) {
  // Debugging: Cek ID yang akan dihapus


  mysql_query("DELETE FROM rb_nilai_pengetahuan where id_nilai_pengetahuan='$_GET[delete_pengetahuan]'");
  echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=$_GET[jdwl]&kd=$_GET[kd]&id=$_GET[id]&tahun=$_GET[tahun]#$_GET[nisn]';</script>";
}

$d = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas where kode_kelas='$_GET[id]'"));
$m = mysql_fetch_array(mysql_query("SELECT * FROM rb_mata_pelajaran where kode_pelajaran='$_GET[kd]'"));
echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Input Nilai Raport Siswa</b></h3>
                </div>
            
        <div class='panel-body' style='overflow-x: auto; display: block;'>
              <table class='table table-bordered table-striped'>
                                <tr>
                                  <th style='border:1px solid #e3e3e3' width='30px' rowspan='2'>No</th>
                                  <th style='border:1px solid #e3e3e3' width='170px' rowspan='2'>Nama Lengkap</th>
                                  <th style='border:1px solid #e3e3e3' colspan='3'><center>Penilaian</center></th>
                                  <th style='border:1px solid #e3e3e3; width:55px' rowspan='2'><center>Nilai Rapor</center></th>
                                  <th style='border:1px solid #e3e3e3; width:55px' rowspan='2'><center>Nilai Tertinggi</center></th>
                                  <th style='border:1px solid #e3e3e3' rowspan='2'><center>Deskripsi</center></th>
                                  <th style='border:1px solid #e3e3e3; width:55px' rowspan='2'><center>Nilai Terendah</center></th>
                                  <th style='border:1px solid #e3e3e3' rowspan='2'><center>Deskripsi</center></th>
                                </tr>
                                <tr>
                                  <th style='border:1px solid #e3e3e3; width:55px'><center>UH</center></th>
                                  <th style='border:1px solid #e3e3e3; width:55px'><center>STS</center></th>
                                  <th style='border:1px solid #e3e3e3; width:55px'><center>SAS</center></th>
                                </tr>
                              <tbody>";
$no = 1;
$tampil = mysql_query("SELECT * FROM rb_siswa where kode_kelas='$_GET[id]' ORDER BY id_siswa");
while ($r = mysql_fetch_array($tampil)) {

  $bobotHarian = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=1"));
  $bobotSTS = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=2"));
  $bobotSAS = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=3"));



  // $bobotRaport = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport"));

  $nilaiUH = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_srl WHERE kodejdwl='$_GET[jdwl]' AND nisn='$r[nisn]'"));
  $nilaiSTS = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_uts WHERE kodejdwl='$_GET[jdwl]' AND nisn='$r[nisn]'"));
  $nilaiSAS = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_sas WHERE kodejdwl='$_GET[jdwl]' AND nisn='$r[nisn]'"));

  // $hasilNilaiUH = round(($bobotHarian / 100) *  $nilaiUH);


  $nilaiAkhir = bcdiv($bobotHarian['bobot'], 100, 2) * $nilaiUH['nilai'] + bcdiv($bobotSTS['bobot'], 100, 2) * $nilaiSTS['angka_pengetahuan'] + bcdiv($bobotSAS['bobot'], 100, 2) * $nilaiSAS['nilai'];
  $nilaiResult = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan where kodejdwl='$_GET[jdwl]' and nisn='$r[nisn]'"));


  // $coba = bcdiv($bobotHarian['bobot'], 100,2);
  // // echo "bcdiv($bobotHarian, 100,2)";
  // // echo "bcdiv($bobotHarian[bobot], 100,2)";
  // var_dump($nilaiAkhir);
  // var_dump($coba);
  // var_dump($nilaiUH['nilai']);
  // var_dump($hasilNilaiUH);
  if (isset($_GET['edit_pengetahuan'])) {
    $e = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan where id_nilai_pengetahuan='$_GET[edit_pengetahuan]'"));
    $name = 'Update';
  } else {
    $name = 'Simpan';
  }
  // if ($_GET[nisn] == $r[nisn]) {
  //   echo "<form action='index.php?view=raport&act=listsiswa&jdwl=$_GET[jdwl]&kd=$_GET[kd]&id=$_GET[id]&tahun=$_GET[tahun]' method='POST'>
  //                                     <tr>
  //                                       <td>$no</td>
  //                                       <td style='font-size:12px' id='$r[nisn]'>$r[nama]</td>
  //                                       <input type='hidden' name='nisn' value='$r[nisn]'>
  //                                       <input type='hidden' name='id' value='$e[id_nilai_pengetahuan]'>
  //                                       <input type='hidden' name='status' value='$name'>
  //                                       <td align=center><input type='number' name='nilai_uh' value='$nilaiUH[nilai]' style='width:35px; text-align:center; padding:0px'></td>
  //                                       <td align=center><input type='number' name='sts' value='$nilaiSTS[angka_pengetahuan]' style='width:35px; text-align:center; padding:0px'></td>
  //                                       <td align=center><input type='number' name='sas' value='$nilaiSAS[nilai]' style='width:35px; text-align:center; padding:0px'></td>
  //                                       <td align=center><input type='number' name='nilai_akhir' value=$nilaiAkhir style='width:35px; border:1px solid #e3e3e3;'></td>
  //                                       <td align=center><input type='number' name='nilai_tertinggi' value='$nilaiUH[nilai_tertinggi]' style='width:35px; background:#e3e3e3; border:1px solid #e3e3e3;'></td>
  //                                       <td align=center><input type='text' name='deskripsi_tertinggi' value='$nilaiResult[deskripsi_tertinggi]' style='width:100%; padding:0px'></td>
  //                                       <td align=center><input type='number' name='nilai_terendah' value='$nilaiUH[nilai_terendah]' style='width:35px; background:#e3e3e3; border:1px solid #e3e3e3;'></td>
  //                                       <td align=center><input type='text' name='deskripsi_terendah' value='$nilaiResult[deskripsi_terendah]' style='width:100%; padding:0px'></td>
  //                                     </tr>
  //                                       <td align=center><input type='submit' name='simpan-pengetahuan' class='btn btn-xs btn-primary' style='width:65px' value='$name'></td>

  //                                     </form>";
  // } else {
  echo "<form action='index.php?view=raport&act=listsiswa&jdwl=$_GET[jdwl]&kd=$_GET[kd]&id=$_GET[id]&tahun=$_GET[tahun]' method='POST'>
                                      <tr>
                                        <td>$no</td>
                                        <td style='font-size:12px' id='$r[nisn]'>$r[nama]</td>
                                        <input type='hidden' name='nisn" . $no . "' value='" . $r['nisn'] . "'>
                                        <input type='hidden' name='id" . $no . "' value='$nilaiResult[id_nilai_pengetahuan]'>
                                        <input type='hidden' name='status' value='$name'>

                                        <td align=center><input type='number' value='$nilaiUH[nilai]' style='width:35px; text-align:center; padding:0px' disabled>
                                        <input type='hidden' name='nilai_uh" . $no . "' value='$nilaiUH[nilai] ' style='width:35px; text-align:center; padding:0px'></td>

                                        <td align=center><input type='number' value='$nilaiSTS[angka_pengetahuan]' style='width:35px; text-align:center; padding:0px' disabled>
                                        <input type='hidden' name='sts" . $no . "' value='$nilaiSTS[angka_pengetahuan]' style='width:35px; text-align:center; padding:0px'></td>
                                        
                                        <td align=center><input type='number' value='$nilaiSAS[nilai]' style='width:35px; text-align:center; padding:0px' disabled>
                                        <input type='hidden' name='sas" . $no . "' value='$nilaiSAS[nilai]' style='width:35px; text-align:center; padding:0px'></td>

                                        <td align=center><input type='number' value='$nilaiAkhir' style='width:35px; border:1px solid #e3e3e3; text-align:center;' disabled>
                                        <input type='hidden' name='nilai_akhir" . $no . "' value='$nilaiAkhir' style='width:35px; border:1px solid #e3e3e3;'></td>

                                        <td align=center><input type='number' value='$nilaiUH[nilai_tertinggi]' style='width:35px; text-align:center; background:#e3e3e3; border:1px solid #e3e3e3;' disabled>
                                        <input type='hidden' name='nilai_tertinggi" . $no . "' value='$nilaiUH[nilai_tertinggi]' style='width:35px; background:#e3e3e3; border:1px solid #e3e3e3;'></td>
                                        <td align=center><input type='text'   name='deskripsi_tertinggi" . $no . "' value='$nilaiSAS[deskripsi]' style='width:100%; padding:0px'></td>

                                        <td align=center><input type='number' value='$nilaiUH[nilai_terendah]' style='width:35px; background:#e3e3e3; text-align:center; border:1px solid #e3e3e3;' disabled>
                                        <input type='hidden' name='nilai_terendah" . $no . "' value='$nilaiUH[nilai_terendah]' style='width:35px; background:#e3e3e3; border:1px solid #e3e3e3;'></td>
                                        <td align=center><input type='text' name='deskripsi_terendah" . $no . "' value='$nilaiSAS[deskripsi_terendah]' style='width:100%; padding:0px'></td>
                                      </tr>

                                      ";
  // }

  // $pe = mysql_query("SELECT * FROM rb_nilai_pengetahuan where kodejdwl='$_GET[jdwl]' AND nisn='$r[nisn]'");
  // while ($n = mysql_fetch_array($pe)) {
  //   $ratarata = average(array($n[nilai1], $n[nilai2], $n[nilai3], $n[nilai4], $n[nilai5]));
  //   // $cekpredikat = mysql_num_rows(mysql_query("SELECT * FROM rb_predikat where kode_kelas='$_GET[id]'"));
  //   // if ($cekpredikat >= 1){
  //   //   $grade1 = mysql_fetch_array(mysql_query("SELECT * FROM `rb_predikat` where (".number_format($ratarata)." >=nilai_a) AND (".number_format($ratarata)." <= nilai_b) AND kode_kelas='$_GET[id]'"));
  //   // }else{
  //   //   $grade1 = mysql_fetch_array(mysql_query("SELECT * FROM `rb_predikat` where (".number_format($ratarata)." >=nilai_a) AND (".number_format($ratarata)." <= nilai_b) AND kode_kelas='0'"));
  //   // }

  //   echo "<tr>
  //                                             <td></td>
  //                                             <td></td>
  //                                             <td align=center>$n[nilai_ulangan_harian]</td>
  //                                             <td align=center>$n[nilai_sts]</td>
  //                                             <td align=center>$n[nilai_sas]</td>
  //                                             <td align=center>$n[nilai_akhir]</td>
  //                                             <td align=center>$n[nilai_tertinggi]</td>
  //                                             <td align=center>$n[deskripsi_tertinggi]</td>
  //                                             <td align=center>$n[nilai_terendah]</td>
  //                                             <td align=center>$n[deskripsi_terendah]</td>
  //                                             <td align=center>
  //                                                             <a href='index.php?view=raport&act=listsiswa&jdwl=" . $_GET[jdwl] . "&id=" . $_GET[id] . "&tahun=" . $_GET[tahun] . "&delete_pengetahuan=" . $n[id_nilai_pengetahuan] . "&nisn=" . $r[nisn] . "' class='btn btn-xs btn-danger' onclick=\"return confirm('Apa anda yakin untuk hapus Data ini?')\"><span class='glyphicon glyphicon-remove'></span></a></td>
  //                                           </tr>";
  //   // <a href='index.php?view=raport&act=listsiswa&jdwl=".$_GET[jdwl]."&id=".$_GET[id]."&tahun=".$_GET[tahun]."&edit_pengetahuan=".$n[id_nilai_pengetahuan]."&nisn=".$r[nisn]."#$r[nisn]' class='btn btn-xs btn-success'><span class='glyphicon glyphicon-edit'></span></a>
  // }
  // $maxn = mysql_fetch_array(mysql_query("SELECT ((nilai1+nilai2+nilai3+nilai4+nilai5)/5) as rata_rata, deskripsi FROM rb_nilai_pengetahuan where kodejdwl='$_GET[jdwl]' AND nisn='$r[nisn]' ORDER BY rata_rata DESC LIMIT 1"));
  // $cekpredikat1 = mysql_num_rows(mysql_query("SELECT * FROM rb_predikat where kode_kelas='$_GET[id]'"));
  // // if ($cekpredikat1 >= 1){
  // //   $grade2 = mysql_fetch_array(mysql_query("SELECT * FROM `rb_predikat` where (".number_format($maxn[rata_rata])." >=nilai_a) AND (".number_format($maxn[rata_rata])." <= nilai_b) AND kode_kelas='$_GET[id]'"));
  // // }else{
  // //   $grade2 = mysql_fetch_array(mysql_query("SELECT * FROM `rb_predikat` where (".number_format($maxn[rata_rata])." >=nilai_a) AND (".number_format($maxn[rata_rata])." <= nilai_b) AND kode_kelas='0'"));
  // // }

  // $rapn = mysql_fetch_array(mysql_query("SELECT sum((nilai1+nilai2+nilai3+nilai4+nilai5)/5)/count(nisn) as raport FROM rb_nilai_pengetahuan where kodejdwl='$_GET[jdwl]' AND nisn='$r[nisn]'"));
  // $cekpredikat2 = mysql_num_rows(mysql_query("SELECT * FROM rb_predikat where kode_kelas='$_GET[id]'"));
  // // if ($cekpredikat2 >= 1){
  // //   $grade3 = mysql_fetch_array(mysql_query("SELECT * FROM `rb_predikat` where (".number_format($rapn[raport])." >=nilai_a) AND (".number_format($rapn[raport])." <= nilai_b) AND kode_kelas='$_GET[id]'"));
  // // }else{
  // //   $grade3 = mysql_fetch_array(mysql_query("SELECT * FROM `rb_predikat` where (".number_format($rapn[raport])." >=nilai_a) AND (".number_format($rapn[raport])." <= nilai_b) AND kode_kelas='0'"));
  // // }


  $no++;
}

echo "</tbody>
                            </table>
                                        <td align=center><input type='submit' name='simpan-pengetahuan' class='btn btn-xs btn-primary' style='width:65px'></td>

                            </form>
                       
                        </div>
        </div>
      </div>";
?>

<!-- echo "<tr>
                                              <td></td><td></td>
                                              <td align=center colspan='6'>Nilai Max/Min</td>
                                              <td align=center>".number_format($maxn[rata_rata])."</td>
                                            </tr>
                                            <tr>
                                              <td></td><td></td>
                                              <td align=center colspan='6'>Raport</td>
                                              <td align=center>".number_format($rapn[raport])."</td>
                                            </tr>"; -->