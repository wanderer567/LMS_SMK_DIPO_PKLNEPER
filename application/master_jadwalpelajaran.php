<?php if ($_GET[act] == '') { ?>
  <?php
  // Tambahkan kode ini untuk mengarahkan ke URL dengan id_tahun_akademik dan kode_kelas
  if (empty($_GET['tahun']) && empty($_GET['kelas'])) {
    $data_terakhir = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1"));
    $tahun_terpilih = $data_terakhir['id_tahun_akademik'];  // Ambil ID tahun terakhir

    $data_kelas_terakhir = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas"));
    $kelas_terpilih = $data_kelas_terakhir['kode_kelas'];  // Ambil ID kelas terakhir

    // Redirect ke URL dengan tahun dan kelas yang dipilih
    echo "<script>document.location='index.php?view=jadwalpelajaran&tahun=$tahun_terpilih&kelas=$kelas_terpilih';</script>";
  }
  ?>
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <h3 class="box-title">
          <?php if (isset($_GET['kelas']) and isset($_GET['tahun'])) {
            echo "Jadwal Pelajaran";
          } else {
            echo "Jadwal Pelajaran Pada Tahun " . date('Y');
          }

          if (empty($_GET['tahun'])) {
            $data_terakhir = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1"));
            $tahun_terpilih = $data_terakhir['id_tahun_akademik'];  // Ambil ID tahun terakhir
          } else {
            $data_terakhir = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik WHERE id_tahun_akademik = '" . $_GET['tahun'] . "'"));
            $tahun_terpilih = $data_terakhir['id_tahun_akademik'];  // Ambil ID tahun terakhir
          }

          if (empty($_GET['kelas'])) {
            $data_kelas_terakhir = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas"));
            $kelas_terpilih = $data_kelas_terakhir['kode_kelas'];  // Ambil ID tahun terakhir
          } else {
            $data_kelas_terakhir = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas WHERE kode_kelas = '" . $_GET['kelas'] . "'"));
            $kelas_terpilih = $data_kelas_terakhir['kode_kelas'];  // Ambil ID tahun terakhir
          }
          ?>
        </h3>
        <a class='pull-right btn btn-primary btn-sm' href='index.php?view=jadwalpelajaran&act=tambah'>Tambahkan Jadwal
          Pelajaran</a>
        <form style='margin-right:5px; margin-top:0px' class='pull-right' action='' method='GET'>
          <input type="hidden" name='view' value='jadwalpelajaran'>
          <select name='tahun' style='padding:4px'>
            <?php
            echo "<option value=''>- Pilih Tahun Akademik -</option>";
            $tahun = mysql_query("SELECT * FROM rb_tahun_akademik");
            while ($k = mysql_fetch_array($tahun)) {
              if ($tahun_terpilih == $k['id_tahun_akademik']) {
                echo "<option value='$k[id_tahun_akademik]' selected>$k[nama_tahun]</option>";
              } else {
                $selected = ($id_terakhir == $k['id_tahun_akademik']) ? "selected" : "";
                echo "<option value='$k[id_tahun_akademik]' $selected>$k[nama_tahun]</option>";
              }
            }
            ?>
          </select>
          <select name='kelas' style='padding:4px' onchange="this.form.submit()">
            <?php
            echo "<option value=''>- Pilih Kelas -</option>";
            $kelas = mysql_query("SELECT * FROM rb_kelas");
            while ($k = mysql_fetch_array($kelas)) {
              if ($kelas_terpilih == $k['kode_kelas']) {
                echo "<option value='$k[kode_kelas]' selected>$k[nama_kelas]</option>";
              } else {
                $selected = ($id_terakhir == $k['kode_kelas']) ? "selected" : "";
                echo "<option value='$k[kode_kelas]' $selected>$k[nama_kelas]</option>";
              }
            }
            ?>
          </select>
          <!-- <input type="submit" style='margin-top:-4px' class='btn btn-success btn-sm' value='Lihat'> -->
        </form>
      </div><!-- /.box-header -->
      <div class="box-body">
        <div class="table-responsive"> <!-- Added this div for responsiveness -->
          <table id="example" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style='width:20px'>No</th>
                <th>Jadwal Pelajaran</th>
                <th>Kelas</th>
                <th>Guru</th>
                <th>Kktp</th>
                <?php
                if ($_SESSION['level'] != 'kepala') { ?>
                  <th>Action</th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php
              if (isset($_GET['kelas']) and isset($_GET['tahun'])) {
                $tampil = mysql_query("SELECT a.*, e.nama_kelas, b.namamatapelajaran, b.kode_kurikulum, 
                              b.kode_pelajaran, c.nama_guru 
                       FROM rb_jadwal_pelajaran a 
                       LEFT JOIN rb_mata_pelajaran b ON a.kode_pelajaran = b.kode_pelajaran
                       LEFT JOIN rb_guru c ON a.nip = c.nip 
                       LEFT JOIN rb_kelas e ON a.kode_kelas = e.kode_kelas 
                       WHERE a.kode_kelas = '$_GET[kelas]' 
                       AND a.id_tahun_akademik = '$_GET[tahun]' 
                       AND (b.kode_kurikulum IS NULL OR b.kode_kurikulum = '$kurikulum[kode_kurikulum]') 
                       ORDER BY a.hari DESC
");
              }
              $no = 1;
              while ($r = mysql_fetch_array($tampil)) {
                $jadwal_hari = mysql_query("SELECT * FROM rb_jadwal_hari_pelajaran a
                                                    JOIN rb_ruangan d ON a.kode_ruangan=d.kode_ruangan
                                                    WHERE kodejdwl='$r[kodejdwl]'");

                echo "<tr><td>$no</td>
                                        <td><b>$r[namamatapelajaran]</b></td>
                                        <td>$r[nama_kelas]</td>
                                        <td>$r[nama_guru]</td>
                                        <td>$r[kktp]</td>";
                if ($_SESSION['level'] != 'kepala') {
                  echo "<td style='width:70px !important'><center>
                                        <a class='btn btn-success btn-xs' title='Edit Jadwal' href='index.php?view=jadwalpelajaran&act=edit&id=$r[kodejdwl]'><span class='glyphicon glyphicon-edit'></span></a>
                                        <a class='btn btn-danger btn-xs' title='Hapus Jadwal' href='index.php?view=jadwalpelajaran&hapus=$r[kodejdwl]' onclick=\"return confirm('Apakah anda Yakin Data ini Dihapus?')\"><span class='glyphicon glyphicon-remove'></span></a>
                                      </center></td>";
                }
                echo "</tr>";

                if ($jadwal_hari) {
                  while ($j = mysql_fetch_array($jadwal_hari)) {
                    echo "<tr><td>#</td>
                        <td>$j[hari]</td>
                        <td>Mulai : $j[jam_mulai]</td>
                        <td>Selesai : $j[jam_selesai]</td>
                        <td>Ruangan : $j[nama_ruangan]</td>
                        <td></td>";
                    echo "</tr>";
                  }
                }

                $no++;
              }

              if (isset($_GET['hapus'])) {
                mysql_query("DELETE FROM rb_jadwal_hari_pelajaran where kodejdwl='$_GET[hapus]'");
                mysql_query("DELETE FROM rb_jadwal_pelajaran where kodejdwl='$_GET[hapus]'");
                echo "<script>document.location='index.php?view=jadwalpelajaran';</script>";
              }
              ?>
            <tbody>
          </table>
        </div><!-- /.table-responsive -->
      </div><!-- /.box-body -->
      <?php
      if ($_GET['kelas'] == '' and $_GET['tahun'] == '') {
        echo "<center style='padding:60px; color:red'>Silahkan Memilih Tahun akademik dan Kelas Terlebih dahulu...</center>";
      }
      ?>
    </div>
  </div>


  <?php
} elseif ($_GET[act] == 'tambah') {

  // untuk mengecek agar hari dan ruangan tidak boleh kosong
  $hariKosong = true;
  foreach ($_POST['hari'] as $h) {
    if (trim($h) !== "") {
      $hariKosong = false;
      break;
    }
  }

  $ruanganKosong = true;
  foreach ($_POST['ruangan'] as $r) {
    if (trim($r) !== "") {
      $ruanganKosong = false;
      break;
    }
  }

  if (isset($_POST['tambah'])) {
    if (!isset($_POST['hari']) && !isset($_POST['ruangan'])) {
      echo $_POST['hari'];
      echo $_POST['ruangan'];
      // echo "gaada apa apa";
      echo "<script>alert('Mohon untuk menambahkan Hari dan Ruangan');</script>";
      echo "<script>window.location='index.php?view=jadwalpelajaran&act=tambah';</script>";
    } elseif ($hariKosong) {
      echo "<script>alert('Mohon untuk menambahkan Hari');</script>";
      echo "<script>window.location='index.php?view=jadwalpelajaran&act=tambah';</script>";
    } elseif ($ruanganKosong) {
      echo "<script>alert('Mohon untuk menambahkan Ruangan');</script>";
      echo "<script>window.location='index.php?view=jadwalpelajaran&act=tambah';</script>";
    } 


    // exit;
    $query1 = mysql_query("INSERT INTO rb_jadwal_pelajaran VALUES(
          NULL, 
          '$_POST[a]',
          '$_POST[b]',
          '$_POST[c]',
          NULL, 
          '$_POST[e]',
          '$_POST[f]',
          '$_POST[g]',
          NULL,
          NULL,
          NULL,
          '$_POST[kktp]',
          '$_POST[k]'
      )") or die("MySQL Error: " . mysql_error());


    if ($query1) {
      $kodejdwl = mysql_insert_id();

      $hari = $_POST['hari'];
      $ruangan = $_POST['ruangan'];  // Tambahan untuk ruangan
      $jam_mulai = $_POST['jam_mulai'];
      $jam_selesai = $_POST['jam_selesai'];



      foreach ($hari as $key => $value) {
        $query2 = mysql_query("INSERT INTO rb_jadwal_hari_pelajaran VALUES(
                  NULL,
                  '$kodejdwl',
                  '{$jam_mulai[$key]}', 
                  '{$jam_selesai[$key]}',
                  '$value',
                  '{$ruangan[$key]}' -- Tambahkan data ruangan di sini
              )");

        if (!$query2) {
          die("Gagal menyisipkan data ke tabel rb_jadwal_hari_pelajaran: " . mysql_error());
        }
      }
      echo "<script>alert('Data berhasil disimpan ke kedua tabel.');</script>";
    } else {
      die("Gagal menyisipkan data ke tabel rb_jadwal_pelajaran: " . mysql_error());
    }

    echo "<script>document.location='index.php?view=jadwalpelajaran';</script>";
  }

  echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Tambah Data Jadwal Pelajaran</h3>
                </div>
              <div class='box-body'>
              <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                <div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                    <tr><th style='width:120px' scope='row'>Tahun Akademik</th>   <td><select class='form-control' name='a'> 
                                                <option value='0' selected>- Pilih Tahun Akademik -</option>";
  $tahun = mysql_query("SELECT * FROM rb_tahun_akademik");
  while ($a = mysql_fetch_array($tahun)) {
    echo "<option value='$a[id_tahun_akademik]'>$a[nama_tahun]</option>";
  }
  echo "</select>
                    </td></tr>
                    <tr><th scope='row'>Kelas</th>   <td><select class='form-control' name='b'> 
                                                <option value='0' selected>- Pilih Kelas -</option>";
  $kelas = mysql_query("SELECT * FROM rb_kelas");
  while ($a = mysql_fetch_array($kelas)) {
    echo "<option value='$a[kode_kelas]'>$a[nama_kelas]</option>";
  }
  echo "</select>
                    </td></tr>
                    <tr><th scope='row'>Mata Pelajaran</th>   <td><select class='form-control' name='c'> 
                                                <option value='0' selected>- Pilih Mata Pelajaran -</option>";
  $mapel = mysql_query("SELECT * FROM rb_mata_pelajaran");
  while ($a = mysql_fetch_array($mapel)) {
    echo "<option value='$a[kode_pelajaran]'>$a[namamatapelajaran]</option>";
  }
  echo "</select>
                    </td></tr>
                    </td></tr>
                    <tr><th scope='row'>Guru</th>   <td><select class='form-control' name='e'> 
                                                <option value='0' selected>- Pilih Guru -</option>";
  $guru = mysql_query("SELECT * FROM rb_guru gr LEFT JOIN rb_jenis_ptk jp ON gr.id_jenis_ptk = jp.id_jenis_ptk WHERE jp.id_jenis_ptk = 2 ORDER BY nama_guru ASC");
  while ($a = mysql_fetch_array($guru)) {
    echo "<option value='$a[nip]'>$a[nama_guru] - $a[jenis_ptk]</option>";
  }
  echo "</select>
                    </td>
                    </tr>

                    <div id='scheduleContainer'>
                      <div class='row mb-3'>
                        <div class='col-md-3'>
                          <label for='jamMulai' class='form-label'>Jam Mulai</label>
                          <input type='text' class='form-control' name='jam_mulai[]' placeholder='hh:ii:ss' value='" . date('H:i:s') . "'>
                        </div>
                        <div class='col-md-3'>
                          <label for='jamSelesai' class='form-label'>Jam Selesai</label>
                          <input type='text' class='form-control' name='jam_selesai[]' placeholder='hh:ii:ss' value='" . date('H:i:s') . "'>
                        </div>
                        <div class='col-md-2'>
                          <label for='hari' class='form-label'>Hari</label>
                          <select required class='form-control' name='hari[]'>
                            <option value='Senin'>Senin</option>
                            <option value='Selasa'>Selasa</option>
                            <option value='Rabu'>Rabu</option>
                            <option value='Kamis'>Kamis</option>
                            <option value='Jumat'>Jumat</option>
                            <option value='Sabtu'>Sabtu</option>
                            <option value='Minggu'>Minggu</option>
                          </select>
                        </div>
                        <div class='col-md-3'>
                          <label for='ruangan' class='form-label'>Ruangan</label>
                          <select required class='form-control' name='ruangan[]'>
                            ";
  $ruangan = mysql_query("SELECT * FROM rb_ruangan a JOIN rb_gedung b ON a.kode_gedung=b.kode_gedung");

  while ($a = mysql_fetch_array($ruangan)) {
    echo "<option value='$a[kode_ruangan]'>$a[nama_gedung] - $a[nama_ruangan]</option>";
  }

  echo "
                          </select>
                        </div>
                        <div class='col-md-1 d-flex align-items-end'>
                          <span style='cursor: pointer; color: red;' onclick='removeRow(this)'>&#10005;</span>
                        </div>
                      </div>
                    </div>
                    <br>
                    <button type='button' class='btn btn-primary mb-3' onclick='addRow()'>Tambah Hari, Jam, dan Ruangan</button>
                    <br><br>


                    <tr style='display:none;'><th scope='row'>KKTP</th><td><input type='text' class='form-control' name='kktp' placeholder='KKTP' value='75'></td></tr>
                    <tr><th scope='row'>Aktif</th>                <td><input type='radio' name='k' value='Ya' checked> Ya
                                                                             <input type='radio' name='k' value='Tidak'> Tidak
                    </td></tr>
                  </tbody>
                  </table>
                </div>
              </div>
              <div class='box-footer'>
                    <button type='submit' name='tambah' class='btn btn-info'>Tambahkan</button>
                    <a href='index.php?view=jadwalpelajaran'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                    
                  </div>
              </form>
            </div>";
} elseif ($_GET[act] == 'edit') {
  if (isset($_POST[update])) {

    if (!isset($_POST['hari']) && !isset($_POST['ruangan'])) {
      echo $_POST['hari'];
      echo $_POST['ruangan'];
      // echo "gaada apa apa";
      echo "<script>alert('Mohon untuk menambahkan Hari dan Ruangan');</script>";
echo "<script>window.location='index.php?view=jadwalpelajaran&act=edit&id=" . $_GET['id'] . "';</script>";
    } elseif ($hariKosong) {
      echo "<script>alert('Mohon untuk menambahkan Hari');</script>";
      echo "<script>window.location='index.php?view=jadwalpelajaran&act=edit&id=" . $_GET['id'] . "';</script>";

    } elseif ($ruanganKosong) {
      echo "<script>alert('Mohon untuk menambahkan Ruangan');</script>";
      echo "<script>window.location='index.php?view=jadwalpelajaran&act=edit&id=" . $_GET['id'] . "';</script>";

    } 

    
    // Update data utama di tabel rb_jadwal_pelajaran
    $query1 = mysql_query("UPDATE rb_jadwal_pelajaran SET id_tahun_akademik = '$_POST[a]',
                                                    kode_kelas = '$_POST[b]',
                                                    kode_pelajaran = '$_POST[c]',
                                                    nip = '$_POST[e]',
                                                    paralel = '$_POST[f]',
                                                    jadwal_serial = '$_POST[g]',
                                                    aktif = '$_POST[k]' where kodejdwl='$_POST[id]'");


    // Hapus data lama di tabel rb_jadwal_hari_pelajaran
    mysql_query("DELETE FROM rb_jadwal_hari_pelajaran WHERE kodejdwl = '$_GET[id]'");

    // Tambahkan data baru dari form ke tabel rb_jadwal_hari_pelajaran
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruangan = $_POST['ruangan']; // Tambahan untuk ruangan

    foreach ($hari as $key => $value) {
      $query2 = mysql_query("INSERT INTO rb_jadwal_hari_pelajaran VALUES(
            NULL,
            '$_GET[id]',
            '{$jam_mulai[$key]}',
            '{$jam_selesai[$key]}',
            '$value',
            '{$ruangan[$key]}' -- Tambahkan data ruangan di sini
        )");

      if (!$query2) {
        die("Gagal menyisipkan data ke tabel rb_jadwal_hari_pelajaran: " . mysql_error());
      }
    }

    if ($query1) {
      echo "<script>alert('Data berhasil diupdate.');</script>";
      echo "<script>document.location='index.php?view=jadwalpelajaran';</script>";
    } else {
      die("Gagal mengupdate data: " . mysql_error());
    }

    echo "<script>document.location='index.php?view=jadwalpelajaran';</script>";
  }
  $e = mysql_fetch_array(mysql_query("SELECT * FROM rb_jadwal_pelajaran where kodejdwl='$_GET[id]'"));
  echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Edit Data Jadwal Pelajaran</h3>
                </div>
              <div class='box-body'>
              <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                <div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                  <input type='hidden' name='id' value='$_GET[id]'>
                    <tr><th style='width:120px' scope='row'>Tahun Akademik</th>   <td><select class='form-control' name='a'> 
                                                <option value='0' selected>- Pilih Tahun Akademik -</option>";
  $tahun = mysql_query("SELECT * FROM rb_tahun_akademik");
  while ($a = mysql_fetch_array($tahun)) {
    if ($e[id_tahun_akademik] == $a[id_tahun_akademik]) {
      echo "<option value='$a[id_tahun_akademik]' selected>$a[nama_tahun]</option>";
    } else {
      echo "<option value='$a[id_tahun_akademik]'>$a[nama_tahun]</option>";
    }
  }
  echo "</select>
                    </td></tr>
                    <tr><th scope='row'>Kelas</th>   <td><select class='form-control' name='b'> 
                                                <option value='0' selected>- Pilih Kelas -</option>";
  $kelas = mysql_query("SELECT * FROM rb_kelas");
  while ($a = mysql_fetch_array($kelas)) {
    if ($e[kode_kelas] == $a[kode_kelas]) {
      echo "<option value='$a[kode_kelas]' selected>$a[nama_kelas]</option>";
    } else {
      echo "<option value='$a[kode_kelas]'>$a[nama_kelas]</option>";
    }
  }
  echo "</select>
                    </td></tr>
                    <tr><th scope='row'>Mata Pelajaran</th>   <td><select class='form-control' name='c'> 
                                                <option value='0' selected>- Pilih Mata Pelajaran -</option>";
  $mapel = mysql_query("SELECT * FROM rb_mata_pelajaran");
  while ($a = mysql_fetch_array($mapel)) {
    if ($e[kode_pelajaran] == $a[kode_pelajaran]) {
      echo "<option value='$a[kode_pelajaran]' selected>$a[namamatapelajaran]</option>";
    } else {
      echo "<option value='$a[kode_pelajaran]'>$a[namamatapelajaran]</option>";
    }
  }
  echo "</select>
                    </td></tr>
                    <tr><th scope='row'>Guru</th>   <td><select class='form-control' name='e'> 
                                                <option value='0' selected>- Pilih Guru -</option>";
  $guru = mysql_query("SELECT * FROM rb_guru gr LEFT JOIN rb_jenis_ptk jp ON gr.id_jenis_ptk = jp.id_jenis_ptk WHERE jp.id_jenis_ptk = 2 ORDER BY nama_guru ASC");
  while ($a = mysql_fetch_array($guru)) {
    if ($e[nip] == $a[nip]) {
      echo "<option value='$a[nip]' selected>$a[nama_guru] - $a[jenis_ptk]</option>";
    } else {
      echo "<option value='$a[nip]'>$a[nama_guru] - $a[jenis_ptk]</option>";
    }
  }
  echo "</select>
                    </td>
                    </tr>

                    <div id='scheduleContainer'>";
  // Query untuk mendapatkan data jadwal berdasarkan ID tertentu
  $kodejdwl = $_GET['id'];
  $result = mysql_query("SELECT * FROM rb_jadwal_pelajaran WHERE kodejdwl = '$kodejdwl'");
  $row = mysql_fetch_assoc($result);

  // Query untuk mendapatkan data hari dan jam dari tabel rb_jadwal_hari_pelajaran
  $hariResult = mysql_query("SELECT * FROM rb_jadwal_hari_pelajaran WHERE kodejdwl = '$kodejdwl'");
  echo "
                          <div class='col-md-3'>
                              <label for='jamMulai' class='form-label'>Jam Mulai</label>
                          </div>
                          <div class='col-md-3'>
                              <label for='jamSelesai' class='form-label'>Jam Selesai</label>
                          </div>
                          <div class='col-md-2'>
                          <label for='hari' class='form-label'>Hari</label>
                          </div>
                          <div class='col-md-3'>
                                <label for='ruangan' class='form-label'>Ruangan</label>
                          </div>";

  while ($hariRow = mysql_fetch_assoc($hariResult)) {
    echo "
                          <div class='row mb-3'>
                              <div class='col-md-3'>
                                  <input type='text' class='form-control' name='jam_mulai[]' placeholder='hh:ii:ss' value='" . $hariRow['jam_mulai'] . "'>
                              </div>
                              <div class='col-md-3'>
                                  <input type='text' class='form-control' name='jam_selesai[]' placeholder='hh:ii:ss' value='" . $hariRow['jam_selesai'] . "'>
                              </div>
                              <div class='col-md-2'>
                                  <select class='form-control' name='hari[]'>
                                      <option value='' " . ($hariRow['hari'] == '' ? 'selected' : '') . ">- Pilih Hari -</option>
                                      <option value='Senin' " . ($hariRow['hari'] == 'Senin' ? 'selected' : '') . ">Senin</option>
                                      <option value='Selasa' " . ($hariRow['hari'] == 'Selasa' ? 'selected' : '') . ">Selasa</option>
                                      <option value='Rabu' " . ($hariRow['hari'] == 'Rabu' ? 'selected' : '') . ">Rabu</option>
                                      <option value='Kamis' " . ($hariRow['hari'] == 'Kamis' ? 'selected' : '') . ">Kamis</option>
                                      <option value='Jumat' " . ($hariRow['hari'] == 'Jumat' ? 'selected' : '') . ">Jumat</option>
                                      <option value='Sabtu' " . ($hariRow['hari'] == 'Sabtu' ? 'selected' : '') . ">Sabtu</option>
                                      <option value='Minggu' " . ($hariRow['hari'] == 'Minggu' ? 'selected' : '') . ">Minggu</option>
                                  </select>
                              </div>

                              <div class='col-md-3'>
                                <select class='form-control' name='ruangan[]'>
                                  <option value='0'>- Pilih Ruangan -</option>";
    $ruangan = mysql_query("SELECT * FROM rb_ruangan a JOIN rb_gedung b ON a.kode_gedung=b.kode_gedung");
    while ($a = mysql_fetch_array($ruangan)) {
      $selected = ($a['kode_ruangan'] == $hariRow['kode_ruangan']) ? "selected" : "";
      echo "<option value='$a[kode_ruangan]' $selected>$a[nama_gedung] - $a[nama_ruangan]</option>";
    }
    echo "
                                </select>
                              </div>

                              <div class='col-md-1 d-flex align-items-end'>
                                  <span style='cursor: pointer; color: red;' onclick='removeRow(this)'>
                                      &#10005;
                                  </span>
                              </div>
                          </div>";
  }

  echo "</div>
                  <br>
                  <button type='button' class='btn btn-primary mb-3' onclick='addRow()'>Tambah Hari dan Jam</button>
                  <br><br>

                    <tr><th scope='row'>Aktif</th>                <td>";
  if ($e[aktif] == 'Ya') {
    echo "<input type='radio' name='k' value='Ya' checked> Ya
                                                                             <input type='radio' name='k' value='Tidak'> Tidak";
  } else {
    echo "<input type='radio' name='k' value='Ya'> Ya
                                                                             <input type='radio' name='k' value='Tidak' checked> Tidak";
  }
  echo "</td></tr>
                  </tbody>
                  </table>
                </div>
              </div>
              <div class='box-footer'>
                    <button type='submit' name='update' class='btn btn-info'>Update</button>
                    <a href='index.php?view=jadwalpelajaran'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                    
                  </div>
              </form>
            </div>";
}
?>

<script>
  function addRow() {
    const container = document.getElementById('scheduleContainer');
    const row = document.createElement('div');
    row.classList.add('row', 'mb-3');
    row.innerHTML = `
    <div class="col-md-3">
      <input type="text" class="form-control" name="jam_mulai[]" placeholder="hh:ii:ss" value="<?php echo date('H:i:s') ?>">
    </div>
    <div class="col-md-3">
      <input type="text" class="form-control" name="jam_selesai[]" placeholder="hh:ii:ss" value="<?php echo date('H:i:s') ?>">
    </div>
    <div class="col-md-2">
      <select required class="form-control" name="hari[]">
        <option value="" selected>- Pilih Hari -</option>
        <option value="Senin">Senin</option>
        <option value="Selasa">Selasa</option>
        <option value="Rabu">Rabu</option>
        <option value="Kamis">Kamis</option>
        <option value="Jumat">Jumat</option>
        <option value="Sabtu">Sabtu</option>
        <option value="Minggu">Minggu</option>
      </select>
    </div>
    <div class="col-md-3">
      <select class="form-control" name="ruangan[]" required>
        <option value="0" selected>- Pilih Ruangan -</option>
        <?php
        $ruangan = mysql_query("SELECT * FROM rb_ruangan a JOIN rb_gedung b ON a.kode_gedung=b.kode_gedung");
        while ($a = mysql_fetch_array($ruangan)) {
          echo "<option value='$a[kode_ruangan]'>$a[nama_gedung] - $a[nama_ruangan]</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-1 d-flex align-items-end">
      <span style="cursor: pointer; color: red;" onclick="removeRow(this)">&#10005;</span>
    </div>
  `;
    container.appendChild(row);
  }

  function removeRow(button) {
    button.closest('.row').remove();
  }
</script>