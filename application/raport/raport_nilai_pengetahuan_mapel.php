<?php
if (isset($_POST['simpan-pengetahuan'])) {
  // Koneksi database harus sudah dibuat sebelumnya

  $jumls = mysql_num_rows(mysql_query("SELECT * FROM rb_siswa where kode_kelas='" . mysql_real_escape_string($_GET['id']) . "'"));
  $kode_jdwl = mysql_real_escape_string($_GET['jdwl']);
  $user_akses = mysql_real_escape_string($_SESSION['id']);
  $waktu = date('Y-m-d H:i:s');

  for ($ia = 1; $ia <= $jumls; $ia++) {
    // Ambil semua data untuk siswa ke-$ia
    $id_pengetahuan = isset($_POST['id' . $ia]) ? mysql_real_escape_string($_POST['id' . $ia]) : '';
    $nisn = isset($_POST['nisn' . $ia]) ? mysql_real_escape_string($_POST['nisn' . $ia]) : '';
    $nilai_uh = isset($_POST['nilai_uh' . $ia]) ? mysql_real_escape_string($_POST['nilai_uh' . $ia]) : '';
    $sts = isset($_POST['sts' . $ia]) ? mysql_real_escape_string($_POST['sts' . $ia]) : '';
    $sas = isset($_POST['sas' . $ia]) ? mysql_real_escape_string($_POST['sas' . $ia]) : '';
    $nilai_akhir = isset($_POST['nilai_akhir' . $ia]) ? mysql_real_escape_string($_POST['nilai_akhir' . $ia]) : '';
    $nilai_tertinggi = isset($_POST['nilai_tertinggi' . $ia]) ? mysql_real_escape_string($_POST['nilai_tertinggi' . $ia]) : '';
    $nilai_terendah = isset($_POST['nilai_terendah' . $ia]) ? mysql_real_escape_string($_POST['nilai_terendah' . $ia]) : '';
    $deskripsi_tertinggi = isset($_POST['deskripsi_tertinggi' . $ia]) ? mysql_real_escape_string($_POST['deskripsi_tertinggi' . $ia]) : '';
    $deskripsi_terendah = isset($_POST['deskripsi_terendah' . $ia]) ? mysql_real_escape_string($_POST['deskripsi_terendah' . $ia]) : '';

    // Pastikan data tidak kosong sebelum diproses
    if (!empty($nisn)) {
      // Cek apakah data sudah ada
      $query = mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'");

      if (mysql_num_rows($query) > 0) {
        // Update data yang ada
        $update_query = "UPDATE rb_nilai_pengetahuan 
                             SET nilai_ulangan_harian='$nilai_uh', 
                                 nilai_sts='$sts', 
                                 nilai_sas='$sas', 
                                 nilai_akhir='$nilai_akhir', 
                                 nilai_tertinggi='$nilai_tertinggi', 
                                 nilai_terendah='$nilai_terendah', 
                                 deskripsi_tertinggi='$deskripsi_tertinggi', 
                                 deskripsi_terendah='$deskripsi_terendah', 
                                 user_akses='$user_akses', 
                                 waktu='$waktu' 
                             WHERE id_nilai_pengetahuan = '$id_pengetahuan' 
                             AND kodejdwl='$kode_jdwl' 
                             AND nisn='$nisn'";

        $result = mysql_query($update_query);
        if (!$result) {
          die('Query Error update: ' . mysql_error() . '<br>Query: ' . htmlspecialchars($update_query));
        }
      } else {
        // Insert data baru
        $insert_query = "INSERT INTO rb_nilai_pengetahuan 
                             (kodejdwl, nisn, nilai_ulangan_harian, nilai_sts, nilai_sas, nilai_akhir, 
                              nilai_tertinggi, nilai_terendah, deskripsi_tertinggi, deskripsi_terendah, 
                              user_akses, waktu) 
                             VALUES 
                             ('$kode_jdwl', 
                              '$nisn', 
                              '$nilai_uh', 
                              '$sts', 
                              '$sas', 
                              '$nilai_akhir', 
                              '$nilai_tertinggi', 
                              '$nilai_terendah', 
                              '$deskripsi_tertinggi', 
                              '$deskripsi_terendah', 
                              '$user_akses', 
                              '$waktu')";

        $result = mysql_query($insert_query);
        if (!$result) {
          die('Query Error insert: ' . mysql_error() . '<br>Query: ' . htmlspecialchars($insert_query));
        }
      }
    }
  }

  // Redirect setelah semua data diproses
  echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=$kode_jdwl&id=" . mysql_real_escape_string($_GET['id']) . "&tahun=" . mysql_real_escape_string($_GET['tahun']) . "';</script>";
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
                  <h3 class='box-title'>Data Nilai Raport Siswa Kelas $d[nama_kelas]</b></h3>
                  </div>
                  
                  <div class='panel-body' style='overflow-x: auto; display: block;'>
                  <button class='btn btn-success' onclick='exportTableToExcel()'>Export ke Excel</button>
              <table id='nilaiRaport' class='table table-bordered table-striped'>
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

  // Ambil bobot raport
$bobotHarian = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_bobot_raport WHERE id=1") 
  or die("Error bobotHarian: " . mysql_error())
);

