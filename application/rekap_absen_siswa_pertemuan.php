<div class="box">
    <div class="box-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style='width:20px'>No</th>
                    <!-- <th>Kode Pelajaran</th> -->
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
                $idGuru = mysql_real_escape_string($_SESSION['id']);

                $tampil = mysql_query("SELECT a.*, e.nama_kelas, b.namamatapelajaran, b.kode_pelajaran, c.nama_guru, d.nama_ruangan FROM rb_jadwal_pelajaran a 
                                              JOIN rb_mata_pelajaran b ON a.kode_pelajaran=b.kode_pelajaran
                                                JOIN rb_guru c ON a.nip=c.nip 
                                                  JOIN rb_ruangan d ON a.kode_ruangan=d.kode_ruangan
                                                    JOIN rb_kelas e ON a.kode_kelas=e.kode_kelas 
                                                    where a.nip='$idGuru' AND a.id_tahun_akademik='$_GET[tahun]' ORDER BY a.hari DESC");

                // cek apakah query jalan
                if (!$tampil) {
                    die('Query Error : ' . mysql_error());
                }

                $r = mysql_fetch_array($tampil);
                echo "SELECT a.*, e.nama_kelas, b.namamatapelajaran, b.kode_pelajaran, c.nama_guru, d.nama_ruangan FROM rb_jadwal_pelajaran a 
                                              JOIN rb_mata_pelajaran b ON a.kode_pelajaran=b.kode_pelajaran
                                                JOIN rb_guru c ON a.nip=c.nip 
                                                  JOIN rb_ruangan d ON a.kode_ruangan=d.kode_ruangan
                                                    JOIN rb_kelas e ON a.kode_kelas=e.kode_kelas 
                                                    where a.nip='$idGuru' AND a.id_tahun_akademik='$_GET[tahun]' ORDER BY a.hari DESC";
                var_dump($r);   // 🟢 akan menampilkan array lengkap kolom
                exit;

                if (isset($_GET['hapus'])) {
                    mysql_query("DELETE FROM hari_libur_nasional WHERE id='{$_GET['hapus']}'");
                    echo "<script>document.location='index.php?view=hari_libur_nasional';</script>";
                }
                echo "</tbody>
                </table>
                </div>
                </div>";
                ?>