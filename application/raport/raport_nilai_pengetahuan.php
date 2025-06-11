<?php
// if (isset($_POST['simpan-pengetahuan'])){

//     $nisn = $_POST['nisn'];
//     $kode_jdwl = $_GET['jdwl'];
//     $nilai_uh = $_POST['nilai_uh'];
//     $sts = $_POST['sts'];
//     $sas = $_POST['sas'];
//     $nilai_akhir = $_POST['nilai_akhir'];
//     $nilai_tertinggi = $_POST['nilai_tertinggi'];
//     $nilai_terendah = $_POST['nilai_terendah'];
//     $deskripsi_tertinggi = $_POST['deskripsi_tertinggi'];
//     $deskripsi_terendah = $_POST['deskripsi_terendah'];
//     $user_akses = $_SESSION['id'];
//     $waktu = date('Y-m-d H:i:s');

//     // Cek apakah data sudah ada berdasarkan kode_jdwl dan nisn
//     $query = mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'");

//     if (mysql_num_rows($query) > 0) {
//         // Jika data sudah ada, lakukan update
//         mysql_query("UPDATE rb_nilai_pengetahuan 
//                      SET nilai_ulangan_harian='$nilai_uh', nilai_sts='$sts', nilai_sas='$sas', 
//                          nilai_akhir='$nilai_akhir', nilai_tertinggi='$nilai_tertinggi', 
//                          nilai_terendah='$nilai_terendah', deskripsi_tertinggi='$deskripsi_tertinggi', 
//                          deskripsi_terendah='$deskripsi_terendah', user_akses='$user_akses', 
//                          waktu='$waktu' 
//                      WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'");
//     } else {
//         // Jika data belum ada, lakukan insert
//         mysql_query("INSERT INTO rb_nilai_pengetahuan 
//                      (kodejdwl, nisn, nilai_ulangan_harian, nilai_sts, nilai_sas, nilai_akhir, nilai_tertinggi, 
//                       nilai_terendah, deskripsi_tertinggi, deskripsi_terendah, user_akses, waktu) 
//                      VALUES 
//                      ('$kode_jdwl', '$nisn', '$nilai_uh', '$sts', '$sas', '$nilai_akhir', '$nilai_tertinggi', 
//                       '$nilai_terendah', '$deskripsi_tertinggi', '$deskripsi_terendah', '$user_akses', '$waktu')");
//     }

//     // Redirect setelah proses selesai
//     // echo "<script>alert('Data berhasil disimpan!');</script>";
//     echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=$kode_jdwl&id=$_GET[id]&tahun=$_GET[tahun]';</script>";

// }

//     // if ($_POST['status'] == 'Update') {
//     //     // Update data jika status adalah 'Update'
//     //     mysql_query("UPDATE rb_nilai_pengetahuan 
//     //                  SET nilai_uh='$_POST[nilai_uh]', sts='$_POST[sts]', sas='$_POST[sas]', 
//     //                      nilai_akhir='$_POST[nilai_akhir]', nilai_tertinggi='$_POST[nilai_tertinggi]', 
//     //                      nilai_terendah='$_POST[nilai_terendah]', deskripsi_tertinggi='$_POST[deskripsi_tertinggi]', 
//     //                      deskripsi_terendah='$_POST[deskripsi_terendah]', id_user='$_SESSION[id]', 
//     //                      waktu='" . date('Y-m-d H:i:s') . "' 
//     //                  WHERE id_nilai_pengetahuan='$_POST[id]'");
//     // } 


