<section class="sidebar">
  <!-- Sidebar user panel -->
  <div class="user-panel">
    <div class="pull-left image">
      <img src="<?php

                use Dom\Mysql;

                echo $foto; ?>" class="img-circle" alt="User Image">
    </div>
    <div class="pull-left info">
      <p><?php echo $nama; ?></p>
      <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
    </div>
  </div>

  <!-- sidebar menu: : style can be found in sidebar.less -->
  <ul class="sidebar-menu">
    <li class="header" style='color:#fff; text-transform:uppercase; border-bottom:2px solid #00c0ef'>MENU
      <?php echo $level; ?>
    </li>
    <li><a href="index.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
    <?php
    $nisn = $_SESSION['id'];
    $isPkl = mysql_query("SELECT * FROM rb_anggota_kelompok_pkl akl WHERE akl.nisn = '$nisn'");

    if (mysql_num_rows($isPkl) > 0) {
      echo "<li><a href='https://pkl.smki-diponegoro.com/siswa/login'><i class='fa fa-dashboard'></i> <span>Halaman PKL</span></a></li>";
    }
    ?>

    <li><a href='https://bk.smki-diponegoro.com/siswa/login'><i class='fa fa-user'></i> <span>Halaman BK</span></a></li>


    <!-- <li><a href="index.php?view=penilaiandirisiswa"><i class="fa fa-list"></i> <span>Penilaian Diri</span></a></li>
    <li><a href="index.php?view=penilaiantemansiswa"><i class="fa fa-list"></i> <span>Penilaian Teman</span></a></li> -->
    <li><a href="index.php?view=bahantugas&act=listbahantugassiswa"><i class="fa fa-file"></i><span>Bahan dan
          Tugas</span></a></li>
    <li><a href="index.php?view=soal&act=detailsiswa"><i class="fa fa-list-alt" aria-hidden="true"></i><span>Quiz &
          Ujian</span></a></li>
    <!-- <li><a href="index.php?view=soal&act=detailsiswa"><i class="fa fa-users"></i><span>Quiz/Ujian Online</span></a></li> -->
    <!-- <li><a href="index.php?view=forum&act=detailsiswa"><i class="fa fa-th-list"></i> <span>Forum Diskusi</span></a></li> -->
    <!-- <li><a href=""><i class="fa fa-star"></i> <span>Rating</span></a></li> -->
    <li
      class="treeview <?= ($_GET['view'] == 'sumatifharian' || $_GET['view'] == 'raportuts' || $_GET['view'] == 'raport') ? 'active' : '' ?>">
      <a href="#"><i class="fa fa-calendar"></i> <span>Laporan Nilai Siswa</span><i
          class="fa fa-angle-left pull-right"></i></a>
      <ul class="treeview-menu">
        <li class="<?= ($_GET['view'] == 'sumatifharian') ? 'active' : '' ?>"><a href="index.php?view=sumatifharian"><i
              class="fa fa-circle-o"></i> Sumatif Harian</a></li>
        <li class="<?= ($_GET['view'] == 'raportuts' && $_GET['act'] == 'detailsiswa') ? 'active' : '' ?>"><a
            href="index.php?view=raportuts&act=detailsiswa"><i class="fa fa-circle-o"></i> Sumatif Tengah Semester</a>
        </li>
        <li class="<?= ($_GET['view'] == 'raport' && $_GET['act'] == 'detailsiswa') ? 'active' : '' ?>"><a
            href="index.php?view=raport&act=detailsiswa"><i class="fa fa-circle-o"></i> Sumatif Akhir Semester</a></li>

        <li class="transkrip-nilai <?= ($_GET['view'] == 'raport' && $_GET['act'] == 'detailsiswa') ? 'active' : '' ?>">
          <a href="/application/raport/raport_arsip_cetak.php?id=<?= $_SESSION['id'] ?>">
            <i class="fa fa-circle-o"></i> Cetak Transkrip Nilai
          </a>
        </li>

      </ul>
    </li>
    <li class="<?= ($_GET['view'] == 'dokumentasisiswa') ? 'active' : '' ?>"><a
        href="index.php?view=dokumentasisiswa"><i class="fa fa-book"></i> <span>Documentation</span></a></li>

  </ul>
</section>


<script>
  let transkripNilai = document.querySelector('#transkrip-nilai');

  transkripNilai.addEventListener('click', (e) => {
    e.preventDefault(); // optional: cegah pindah halaman
    console.log('Menu Transkrip Nilai diklik');
    // bisa jalankan aksi lain di sini
  });
</script>