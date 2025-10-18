<?php
if ($_GET['act'] == '') {
  $d = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas WHERE kode_kelas='$_GET[id]'"));
  $m = mysql_fetch_array(mysql_query("SELECT * FROM rb_mata_pelajaran WHERE kode_pelajaran='$_GET[kd]'"));

  // Ambil semua tahun akademik untuk dropdown
  $tahun_query = mysql_query("SELECT * FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC");
  $id_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

  echo "<div class='col-md-12'>
          <div class='box box-info'>
            <div class='box-header with-border'>
              <h3 class='box-title'>Hasil Refleksi Guru " . ($id_tahun ? "(Tahun Akademik $id_tahun)" : "") . "</h3>
            </div>
            <div class='box-body'>

            <!-- Dropdown Filter Tahun Akademik -->
            <form method='GET' action='' class='form-inline'>
              <input type='hidden' name='view' value='penilaiandiri'>
              <div class='form-group'>
                <label for='tahun'>Tahun Akademik :</label>
                <select name='tahun' id='tahun' class='form-control' style='margin-left:10px;' onchange='this.form.submit()'>
                  <option value=''>- Semua Tahun -</option>";

  while ($t = mysql_fetch_array($tahun_query)) {
    $selected = ($id_tahun == $t['id_tahun_akademik']) ? 'selected' : '';
    echo "<option value='$t[id_tahun_akademik]' $selected>$t[nama_tahun]</option>";
  }

  echo "        </select>
              </div>
            </form>

            <hr style='margin-top:10px; margin-bottom:20px;'>";

  // ==================== TABEL DATA REFLEKSI ====================
  echo "<div class='col-md-12'>
          <table class='table table-condensed table-bordered table-striped'>
            <thead>
              <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Guru</th>";

  // Ambil daftar rating
  $ratingArray = [];
  $rating_query = mysql_query("SELECT * FROM rb_rating ORDER BY id ASC");
  while ($rating = mysql_fetch_array($rating_query)) {
    echo "<th>" . htmlspecialchars($rating['kesan']) . "</th>";
    $ratingArray[] = $rating['id'];
  }

  echo "      </tr>
            </thead>
            <tbody>";

  // Ambil semua guru
  $no = 1;
  $tampil = mysql_query("
        SELECT g.nip, g.nama_guru 
        FROM rb_guru g 
        WHERE g.id_jenis_ptk NOT IN (6,7,3,13,8,1)
        ORDER BY g.nama_guru ASC
  ");

  while ($r = mysql_fetch_array($tampil)) {
    echo "<tr>
            <td>$no</td>
            <td>$r[nip]</td>
            <td>$r[nama_guru]</td>";

    foreach ($ratingArray as $ratingID) {
      $nip = $r['nip'];

      // Query count dengan relasi ke rb_jadwal_pelajaran
      $query = "
        SELECT COUNT(*) as total 
        FROM rb_pertanyaan_penilaian_jawab j
        JOIN rb_jadwal_pelajaran jp ON j.kodejdwl = jp.kodejdwl
        WHERE j.nip = '$nip'
          AND j.id_rating = '$ratingID'
      ";

      // Tambahkan filter tahun akademik jika dipilih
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
        </div> <!-- /.col-md-12 -->
      </div> <!-- /.box-body -->
    </div> <!-- /.box -->
  </div> <!-- /.col-md-12 -->";
}
?>