$bobotSTS = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_bobot_raport WHERE id=2") 
  or die("Error bobotSTS: " . mysql_error())
);

$bobotSAS = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_bobot_raport WHERE id=3") 
  or die("Error bobotSAS: " . mysql_error())
);


// Ambil nilai siswa
$nilaiUH = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_nilai_srl 
               WHERE kodejdwl='{$_GET['jdwl']}' 
                 AND nisn='{$r['nisn']}'")
  or die("Error nilaiUH: " . mysql_error())
);

$nilaiSTS = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_nilai_uts 
               WHERE kodejdwl='{$_GET['jdwl']}' 
                 AND nisn='{$r['nisn']}'")
  or die("Error nilaiSTS: " . mysql_error())
);

$nilaiSAS = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_nilai_sas 
               WHERE kodejdwl='{$_GET['jdwl']}' 
                 AND nisn='{$r['nisn']}'")
  or die("Error nilaiSAS: " . mysql_error())
);


// Hitung nilai akhir
$nilaiAkhir = 
  bcdiv($bobotHarian['bobot'], 100, 2) * $nilaiUH['nilai'] +
  bcdiv($bobotSTS['bobot'], 100, 2) * $nilaiSTS['angka_pengetahuan'] +
  bcdiv($bobotSAS['bobot'], 100, 2) * $nilaiSAS['nilai'];


