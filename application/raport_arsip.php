<?php if ($_GET[act] == '') {
  $k = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas where kode_kelas='$_GET[id]'"));
  $t = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik where id_tahun_akademik='$_GET[tahun]'"));
  // if($k['nip'] != $_SESSION['id'] && $_SESSION['level'] == 'guru' && $_SESSION['is_penjamin_mutu'] != true){
  //   echo "<script>window.location='index.php';</script>";
  // }
?>
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <h3 class="box-title">Cetak Transkrip Nilai Siswa</h3>
        <form style='margin-right:5px; margin-top:0px' class='pull-right' action='' method='GET'>
          <input type="hidden" name='view' value='raport_arsip'>
          <!-- <select name='tahun' style='padding:4px'>
            <?php
            echo "<option value=''>- Pilih Tahun Akademik -</option>";
            $tahun = mysql_query("SELECT * FROM rb_tahun_akademik");
            while ($k = mysql_fetch_array($tahun)) {
              if ($_GET[tahun] == $k[id_tahun_akademik]) {
                echo "<option value='$k[id_tahun_akademik]' selected>$k[nama_tahun]</option>";
              } else {
                echo "<option value='$k[id_tahun_akademik]'>$k[nama_tahun]</option>";
              }
            }
            ?>
          </select> -->
          <?php
          // Ambil angkatan dengan nilai terbesar
          $angkatan_query = mysql_query("SELECT * FROM rb_angkatan");
          $angkatan_data = mysql_fetch_array($angkatan_query);
          ?>
          <select name='angkatan' style='padding:4px'>
            <option value=''>- Pilih Angkatan -</option>
            <?php
            // Menampilkan opsi angkatan dari database
            $angkatan_query = mysql_query("SELECT * FROM rb_angkatan");
            while ($angkatan = mysql_fetch_array($angkatan_query)) {
              // Menambahkan logika untuk menjaga pilihan yang dipilih
              $selected = ($_GET['angkatan'] == $angkatan['tahun_angkatan']) ? 'selected' : '';
              echo "<option value='$angkatan[tahun_angkatan]' $selected>$angkatan[tahun_angkatan]</option>";
            }
            ?>
            <select name='id' style='padding:4px'>
              <?php if ($_SESSION['level'] == 'superuser' || $_SESSION['is_penjamin_mutu'] == true || $_SESSION['level'] == 'kepala' || $_SESSION['is_kurikulum'] == true || $_SESSION['is_kesiswaan'] == true) { ?>

                <?php
                echo "<option value=''>- Filter Kelas -</option>";
                $kelas = mysql_query("SELECT * FROM rb_kelas");
                while ($k = mysql_fetch_array($kelas)) {
                  if ($_GET[id] == $k[kode_kelas]) {
                    echo "<option value='$k[kode_kelas]' selected>$k[nama_kelas]</option>";
                  } else {
                    echo "<option value='$k[kode_kelas]'>$k[nama_kelas]</option>";
                  }
                }
                ?>
              <?php } elseif ($_SESSION['walikelas'] == true) { ?>
                <?php
                echo "<option value=''>- Filter Kelas -</option>";

                $kelas = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas WHERE kode_kelas = '" . $_SESSION['kode_kelas_wali'] . "'"));
                if ($kelas) {
                  $selected = ($_GET['id'] == $kelas['kode_kelas']) ? 'selected' : '';
                  echo "<option value='{$kelas['kode_kelas']}' $selected>{$kelas['nama_kelas']}</option>";
                }
                ?>
              <?php } ?>

            </select>
            <input type="submit" style='margin-top:-4px' class='btn btn-success btn-sm' value='Lihat'>
        </form>
      </div><!-- /.box-header -->
      <div class="box-body">
        <div class="table-responsive">
          <table id="example" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>NIPD</th>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Jenis Kelamin</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $tampil = mysql_query("SELECT * FROM rb_siswa a
                                              JOIN rb_jenis_kelamin b ON a.id_jenis_kelamin=b.id_jenis_kelamin 
                                                where a.kode_kelas='$_GET[id]' AND status_siswa='Aktif' ORDER BY a.id_siswa");
              $no = 1;
              while ($r = mysql_fetch_array($tampil)) {
                echo "<tr><td width=40px>$no</td>
                              <td>$r[nipd]</td>
                              <td>$r[nisn]</td>
                              <td>$r[nama]</td>
                              <td>$r[jenis_kelamin]</td>
                              <td width='420px'><center>
                                <a target='_BLANK' class='btn btn-success btn-xs' href='application/raport/raport_arsip_cetak.php?id=$r[nisn]&kelas=$r[kode_kelas]'><span class='glyphicon glyphicon-print'></span> Cetak Transkrip Nilai</a>
                              
                            </a>

                               
                                </center></td>";
                echo "</tr>";
                $no++;
              }
              // <a target='_BLANK' class='btn btn-success btn-xs' href='print_raport/print-hal3.php?id=$r[nisn]&kelas=$r[kode_kelas]&tahun=$_GET[tahun]'><span class='glyphicon glyphicon-print'></span> Hal 3</a>
              // <a target='_BLANK' class='btn btn-success btn-xs' href='print_raport/print-hal5.php?id=$r[nisn]&kelas=$r[kode_kelas]&tahun=$_GET[tahun]'><span class='glyphicon glyphicon-print'></span> Hal 5</a>
              ?>
            </tbody>
          </table>
        </div>
      </div><!-- /.box-body -->
      <?php
      if ($_GET[kelas] == '' and $_GET[tahun] == '') {
        echo "<center style='padding:60px; color:red'>Silahkan Memilih Tahun akademik dan Kelas Terlebih dahulu...</center>";
      }
      ?>
    </div>
  </div>

<?php } ?>

<style>
  .table-responsive {
    overflow-x: auto;
    /* Hanya aktifkan scroll horizontal jika diperlukan */
  }

  @media (min-width: 768px) {
    .table-responsive {
      overflow-x: visible;
      /* Nonaktifkan scroll horizontal di desktop */
    }
  }
</style>