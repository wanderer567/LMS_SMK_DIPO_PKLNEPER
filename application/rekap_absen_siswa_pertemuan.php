<div class="box">
    <div class="box-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style='width:20px'>No</th>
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
            // 🔹 Pastikan session sudah dimulai
            $idGuru = mysql_real_escape_string($_SESSION['id']);
            $tahun  = mysql_real_escape_string($_GET['tahun']);

            $sql = "
                SELECT a.*,
                       e.nama_kelas,
                       b.namamatapelajaran,
                       b.kode_pelajaran,
                       c.nama_guru,
                       d.nama_ruangan
                FROM rb_jadwal_pelajaran a
                LEFT JOIN rb_mata_pelajaran b ON a.kode_pelajaran = b.kode_pelajaran
                LEFT JOIN rb_guru c           ON a.nip           = c.nip
                LEFT JOIN rb_ruangan d        ON a.kode_ruangan  = d.kode_ruangan
                LEFT JOIN rb_kelas e          ON a.kode_kelas    = e.kode_kelas
                WHERE a.nip = '$idGuru'
                  AND a.id_tahun_akademik = '$tahun'
                ORDER BY a.hari DESC
            ";
            $tampil = mysql_query($sql);

            if (!$tampil) {
                die('Query Error : ' . mysql_error());
            }

            $no = 1;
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
                    echo "<td>
                            <center>
                                <a class='btn btn-success btn-xs'
                                   title='Lihat Journal'
                                   href='index.php?view=rekapabsensiswa&act=lihat_absen&id={$r['kodejdwl']}'>
                                   <span class='glyphicon glyphicon-search'></span> Lihat Journal
                                </a>
                            </center>
                          </td>";
                }
                echo "</tr>";
                $no++;
            }

            // 🔹 Hapus data bila ada GET hapus
            if (isset($_GET['hapus'])) {
                $hapusId = mysql_real_escape_string($_GET['hapus']);
                mysql_query("DELETE FROM hari_libur_nasional WHERE id='$hapusId'");
                echo "<script>document.location='index.php?view=hari_libur_nasional';</script>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