// Ambil nilai pengetahuan
$nilaiResult = mysql_fetch_array(
  mysql_query("SELECT * FROM rb_nilai_pengetahuan 
               WHERE kodejdwl='{$_GET['jdwl']}' 
                 AND nisn='{$r['nisn']}'")
  or die("Error nilaiResult: " . mysql_error())
);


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
  echo "<form action='index.php?view=raport&act=listsiswa&jdwl=$_GET[jdwl]&kd=$_GET[kd]&id=$_GET[id]&tahun=$_GET[tahun]' method='POST1'>
                                      <tr>
                                        <td>$no</td>
                                        <td style='font-size:12px' id='$r[nisn]'>$r[nama]</td>
                                        <input type='hidden' name='nisn" . $no . "' value='" . $r['nisn'] . "'>
                                        <input type='hidden' name='id" . $no . "' value='$nilaiResult[id_nilai_pengetahuan]'>
                                        <input type='hidden' name='status' value='$name'>

                                        <td align=center><input type='number' value='$nilaiUH[nilai]' style='width:35px; text-align:center; padding:0px' disabled>
                                        <input type='hidden' name='nilai_uh" . $no . "' value='$nilaiUH[nilai] ' style='width:35px; text-align:center; padding:0px' disabled></td>

                                        <td align=center><input type='number' value='$nilaiSTS[angka_pengetahuan]' style='width:35px; text-align:center; padding:0px' disabled>
                                        <input type='hidden' name='sts" . $no . "' value='$nilaiSTS[angka_pengetahuan]' style='width:35px; text-align:center; padding:0px' disabled></td>
                                        
                                        <td align=center><input type='number' value='$nilaiSAS[nilai]' style='width:35px; text-align:center; padding:0px' disabled>
                                        <input type='hidden' name='sas" . $no . "' value='$nilaiSAS[nilai]' style='width:35px; text-align:center; padding:0px' disabled></td>

                                        <td align=center><input type='number' value='$nilaiAkhir' style='width:35px; border:1px solid #e3e3e3; text-align:center;' disabled>
                                        <input type='hidden' name='nilai_akhir" . $no . "' value='$nilaiAkhir' style='width:35px; border:1px solid #e3e3e3;' disabled></td>

                                        <td align=center><input type='number' value='$nilaiUH[nilai_tertinggi]' style='width:35px; text-align:center; background:#e3e3e3; border:1px solid #e3e3e3;' disabled>
                                        <input type='hidden' name='nilai_tertinggi" . $no . "' value='$nilaiUH[nilai_tertinggi]' style='width:35px; background:#e3e3e3; border:1px solid #e3e3e3;' disabled></td>
                                        <td align=center><input type='text'   name='deskripsi_tertinggi" . $no . "' value='$nilaiSAS[deskripsi]' style='width:100%; padding:0px' disabled></td>

                                        <td align=center><input type='number' value='$nilaiUH[nilai_terendah]' style='width:35px; background:#e3e3e3; text-align:center; border:1px solid #e3e3e3;' disabled>
                                        <input type='hidden' name='nilai_terendah" . $no . "' value='$nilaiUH[nilai_terendah]' style='width:35px; background:#e3e3e3; border:1px solid #e3e3e3;' disabled></td>
                                        <td align=center><input type='text' name='deskripsi_terendah" . $no . "' value='$nilaiSAS[deskripsi_terendah]' style='width:100%; padding:0px' disabled></td>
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


<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
function exportTableToExcel(tableID = 'nilaiRaport', filename = 'nilai_rapor.xlsx') {
    const table = document.getElementById(tableID);
    const data = [];

    // Header 2 baris
    data.push([
        "No", "Nama Lengkap", "Penilaian", "", "", "Nilai Rapor", "Nilai Tertinggi", "Deskripsi", "Nilai Terendah", "Deskripsi Terendah"
    ]);
    data.push([
        "", "", "UH", "STS", "SAS", "", "", "", "", ""
    ]);

    // Ambil data dari tbody
    const rows = table.querySelectorAll('tbody tr');
    let nomor = 1;
    rows.forEach((row) => {
        const cells = row.querySelectorAll('td');
        if (cells.length === 0) return; // Skip baris kosong

        const rowData = [nomor++]; // No
        rowData.push(cells[1]?.innerText.trim()); // Nama Lengkap

        // Penilaian: UH, STS, SAS
        rowData.push(
            cells[2]?.querySelector('input')?.value || "",
            cells[3]?.querySelector('input')?.value || "",
            cells[4]?.querySelector('input')?.value || ""
        );

        // Nilai Rapor, Tertinggi, Deskripsi, Terendah, Deskripsi Terendah
        rowData.push(
            cells[5]?.querySelector('input')?.value || "",
            cells[6]?.querySelector('input')?.value || "",
            cells[7]?.querySelector('input')?.value || "",
            cells[8]?.querySelector('input')?.value || "",
            cells[9]?.querySelector('input')?.value || ""
        );

        data.push(rowData);
    });

    // Buat worksheet dan merge header
    const ws = XLSX.utils.aoa_to_sheet(data);
    ws['!merges'] = [
        { s: { r:0, c:2 }, e: { r:0, c:4 } }, // Merge "Penilaian"
        { s: { r:0, c:0 }, e: { r:1, c:0 } }, // Merge "No"
        { s: { r:0, c:1 }, e: { r:1, c:1 } }, // Merge "Nama Lengkap"
        { s: { r:0, c:5 }, e: { r:1, c:5 } }, // Merge "Nilai Rapor"
        { s: { r:0, c:6 }, e: { r:1, c:6 } }, // Merge "Nilai Tertinggi"
        { s: { r:0, c:7 }, e: { r:1, c:7 } }, // Merge "Deskripsi"
        { s: { r:0, c:8 }, e: { r:1, c:8 } }, // Merge "Nilai Terendah"
        { s: { r:0, c:9 }, e: { r:1, c:9 } }, // Merge "Deskripsi Terendah"
    ];

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Nilai Siswa");

    XLSX.writeFile(wb, filename);
}


</script>

