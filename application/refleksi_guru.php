<?php
if ($_GET['act'] == '') {
  $d = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas WHERE kode_kelas='$_GET[id]'"));
  $m = mysql_fetch_array(mysql_query("SELECT * FROM rb_mata_pelajaran WHERE kode_pelajaran='$_GET[kd]'"));

  echo "<div class='col-md-12'>
          <div class='box box-info'>
            <div class='box-header with-border'>
              <h3 class='box-title'>Hasil Refleksi Guru " . ($_GET['tahun'] ? "(Tahun Akademik $_GET[tahun])" : "") . "</h3>
            </div>
            <div class='box-body'>

            <div class='col-md-12'></div>

            <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
              <div class='col-md-12'>
                <table class='table table-condensed table-bordered table-striped'>
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>NIP</th>
                      <th>Nama Guru</th>";

  // Ambil daftar rating (misal: Sangat Baik, Baik, dll)
  $ratingArray = [];
  $rating_query = mysql_query("SELECT * FROM rb_rating ORDER BY id ASC");
  while ($rating = mysql_fetch_array($rating_query)) {
    echo "<th>" . htmlspecialchars($rating['kesan']) . "</th>";
    $ratingArray[] = $rating['id']; // Simpan ID rating
  }

  echo "      </tr>
                  </thead>
                  <tbody>";

  // Ambil semua guru (kecuali jenis PTK tertentu)
  $no = 1;
  $tampil = mysql_query("
        SELECT g.nip, g.nama_guru 
        FROM rb_guru g 
        WHERE g.id_jenis_ptk NOT IN (6,7) 
        ORDER BY g.nama_guru ASC
  ");

  $id_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

  while ($r = mysql_fetch_array($tampil)) {
    echo "<tr>
            <td>$no</td>
            <td>$r[nip]</td>
            <td>$r[nama_guru]</td>";

    foreach ($ratingArray as $ratingID) {
      $nip = $r['nip'];

      // Query count dengan relasi ke rb_jadwal_pelajaran untuk filter tahun akademik
      $query = "
        SELECT COUNT(*) as total 
        FROM rb_pertanyaan_penilaian_jawab j
        JOIN rb_jadwal_pelajaran jp ON j.kodejdwl = jp.kodejdwl
        WHERE j.nip = '$nip'
          AND j.id_rating = '$ratingID'
      ";

      // Tambahkan filter tahun akademik jika ada
      if (!empty($id_tahun)) {
        $query .= " AND jp.id_tahun_akademik = '$id_tahun'";
      }

      $count_query = mysql_query($query) or die(mysql_error());
      $count_result = mysql_fetch_assoc($count_query);
      $total = $count_result['total'];

      echo "<td align='center'>" . ($total > 0 ? $total : '-') . "</td>";
    }

    echo "</tr>";
    $no++;
  }

  echo "      </tbody>
                </table>
              </div>
            </form>
          </div>
        </div>
      </div>";
}
?>
