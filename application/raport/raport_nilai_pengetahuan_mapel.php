<?php
// Aktifkan error reporting untuk debug (hapus di produksi)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- PROSES SIMPAN ---
if (isset($_POST['simpan-pengetahuan'])) {
    // Ambil dari POST, bukan GET
    $kelas_id     = isset($_POST['kelas_id']) ? mysql_real_escape_string($_POST['kelas_id']) : '';
    $kode_jdwl    = isset($_POST['kode_jdwl']) ? mysql_real_escape_string($_POST['kode_jdwl']) : '';
    $tahun        = isset($_POST['tahun']) ? mysql_real_escape_string($_POST['tahun']) : '';
    $user_akses   = isset($_SESSION['id']) ? mysql_real_escape_string($_SESSION['id']) : '';
    $waktu        = date('Y-m-d H:i:s');

    // Validasi wajib
    if (empty($kelas_id) || empty($kode_jdwl) || empty($user_akses)) {
        die("Error: Data wajib (kelas, jadwal, atau user) tidak lengkap.");
    }

    // Cari semua field NISN yang dikirim
    $nisn_keys = array_filter(array_keys($_POST), function($key) {
        return strpos($key, 'nisn') === 0;
    });

    foreach ($nisn_keys as $key) {
        $index = substr($key, 4); // angka setelah 'nisn'

        $nisn = trim(mysql_real_escape_string($_POST['nisn' . $index]));
        if (empty($nisn)) continue;

        // Ambil data lain
        $id_pengetahuan       = isset($_POST['id' . $index]) ? mysql_real_escape_string($_POST['id' . $index]) : '';
        $nilai_uh             = isset($_POST['nilai_uh' . $index]) ? (float)$_POST['nilai_uh' . $index] : 0;
        $sts                  = isset($_POST['sts' . $index]) ? (float)$_POST['sts' . $index] : 0;
        $sas                  = isset($_POST['sas' . $index]) ? (float)$_POST['sas' . $index] : 0;
        $nilai_akhir          = isset($_POST['nilai_akhir' . $index]) ? (float)$_POST['nilai_akhir' . $index] : 0;
        $nilai_tertinggi      = isset($_POST['nilai_tertinggi' . $index]) ? (float)$_POST['nilai_tertinggi' . $index] : 0;
        $nilai_terendah       = isset($_POST['nilai_terendah' . $index]) ? (float)$_POST['nilai_terendah' . $index] : 0;
        $deskripsi_tertinggi  = isset($_POST['deskripsi_tertinggi' . $index]) ? mysql_real_escape_string($_POST['deskripsi_tertinggi' . $index]) : '';
        $deskripsi_terendah   = isset($_POST['deskripsi_terendah' . $index]) ? mysql_real_escape_string($_POST['deskripsi_terendah' . $index]) : '';

        // Cek apakah sudah ada
        $query = mysql_query("SELECT * FROM rb_nilai_pengetahuan 
                              WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'");
        if (!$query) {
            die('Query error (cek keberadaan): ' . mysql_error());
        }

        if (mysql_num_rows($query) > 0) {
            // Update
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
                             WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'";

            $result = mysql_query($update_query);
            if (!$result) {
                die('Update gagal: ' . mysql_error() . '<br>Query: ' . htmlspecialchars($update_query));
            }
        } else {
            // Insert
            $insert_query = "INSERT INTO rb_nilai_pengetahuan 
                             (kodejdwl, nisn, nilai_ulangan_harian, nilai_sts, nilai_sas, nilai_akhir, 
                              nilai_tertinggi, nilai_terendah, deskripsi_tertinggi, deskripsi_terendah, 
                              user_akses, waktu) 
                             VALUES 
                             ('$kode_jdwl', '$nisn', '$nilai_uh', '$sts', '$sas', '$nilai_akhir',
                              '$nilai_tertinggi', '$nilai_terendah', '$deskripsi_tertinggi', '$deskripsi_terendah',
                              '$user_akses', '$waktu')";

            $result = mysql_query($insert_query);
            if (!$result) {
                die('Insert gagal: ' . mysql_error() . '<br>Query: ' . htmlspecialchars($insert_query));
            }
        }
    }

    // Redirect
    echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=" . urlencode($kode_jdwl) . "&id=" . urlencode($kelas_id) . "&tahun=" . urlencode($tahun) . "';</script>";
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

                              // --- Ambil data siswa ---
                              $tampil = mysql_query("SELECT * FROM rb_siswa WHERE kode_kelas='" . $_GET['id'] . "' AND status_siswa='Aktif' ORDER BY id_siswa")
                                        or die("Error tampil siswa: " . mysql_error());
                              
                              // --- Ambil bobot sekali saja ---
                              $bobotHarian = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=1"));
                              $bobotSTS    = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=2"));
                              $bobotSAS    = mysql_fetch_array(mysql_query("SELECT * FROM rb_bobot_raport WHERE id=3"));
                              
                              // --- Buka form sekali saja ---
                              echo "<form action='index.php?view=raport&act=siswa&jdwl=".$_GET['jdwl']."&kd=".$_GET['kd']."&id=".$_GET['id']."&tahun=".$_GET['tahun']."' method='POST'>
                                      <tbody>";
                              
                              while ($r = mysql_fetch_array($tampil)) {
                                  $nisn = trim($r['nisn']);
                              
                                  // --- Nilai UH ---
                                  $nilaiUH = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_srl 
                                                                            WHERE kodejdwl='" . $_GET['jdwl'] . "' 
                                                                              AND nisn='" . $nisn . "'"));
                              
                                  // --- Nilai STS ---
                                  $nilaiSTS = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_uts 
                                                                             WHERE kodejdwl='" . $_GET['jdwl'] . "' 
                                                                               AND nisn='" . $nisn . "'"));
                              
                                  // --- Nilai SAS ---
                                  $nilaiSAS = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_sas 
                                                                             WHERE kodejdwl='" . $_GET['jdwl'] . "' 
                                                                               AND nisn='" . $nisn . "'"));
                              
                                  // --- Hitung nilai akhir ---
                                  $nilaiAkhir = 0;
                                  if (!empty($nilaiUH['nilai'])) {
                                      $nilaiAkhir += ($bobotHarian['bobot'] / 100) * $nilaiUH['nilai'];
                                  }
                                  if (!empty($nilaiSTS['angka_pengetahuan'])) {
                                      $nilaiAkhir += ($bobotSTS['bobot'] / 100) * $nilaiSTS['angka_pengetahuan'];
                                  }
                                  if (!empty($nilaiSAS['nilai'])) {
                                      $nilaiAkhir += ($bobotSAS['bobot'] / 100) * $nilaiSAS['nilai'];
                                  }
                              
                                  // --- Ambil nilai rapor sebelumnya ---
                                  $nilaiResult = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan 
                                                                                WHERE kodejdwl='" . $_GET['jdwl'] . "' 
                                                                                  AND nisn='" . $nisn . "'"));
                              
                                  // --- Tentukan tombol ---
                                  if (isset($_GET['edit_pengetahuan'])) {
                                      $e = mysql_fetch_array(mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE id_nilai_pengetahuan='" . $_GET['edit_pengetahuan'] . "'"));
                                      $name = 'Update';
                                  } else {
                                      $name = 'Simpan';
                                  }
                              
                                  // --- Cetak baris siswa ---
                                  echo "<tr>
                                          <td>$no</td>
                                          <td style='font-size:12px' id='".$r['nisn']."'>".$r['nama']."</td>
                                          <input type='hidden' name='nisn".$no."' value='".$r['nisn']."'>
                                          <input type='hidden' name='id".$no."' value='".$nilaiResult['id_nilai_pengetahuan']."'>
                                          <input type='hidden' name='status' value='$name'>
                              
                                          <td align=center><input type='number' value='".(!empty($nilaiUH['nilai']) ? $nilaiUH['nilai'] : '')."' style='width:35px; text-align:center; padding:0px' disabled>
                                          <input type='hidden' name='nilai_uh".$no."' value='".(!empty($nilaiUH['nilai']) ? $nilaiUH['nilai'] : 0)."'></td>
                              
                                          <td align=center><input type='number' value='".(!empty($nilaiSTS['angka_pengetahuan']) ? $nilaiSTS['angka_pengetahuan'] : '')."' style='width:35px; text-align:center; padding:0px' disabled>
                                          <input type='hidden' name='sts".$no."' value='".(!empty($nilaiSTS['angka_pengetahuan']) ? $nilaiSTS['angka_pengetahuan'] : 0)."'></td>
                                          
                                          <td align=center><input type='number' value='".(!empty($nilaiSAS['nilai']) ? $nilaiSAS['nilai'] : '')."' style='width:35px; text-align:center; padding:0px' disabled>
                                          <input type='hidden' name='sas".$no."' value='".(!empty($nilaiSAS['nilai']) ? $nilaiSAS['nilai'] : 0)."'></td>
                              
                                          <td align=center><input type='number' value='".round($nilaiAkhir,2)."' style='width:35px; border:1px solid #e3e3e3; text-align:center;' disabled>
                                          <input type='hidden' name='nilai_akhir".$no."' value='".round($nilaiAkhir,2)."'></td>
                              
                                          <td align=center><input type='number' value='".(!empty($nilaiUH['nilai_tertinggi']) ? $nilaiUH['nilai_tertinggi'] : '')."' style='width:35px; text-align:center; background:#e3e3e3; border:1px solid #e3e3e3;' disabled>
                                          <input type='hidden' name='nilai_tertinggi".$no."' value='".(!empty($nilaiUH['nilai_tertinggi']) ? $nilaiUH['nilai_tertinggi'] : 0)."'></td>
                              
                                          <td align=center><input type='text' name='deskripsi_tertinggi".$no."' value='".(!empty($nilaiSAS['deskripsi']) ? $nilaiSAS['deskripsi'] : '')."' style='width:100%; padding:0px'></td>
                              
                                          <td align=center><input type='number' value='".(!empty($nilaiUH['nilai_terendah']) ? $nilaiUH['nilai_terendah'] : '')."' style='width:35px; background:#e3e3e3; text-align:center; border:1px solid #e3e3e3;' disabled>
                                          <input type='hidden' name='nilai_terendah".$no."' value='".(!empty($nilaiUH['nilai_terendah']) ? $nilaiUH['nilai_terendah'] : 0)."'></td>
                              
                                          <td align=center><input type='text' name='deskripsi_terendah".$no."' value='".(!empty($nilaiSAS['deskripsi_terendah']) ? $nilaiSAS['deskripsi_terendah'] : '')."' style='width:100%; padding:0px'></td>
                                        </tr>";
                              
                                  $no++;
                              }
                              
                              // --- Tutup form ---
                              echo "  </tbody>
                                      </table>
                                      <td align=center><input type='submit' value='Simpan' name='simpan-pengetahuan' class='btn btn-xs btn-primary' style='width:65px'></td>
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