if (isset($_POST['simpan-pengetahuan'])) {
  $nisn = $_POST['nisn'];
  $kode_jdwl = $_GET['jdwl'];
  $nilai_uh = $_POST['nilai_uh'];
  $sts = $_POST['sts'];
  $sas = $_POST['sas'];
  $nilai_akhir = $_POST['nilai_akhir'];
  $nilai_tertinggi = $_POST['nilai_tertinggi'];
  $nilai_terendah = $_POST['nilai_terendah'];
  $deskripsi_tertinggi = $_POST['deskripsi_tertinggi'];
  $deskripsi_terendah = $_POST['deskripsi_terendah'];
  $user_akses = $_SESSION['id'];
  $waktu = date('Y-m-d H:i:s');

  // Check if data exists using MySQL
  $cek = mysql_query("SELECT 1 FROM rb_nilai_pengetahuan WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'");

  if (mysql_num_rows($cek) > 0) {
    // Update existing record
    $query = "UPDATE rb_nilai_pengetahuan SET 
              nilai_ulangan_harian = '$nilai_uh',
              nilai_sts = '$sts',
              nilai_sas = '$sas',
              nilai_akhir = '$nilai_akhir',
              nilai_tertinggi = '$nilai_tertinggi',
              nilai_terendah = '$nilai_terendah',
              deskripsi_tertinggi = '$deskripsi_tertinggi',
              deskripsi_terendah = '$deskripsi_terendah',
              user_akses = '$user_akses',
              waktu = '$waktu'
              WHERE kodejdwl = '$kode_jdwl' AND nisn = '$nisn'";
  } else {
    // Insert new record
    $query = "INSERT INTO rb_nilai_pengetahuan (
              kodejdwl, nisn, nilai_ulangan_harian, nilai_sts, nilai_sas, nilai_akhir,
              nilai_tertinggi, nilai_terendah, deskripsi_tertinggi, deskripsi_terendah, 
              user_akses, waktu
          ) VALUES (
              '$kode_jdwl', '$nisn', '$nilai_uh', '$sts', '$sas', '$nilai_akhir',
              '$nilai_tertinggi', '$nilai_terendah', '$deskripsi_tertinggi', '$deskripsi_terendah',
              '$user_akses', '$waktu'
          )";
  }

  // Execute the query
  $result = mysql_query($query);

  if ($result) {
    // Redirect on success
    $redirect_url = "index.php?view=raport&act=listsiswa&jdwl=$kode_jdwl&id=$_GET[id]&tahun=$_GET[tahun]";
    echo "<script>document.location='$redirect_url';</script>";
  } else {
    // Handle error
    echo "<script>alert('Gagal menyimpan data: " . mysql_error() . "');</script>";
  }
}

// if (isset($_GET['delete_pengetahuan'])) {
//   // Debugging: Cek ID yang akan dihapus


//   mysql_query("DELETE FROM rb_nilai_pengetahuan where id_nilai_pengetahuan='$_GET[delete_pengetahuan]'");
//   echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=$_GET[jdwl]&kd=$_GET[kd]&id=$_GET[id]&tahun=$_GET[tahun]#$_GET[nisn]';</script>";
// }

if (isset($_GET['delete_pengetahuan'])) {
  $id_to_delete = intval($_GET['delete_pengetahuan']);
  $redirect_url = "index.php?view=raport&act=listsiswa&jdwl=" . $_GET['jdwl'] . "&kd=" . $_GET['kd'] . "&id=" . $_GET['id'] . "&tahun=" . $_GET['tahun'] . "#" . $_GET['nisn'];

  $delete_query = mysql_query("DELETE FROM rb_nilai_pengetahuan WHERE id_nilai_pengetahuan='" . mysql_real_escape_string($id_to_delete) . "'");

  if ($delete_query) {
    echo "<script>document.location='" . $redirect_url . "';</script>";
  } else {
    echo "<script>alert('Gagal menghapus data: " . mysql_error() . "'); document.location='" . $redirect_url . "';</script>";
  }
  exit();
}

// FETCH DATA - Tetap menggunakan mysql_*
$d = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas WHERE kode_kelas='" . mysql_real_escape_string($_GET['id']) . "'"));
$m = mysql_fetch_array(mysql_query("SELECT * FROM rb_mata_pelajaran WHERE kode_pelajaran='" . mysql_real_escape_string($_GET['kd']) . "'"));

