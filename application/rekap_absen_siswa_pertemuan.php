<div class="box">
    <div class="box-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                    <tr>
                        <th style='width:20px'>No</th>
                        <th>Hari</th>
                        <th style='width:90px'>Tanggal</th>
                        <th style='width:90px'>Dari Jam Ke</th>
                        <th style='width:70px'>Sampai Jam Ke</th>
                        <th style='width:200px' align=center>Guru</th>
                        <th style='width:220px'>Tujuan Pembelajaran</th>
                        <th style='width:70px'>Pertemuan</th>
                        <th style='width:220px'>Materi</th>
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
                $tahun = mysql_real_escape_string($_GET['tahun']);

                $sql = "
                SELECT jl.*, g.nama_guru 
                      FROM rb_journal_list jl 
                      LEFT JOIN rb_guru g ON jl.users = g.nip 
                      WHERE jl.kodejdwl='$_GET[id]' 
                      ORDER BY jl.id_journal DESC
            ";
                $tampil = mysql_query($sql);

                if (!$tampil) {
                    die('Query Error : ' . mysql_error());
                }

                $no = 1;
                if (mysql_num_rows($tampil) == 0) {
                    // Cek jika tidak ada data
                    echo "<tr><td colspan='9' style='text-align:center;'>Tidak ada data</td></tr>";
                } else {

                    while ($r = mysql_fetch_array($tampil)) {
                        // $tahun_akademik = mysql_fetch_array("SELECT * FROM rb_absensi_siswa WHERE kodejdwl = '$_GET[id]' AND tanggal = '$r[tanggal]'");
                        // var_dump($tahun_akademik);
                
                        // echo "SELECT * FROM rb_absensi_siswa WHERE kodejdwl = '$_GET[id]' AND tanggal = '$r[tanggal]'";
                        // var_dump($r);
                        // Periksa apakah data ini adalah data utama
                        $Pertemuan = 1;
                        if ($r['id_parent_journal'] == NULL || $r['id_parent_journal'] == '') {
                            echo "<tr>
                        <td>{$no}</td>
                        <td>{$r['hari']}</td>
                        <td>" . tgl_indo($r['tanggal']) . "</td>
                        <td align='center'>{$r['jam_ke']}</td>
                        <td align='center'>{$r['sampai_jam_ke']}</td>
                        <td align='center'>" . (!empty($r['pengganti']) ? $r['pengganti'] : $r['nama_guru']) . "</td>
                        <td>{$r['tujuan_pembelajaran']}</td>
                        <td>{$Pertemuan}</td>
                        <td>{$r['materi']}</td>";

                            // echo " DELETE FROM rb_absensi_siswa WHERE kodejdwl='$_GET[id]' AND tanggal='$r[tanggal]' AND id_tahun_akademik='$r[id_tahun_akademik]'";
                

                            if ($_SESSION['level'] != 'kepala') {
                                // $buttonDisabled = ($r['tanggal'] > $today) ? 'disabled' : '';
                                // $absenLink = ($r['tanggal'] > $today) ? '#' : "index.php?view=absensiswa&act=tampilabsen&id=$d[kode_kelas]&kd=$d[kode_pelajaran]&idjr=$_GET[id]&tgl={$r['tanggal']}&jam={$r['jam_ke']}&id_journal={$r['id_journal']}";
                                $absenLink = "index.php?view=absensiswa&act=tampilabsen&id=$d[kode_kelas]&kd=$d[kode_pelajaran]&idjr=$_GET[id]&tgl={$r['tanggal']}&jam={$r['jam_ke']}&id_journal={$r['id_journal']}&tahun={$_GET['tahun']}";
                                echo "<td style='width: 200px; !important'><center>
                                <a class='btn btn-success btn-xs' title='Absen' href='$absenLink' ><span class='glyphicon glyphicon-edit'>Absen</span></a>
                                <a class='btn btn-success btn-xs' title='Edit Data' href='index.php?view=journalguru&act=edit&id={$r['id_journal']}&jdwl=$_GET[id]'><span class='glyphicon glyphicon-edit'>Edit</span></a>
                                <a class='btn btn-danger btn-xs' title='Delete Data' href='index.php?view=journalguru&act=lihat&hapus={$r['id_journal']}&id={$_GET['id']}&tahun={$_GET['tahun']}&tgl={$r['tanggal']}' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");'>
                                <span class='glyphicon glyphicon-remove'>Hapus</span>
                            </a>
                            </center></td>";
                            }
                            echo "</tr>";

                            // Cari sub-data untuk data utama ini
                            $tampilSub = mysql_query("SELECT jl.*, g.nama_guru FROM rb_journal_list jl LEFT JOIN rb_guru g ON jl.users = g.nip WHERE id_parent_journal = '{$r['id_journal']}'");
                            $subPertemuan = 2; // Mulai dari pertemuan ke-2 untuk sub-data
                            while ($sub = mysql_fetch_array($tampilSub)) {
                                echo "<tr style='background-color: #f9f9f9;'>
                            <td></td>
                            <td >{$sub['hari']}</td>
                            <td >" . tgl_indo($sub['tanggal']) . "</td>
                            <td align='center'>{$sub['jam_ke']}</td>
                            <td align='center'>{$sub['sampai_jam_ke']}</td>
                            <td align='center'>" . (!empty($sub['pengganti']) ? $sub['pengganti'] : $sub['nama_guru']) . "</td>
                            <td> {$sub['tujuan_pembelajaran']} </td>
                            <td> {$subPertemuan} </td>
                            <td>{$sub['materi']}</td>";
                                $subPertemuan++; // Increment untuk sub-data
                
                                if ($_SESSION['level'] != 'kepala') {
                                    // $buttonDisabledSub = ($sub['tanggal'] > $today) ? 'disabled' : '';
                                    // $absenLinkSub = ($sub['tanggal'] > $today) ? '#' : "index.php?view=absensiswa&act=tampilabsen&id=$d[kode_kelas]&kd=$d[kode_pelajaran]&idjr=$_GET[id]&tgl={$sub['tanggal']}&jam={$sub['jam_ke']}&id_journal={$sub['id_journal']}";
                
                                    echo "<td style='width: 200px; !important'><center>
                                    <a class='btn btn-success btn-xs' title='Absen' href='index.php?view=absensiswa&act=tampilabsen&id=$d[kode_kelas]&kd=$d[kode_pelajaran]&idjr=$_GET[id]&tgl={$sub['tanggal']}&jam={$sub['jam_ke']}&id_journal={$sub['id_journal']}&tahun={$_GET['tahun']}'><span class='glyphicon glyphicon-edit'>Absen</span></a>
                                    <a class='btn btn-success btn-xs' title='Edit Data' href='index.php?view=journalguru&act=edit&id={$sub['id_journal']}&jdwl=$_GET[id]'><span class='glyphicon glyphicon-edit'>Edit</span></a>
                                    <a class='btn btn-danger btn-xs' title='Delete Data' href='index.php?view=journalguru&act=lihat&hapus={$sub['id_journal']}&id={$_GET['id']}' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");'>
                                    <span class='glyphicon glyphicon-remove'>Hapus</span>
                                </a>
                                </center></td>";
                                }
                                echo "</tr>";
                            }
                            $no++; // Nomor bertambah hanya untuk data utama
                        }
                    }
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