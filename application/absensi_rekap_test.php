<style>
  .table-responsive {
    overflow-x: auto;
  }

  @media (min-width: 768px) {
    .table-responsive {
      overflow-x: visible;
    }
  }

  @media print {
    .btn,
    .box-header,
    form {
      display: none;
    }

    @page {
      size: A4 landscape;
      margin: 0;
      margin-top: 4px;
    }

    .print-page {
      transform-origin: top center;
      width: 100%;
      margin: 0;
    }

    .table-responsive {
      width: 100%;
      overflow-x: visible;
    }

    table {
      width: 100%;
    }

    html,
    body {
      margin: 0;
      padding: 0;
    }
  }
</style>

<?php 
if ($_GET['act'] == '') { 
?>
  <!-- List Jadwal Pelajaran -->
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <h3 class="box-title">
          <?php 
          if (isset($_GET['kelas']) && isset($_GET['tahun'])) {
            echo "Rekap Absensi Siswa";
          } else {
            echo "Rekap Absensi Siswa Pada Tahun " . date('Y');
          } 
          ?>
        </h3>

        <form class="pull-right" style="margin-right:5px; margin-top:0px" action="" method="GET">
          <input type="hidden" name="view" value="rekapabsensiswa">

          <!-- Dropdown Tahun Akademik -->
          <select name="tahun" style="padding:4px" onchange="this.form.submit()">
            <option value="">- Pilih Tahun Akademik -</option>
            <?php
            $query_tahun = mysql_query("SELECT id_tahun_akademik, nama_tahun FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC");
            $tahun_terbaru = mysql_fetch_array(mysql_query("SELECT id_tahun_akademik FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1"));

            while ($row = mysql_fetch_array($query_tahun)) {
              $selected = "";
              if ($_GET['tahun'] == $row['id_tahun_akademik'] || (!isset($_GET['tahun']) && $row['id_tahun_akademik'] == $tahun_terbaru['id_tahun_akademik'])) {
                $selected = "selected";
              }
              echo "<option value='{$row['id_tahun_akademik']}' $selected>{$row['nama_tahun']}</option>";
            }
            ?>
          </select>

          <!-- Dropdown Kelas -->
          <select name="kelas" style="padding:4px" onchange="this.form.submit()">
            <option value="">- Pilih Kelas -</option>
            <?php
            $kelas = mysql_query("SELECT * FROM rb_kelas");
            while ($k = mysql_fetch_array($kelas)) {
              $selected = ($_GET['kelas'] == $k['kode_kelas']) ? "selected" : "";
              echo "<option value='{$k['kode_kelas']}' $selected>{$k['kode_kelas']} - {$k['nama_kelas']}</option>";
            }
            ?>
          </select>
        </form>
      </div><!-- /.box-header -->

      <div class="box-body">
        <div class="table-responsive">
          <table id="example" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style="width:20px">No</th>
                <th>Jadwal Pelajaran</th>
                <th>Kelas</th>
                <th>Guru</th>
                <th>Hari</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Ruangan</th>
                <th>Semester</th>
                <?php if ($_SESSION['level'] != 'kepala') { ?>
                  <th>Action</th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php
              if (isset($_GET['kelas']) && isset($_GET['tahun'])) {
                $tampil = mysql_query("
                  SELECT a.*, e.nama_kelas, b.namamatapelajaran, b.kode_pelajaran, b.kode_kurikulum, 
                         c.nama_guru, d.nama_ruangan 
                  FROM rb_jadwal_pelajaran a 
                  JOIN rb_mata_pelajaran b ON a.kode_pelajaran=b.kode_pelajaran
                  JOIN rb_guru c ON a.nip=c.nip 
                  JOIN rb_ruangan d ON a.kode_ruangan=d.kode_ruangan
                  JOIN rb_kelas e ON a.kode_kelas=e.kode_kelas 
                  WHERE a.kode_kelas='{$_GET['kelas']}' 
                    AND a.id_tahun_akademik='{$_GET['tahun']}' 
                    AND b.kode_kurikulum='{$kurikulum['kode_kurikulum']}'
                  ORDER BY a.hari DESC
                ");
              }

              $no = 1;
              while ($r = mysql_fetch_array($tampil)) {
                echo "<tr>
                        <td>$no</td>
                        <td>{$r['namamatapelajaran']}</td>
                        <td>{$r['nama_kelas']}</td>
                        <td>{$r['nama_guru']}</td>
                        <td>{$r['hari']}</td>
                        <td>{$r['jam_mulai']}</td>
                        <td>{$r['jam_selesai']}</td>
                        <td>{$r['nama_ruangan']}</td>
                        <td>{$r['id_tahun_akademik']}</td>";

                if ($_SESSION['level'] != 'kepala') {
                  echo "<td style='width:70px !important'>
                          <center>
                            <a class='btn btn-success btn-xs' title='Tampil List Absensi' 
                               href='index.php?view=rekapabsensiswa&act=tampilabsen&id={$r['kode_kelas']}&kd={$r['kode_pelajaran']}&jdwl={$r['kodejdwl']}&bulan=" . date('m') . "&tahun=" . date('Y') . "'>
                              <span class='glyphicon glyphicon-th'></span> Tampilkan
                            </a>
                          </center>
                        </td>";
                }

                echo "</tr>";
                $no++;
              }
              ?>
            </tbody>
          </table>
        </div>
      </div><!-- /.box-body -->

      <?php if ($_GET['kelas'] == '' && $_GET['tahun'] == '') { ?>
        <center style="padding:60px; color:red">
          Silahkan Memilih Tahun Akademik dan Kelas Terlebih dahulu...
        </center>
      <?php } ?>
    </div>
  </div>

<?php 
} elseif ($_GET['act'] == 'tampilabsen') { 
  // ambil kelas & mapel
  $d = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas WHERE kode_kelas='{$_GET['id']}'"));
  $m = mysql_fetch_array(mysql_query("SELECT * FROM rb_mata_pelajaran WHERE kode_pelajaran='{$_GET['kd']}'"));

  $filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
  $filterTahun = isset($_GET['tahun']) ? (strlen($_GET['tahun']) == 2 ? '20' . $_GET['tahun'] : $_GET['tahun']) : date('Y');
  $jumlahHari  = cal_days_in_month(CAL_GREGORIAN, $filterBulan, $filterTahun);
?>
  <!-- Rekap Absensi Siswa -->
  <div class="col-md-12 print-page">
    <div class="box box-info">
      <div class="box-header with-border">
        <h3 class="box-title">Rekap Data Absensi Kelas <strong><?= $d['nama_kelas'] ?></strong> Tahun <?= $filterTahun ?> Bulan <?= $filterBulan ?></h3>
      </div>
      <div class="box-body">
        <form method="GET" action="">
          <input type="hidden" name="view" value="rekapabsensiswa">
          <input type="hidden" name="act" value="tampilabsen">
          <input type="hidden" name="id" value="<?= $_GET['id'] ?>">
          <input type="hidden" name="kd" value="<?= $_GET['kd'] ?>">
          <input type="hidden" name="jdwl" value="<?= $_GET['jdwl'] ?>">

          <div class="form-group col-md-4">
            <label for="bulan">Pilih Bulan:</label>
            <select name="bulan" class="form-control">
              <?php 
              $bulanNama = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
                            '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
              foreach ($bulanNama as $val => $nama) {
                $sel = ($filterBulan == $val) ? "selected" : "";
                echo "<option value='$val' $sel>$nama</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group col-md-4">
            <label for="tahun">Pilih Tahun:</label>
            <input type="number" name="tahun" value="<?= $filterTahun ?>" class="form-control">
          </div>

          <div class="form-group col-md-4">
            <button type="submit" class="btn btn-primary" style="margin-top:25px;">Filter</button>
            <button type="button" class="btn btn-success" style="margin-top:25px;" onclick="window.print()">Print</button>
          </div>
        </form>

        <div class="col-md-12">
          <h4>Data Absensi Siswa Periode: <?= $filterBulan ?> - <?= $filterTahun ?></h4>
        </div>

        <div class="table-responsive">
          <table class="table table-condensed table-bordered table-striped table-hover">
            <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">NISN</th>
                <th rowspan="2">Nama Siswa</th>
                <th rowspan="2">JK</th>
                <th colspan="<?= $jumlahHari ?>">Tanggal</th>
                <th rowspan="2">H</th>
                <th rowspan="2">S</th>
                <th rowspan="2">I</th>
                <th rowspan="2">A</th>
              </tr>
              <tr>
                <?php for ($i=1;$i<=$jumlahHari;$i++) echo "<th>$i</th>"; ?>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $siswaQ = mysql_query("SELECT * FROM rb_siswa a JOIN rb_jenis_kelamin b ON a.id_jenis_kelamin=b.id_jenis_kelamin 
                                     WHERE a.kode_kelas='{$_GET['id']}' AND status_siswa='Aktif' ORDER BY a.id_siswa");
              while ($r = mysql_fetch_array($siswaQ)) {
                $jk = ($r['jenis_kelamin']=='Laki-laki') ? 'L' : (($r['jenis_kelamin']=='Perempuan') ? 'P' : '-');
                echo "<tr>
                        <td>$no</td>
                        <td>{$r['nisn']}</td>
                        <td>{$r['nama']}</td>
                        <td>$jk</td>";

                $totalH=$totalS=$totalI=$totalA=0;

                for ($i=1;$i<=$jumlahHari;$i++) {
                  $tanggal = $filterTahun . '-' . $filterBulan . '-' . str_pad($i,2,'0',STR_PAD_LEFT);
                  $absen   = mysql_fetch_array(mysql_query("SELECT kode_kehadiran FROM rb_absensi_siswa 
                                                           WHERE nisn='{$r['nisn']}' AND tanggal='$tanggal' AND kodejdwl='{$_GET['jdwl']}'"));
                  $status  = $absen ? $absen['kode_kehadiran'] : '-';

                  if ($status=='H') $totalH++;
                  elseif ($status=='S') $totalS++;
                  elseif ($status=='I') $totalI++;
                  elseif ($status=='A') $totalA++;

                  echo "<td align='center'>$status</td>";
                }

                echo "<td align='center'>$totalH</td>
                      <td align='center'>$totalS</td>
                      <td align='center'>$totalI</td>
                      <td align='center'>$totalA</td>
                    </tr>";
                $no++;
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php 
} elseif ($_GET['act'] == 'tampilabsen_pertemuan') { 
  $idGuru = mysql_real_escape_string($_SESSION['id']);
  $tampil = mysql_query("
    SELECT a.*, e.nama_kelas, b.namamatapelajaran, b.kode_pelajaran, c.nama_guru, d.nama_ruangan
    FROM rb_jadwal_pelajaran a
    JOIN rb_mata_pelajaran b ON a.kode_pelajaran=b.kode_pelajaran
    JOIN rb_guru c ON a.nip=c.nip
    JOIN rb_ruangan d ON a.kode_ruangan=d.kode_ruangan
    JOIN rb_kelas e ON a.kode_kelas=e.kode_kelas
    WHERE a.nip='$idGuru'
      AND a.id_tahun_akademik=(
        SELECT id_tahun_akademik FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1
      )
    ORDER BY a.hari DESC
  ");
?>
  <div class="box">
    <div class="box-body">
      <table id="example1" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelajaran</th>
            <th>Kelas</th>
            <th>Guru</th>
            <th>Hari</th>
            <th>Tanggal</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Ruangan</th>
            <th>Semester</th>
            <th>Pertemuan</th>
            <th></th>
            <?php if ($_SESSION['level'] != 'kepala') { ?>
              <th style="width:70px">Action</th>
            <?php } ?>
          </tr>
        </thead>
        <tbody>
          <?php
          if (!$tampil) {
            die('Query Error: ' . mysql_error());
          }
          $no=1;
          while ($r = mysql_fetch_array($tampil)) {
            echo "<tr>
                    <td>$no</td>
                    <td>{$r['namamatapelajaran']}</td>
                    <td>{$r['nama_kelas']}</td>
                    <td>{$r['nama_guru']}</td>
                    <td>{$r['hari']}</td>
                    <td>{$r['tanggal']}</td>
                    <td>{$r['jam_mulai']}</td>
                    <td>{$r['jam_selesai']}</td>
                    <td>{$r['nama_ruangan']}</td>
                    <td>{$r['id_tahun_akademik']}</td>
                    <td>{$r['pertemuan']}</td>
                    <td></td>";
            if ($_SESSION['level'] != 'kepala') {
              echo "<td><a href='#' class='btn btn-danger btn-xs'>Hapus</a></td>";
            }
            echo "</tr>";
            $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
<?php 
} 
?>