// DISPLAY FORM
echo '<div class="col-md-12">
      <div class="box box-info">
        <div class="box-header with-border">
          <h3 class="box-title">Input Nilai Raport Siswa</b></h3>
        </div>
        <div class="panel-body" style="overflow-x: auto; display: block;">
          <table class="table table-bordered table-striped">
            <tr>
              <th style="border:1px solid #e3e3e3" width="30px" rowspan="2">No</th>
              <th style="border:1px solid #e3e3e3" width="170px" rowspan="2">Nama Lengkap</th>
              <th style="border:1px solid #e3e3e3" colspan="3"><center>Penilaian</center></th>
              <th style="border:1px solid #e3e3e3; width:55px" rowspan="2"><center>Nilai Rapor</center></th>
              <th style="border:1px solid #e3e3e3; width:55px" rowspan="2"><center>Nilai Tertinggi</center></th>
              <th style="border:1px solid #e3e3e3" rowspan="2"><center>Deskripsi</center></th>
              <th style="border:1px solid #e3e3e3; width:55px" rowspan="2"><center>Nilai Terendah</center></th>
              <th style="border:1px solid #e3e3e3" rowspan="2"><center>Deskripsi</center></th>
              <th style="border:1px solid #e3e3e3; width:65px" rowspan="2"><center>Action</center></th>
            </tr>
            <tr>
              <th style="border:1px solid #e3e3e3; width:55px"><center>UH</center></th>
              <th style="border:1px solid #e3e3e3; width:55px"><center>STS</center></th>
              <th style="border:1px solid #e3e3e3; width:55px"><center>SAS</center></th>
            </tr>
            <tbody>';

$no = 1;
$tampil = mysql_query("SELECT * FROM rb_siswa WHERE kode_kelas='" . mysql_real_escape_string($_GET['id']) . "' ORDER BY id_siswa");
while ($r = mysql_fetch_array($tampil)) {
  // GET WEIGHT VALUES
  $bobotHarian = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=1"));
  $bobotSTS = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=2"));
  $bobotSAS = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=3"));

  // GET STUDENT SCORES
  $nilaiUH = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_srl WHERE kodejdwl='" . mysql_real_escape_string($_GET['jdwl']) . "' AND nisn='" . mysql_real_escape_string($r['nisn']) . "'"));
  $nilaiSTS = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_uts WHERE kodejdwl='" . mysql_real_escape_string($_GET['jdwl']) . "' AND nisn='" . mysql_real_escape_string($r['nisn']) . "'"));
  $nilaiSAS = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_sas WHERE kodejdwl='" . mysql_real_escape_string($_GET['jdwl']) . "' AND nisn='" . mysql_real_escape_string($r['nisn']) . "'"));

  // CALCULATE FINAL SCORE
  $nilaiAkhir = bcdiv($bobotHarian['bobot'], 100, 2) * $nilaiUH['nilai'] +
    bcdiv($bobotSTS['bobot'], 100, 2) * $nilaiSTS['angka_pengetahuan'] +
    bcdiv($bobotSAS['bobot'], 100, 2) * $nilaiSAS['nilai'];

  $nilaiResult = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='" . mysql_real_escape_string($_GET['jdwl']) . "' AND nisn='" . mysql_real_escape_string($r['nisn']) . "'"));

  // DETERMINE EDIT MODE
  $is_edit_mode = isset($_GET['edit_pengetahuan']) && isset($_GET['nisn']) && $_GET['nisn'] == $r['nisn'];
  $button_text = $is_edit_mode ? 'Update' : 'Simpan';

  // START FORM
  echo '<form action="index.php?view=raport&act=listsiswa&jdwl=' . $_GET['jdwl'] . '&kd=' . $_GET['kd'] . '&id=' . $_GET['id'] . '&tahun=' . $_GET['tahun'] . '" method="POST">
          <tr>
            <td>' . $no . '</td>
            <td style="font-size:12px" id="' . $r['nisn'] . '">' . $r['nama'] . '</td>
            <input type="hidden" name="nisn" value="' . $r['nisn'] . '">';

  if ($is_edit_mode && isset($_GET['edit_pengetahuan'])) {
    $e = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE id_nilai_pengetahuan='" . mysql_real_escape_string($_GET['edit_pengetahuan']) . "'"));
    echo '<input type="hidden" name="id" value="' . $e['id_nilai_pengetahuan'] . '">';
  }

  // SCORE INPUT FIELDS
  $fields = array(
    'nilai_uh' => isset($nilaiUH['nilai']) ? $nilaiUH['nilai'] : 0,
    'sts' => isset($nilaiSTS['angka_pengetahuan']) ? $nilaiSTS['angka_pengetahuan'] : 0,
    'sas' => isset($nilaiSAS['nilai']) ? $nilaiSAS['nilai'] : 0
  );

  foreach ($fields as $field => $value) {
    $disabled = (!isset($_GET['nisn']) || $_GET['nisn'] != $r['nisn']) ? 'disabled' : '';
    echo '<td align="center">
                <input type="number" name="' . $field . '" value="' . $value . '" style="width:35px; text-align:center; padding:0px" ' . $disabled . '>';

    if ($disabled) {
      echo '<input type="hidden" name="' . $field . '" value="' . $value . '">';
    }

    echo '</td>';
  }

  // FINAL SCORE
  $disabled_final = (!isset($_GET['nisn']) || $_GET['nisn'] != $r['nisn']) ? 'disabled' : '';
  echo '<td align="center">
            <input type="number" name="nilai_akhir" value="' . number_format($nilaiAkhir, 2) . '" style="width:35px; border:1px solid #e3e3e3;" ' . $disabled_final . '>';

  if ($disabled_final) {
    echo '<input type="hidden" name="nilai_akhir" value="' . number_format($nilaiAkhir, 2) . '">';
  }

  echo '</td>';

  // HIGHEST/LOWEST SCORES AND DESCRIPTIONS
  $score_fields = array(
    'nilai_tertinggi' => isset($nilaiUH['nilai_tertinggi']) ? $nilaiUH['nilai_tertinggi'] : 0,
    'deskripsi_tertinggi' => isset($nilaiResult['deskripsi_tertinggi']) ? $nilaiResult['deskripsi_tertinggi'] : '',
    'nilai_terendah' => isset($nilaiUH['nilai_terendah']) ? $nilaiUH['nilai_terendah'] : 0,
    'deskripsi_terendah' => isset($nilaiResult['deskripsi_terendah']) ? $nilaiResult['deskripsi_terendah'] : ''
  );

  foreach ($score_fields as $field => $value) {
    $is_number = strpos($field, 'nilai') !== false;
    $input_type = $is_number ? 'number' : 'text';
    $style = $is_number ? 'width:35px; background:#e3e3e3; border:1px solid #e3e3e3;' : 'width:100%; padding:0px';
    $readonly = $is_number ? 'readonly' : '';

    echo '<td align="center">
                <input type="' . $input_type . '" name="' . $field . '" value="' . $value . '" style="' . $style . '" ' . $readonly . '>
              </td>';
  }

  // SUBMIT BUTTON
  echo '<td align="center">
            <input type="submit" name="simpan-pengetahuan" class="btn btn-xs btn-primary" style="width:65px" value="' . $button_text . '">
          </td>
        </tr>
        </form>';

  // DISPLAY EXISTING RECORDS
  $pe = mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='" . mysql_real_escape_string($_GET['jdwl']) . "' AND nisn='" . mysql_real_escape_string($r['nisn']) . "'");
  while ($n = mysql_fetch_array($pe)) {
    echo '<tr>
                <td></td>
                <td></td>
                <td align="center">' . $n['nilai_ulangan_harian'] . '</td>
                <td align="center">' . $n['nilai_sts'] . '</td>
                <td align="center">' . $n['nilai_sas'] . '</td>
                <td align="center">' . $n['nilai_akhir'] . '</td>
                <td align="center">' . $n['nilai_tertinggi'] . '</td>
                <td align="center">' . $n['deskripsi_tertinggi'] . '</td>
                <td align="center">' . $n['nilai_terendah'] . '</td>
                <td align="center">' . $n['deskripsi_terendah'] . '</td>
                <td align="center">
                    <a href="index.php?view=raport&act=listsiswa&jdwl=' . $_GET['jdwl'] . '&id=' . $_GET['id'] . '&tahun=' . $_GET['tahun'] . '&delete_pengetahuan=' . $n['id_nilai_pengetahuan'] . '&nisn=' . $r['nisn'] . '" 
                       class="btn btn-xs btn-danger" 
                       onclick="return confirm(\'Apakah anda yakin untuk menghapus Data ini?\')">
                       <span class="glyphicon glyphicon-remove"></span>
                    </a>
                </td>
              </tr>';
  }

  $no++;
}

echo '</tbody>
      </table>
      </div>
      </div>
      </div>';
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