<?php
if ($_GET['act'] == '') {

    if (isset($_POST['simpan'])) {
        $query = "SELECT * FROM rb_tahun_akademik 
          ORDER BY id_tahun_akademik DESC 
          LIMIT 1";

        $result = mysql_query($query) or die("MySQL Error: " . mysql_error());
        $data = mysql_fetch_assoc($result);

        // echo "Tahun Akademik Terbaru: " . $data['id_tahun_akademik'];

        if ($_POST['status'] == 'Update') {
            $query = "UPDATE rb_nilai_extrakulikuler 
                      SET kegiatan='$_POST[a]', deskripsi='$_POST[c]' 
                      WHERE id_nilai_extrakulikuler='$_POST[id]'";
            // echo "QUERY UPDATE: " . $query . "<br>"; // Debugging: cek query
            $result = mysql_query($query) or die("MySQL Error (Update): " . mysql_error());
        } else {
            $query = "INSERT INTO rb_nilai_extrakulikuler 
                      VALUES(NULL, '$data[id_tahun_akademik]', '$_POST[nisn]', '$_POST[kode_kelas]', '$_POST[a]', '$_POST[c]', '$_SESSION[id]', '" . date('Y-m-d H:i:s') . "')";
            // echo "QUERY INSERT: " . $query . "<br>"; // Debugging: cek query
            $result = mysql_query($query) or die("MySQL Error (Insert): " . mysql_error());
        }

        echo "<script>document.location='index.php?view=raport_ekskul_pembina#{$_POST['nisn']}';</script>";
    }


    if (isset($_GET['delete'])) {
        mysql_query("DELETE FROM rb_nilai_extrakulikuler WHERE id_nilai_extrakulikuler='$_GET[delete]'");
        echo "<script>document.location='index.php?view=raport_ekskul_pembina#$_GET[nisn]';</script>";
    }
    ?>
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Input Ekstrakulikuler Siswa</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <?php
                    $id_pembina = $_SESSION['id'];

                    $id_pembina = $_SESSION['id'];

                    $sql = "
                        SELECT a.*, b.nama_ekstrakulikuler
                        FROM rb_siswa a
                        INNER JOIN rb_anggota_ekstrakulikuler e ON a.nisn = e.nisn
                        INNER JOIN rb_pembina_ekstrakulikuler f ON e.id_ekstrakulikuler = f.id_ekstrakulikuler
                        INNER JOIN rb_ekstrakulikuler b ON e.id_ekstrakulikuler = b.id_ekstrakulikuler
                        WHERE f.nip_pembina = '$id_pembina'
                        AND status_siswa='Aktif'
                        ORDER BY a.nisn
                    ";

                    // echo "<pre>DEBUG SQL: $sql</pre>"; // 🟢 LIHAT query yang dijalankan
                    $tampil = mysql_query($sql) or die("<b>MYSQL ERROR:</b> " . mysql_error());



                    echo "<table id='example' class='table table-bordered table-striped'>
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kegiatan Ekstrakulikuler</th>
                        <th>Deskripsi</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>";

                    $no = 1;
                    while ($r = mysql_fetch_array($tampil)) {
                        // var_dump($r);
                        // exit;
                        $e = array();
                        if (isset($_GET['edit']) && $_GET['edit'] == $r['nisn']) {
                            $e_result = mysql_query("SELECT * FROM rb_nilai_extrakulikuler WHERE nisn='$r[nisn]'");
                            if ($e_result)
                                $e = mysql_fetch_array($e_result);
                            $name = 'Update';
                        } else {
                            $name = 'Simpan';
                        }

                        $kegiatan = isset($e['kegiatan']) ? $e['kegiatan'] : '';
                        $deskripsi = isset($e['deskripsi']) ? $e['deskripsi'] : '';
                        $id_nilai = isset($e['id_nilai_extrakulikuler']) ? $e['id_nilai_extrakulikuler'] : '';

                        echo "<form action='index.php?view=raport_ekskul_pembina' method='POST'>
                        <tr>
                          <td>$no</td>
                          <td>$r[nisn]</td>
                          <td id='$r[nisn]'>$r[nama]</td>
                          <input type='hidden' name='nisn' value='$r[nisn]'>
                          <input type='hidden' name='kode_kelas' value='$r[kode_kelas]'>
                          <input type='hidden' name='id' value='$id_nilai'>
                          <input type='hidden' name='status' value='$name'>
                          <input type='hidden' name='a' class='form-control' placeholder='Tuliskan Kegiatan...' value='$r[nama_ekstrakulikuler]'>
                          <td><input type='text' name='a' class='form-control' placeholder='Tuliskan Kegiatan...' value='$r[nama_ekstrakulikuler]' disabled></td>
                          <td><input type='text' name='c' class='form-control' placeholder='Tuliskan Deskripsi...' value='$deskripsi'></td>
                          <td align='center'><input type='submit' name='simpan' class='btn btn-xs btn-primary' value='$name'></td>
                        </tr>
                        </form>";

                        // Ambil data tahun akademik yang paling tinggi
                        $tahun_akademik_aktif = mysql_query("SELECT * FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1");
                        $ta = mysql_fetch_assoc($tahun_akademik_aktif);
                        $pe = mysql_query("SELECT * FROM rb_nilai_extrakulikuler WHERE nisn='$r[nisn]' AND id_tahun_akademik='{$ta['id_tahun_akademik']}'");
                        while ($n = mysql_fetch_array($pe)) {
                            echo "<tr>
                                      <td></td>
                                      <td></td>
                                      <td></td>
                                      <td>$n[kegiatan]</td>
                                      <td>$n[deskripsi]</td>
                                      <td align='center'>
                                        <a href='index.php?view=raport_ekskul_pembina&edit=$r[nisn]#{$r[nisn]}' class='btn btn-xs btn-success'><span class='glyphicon glyphicon-edit'></span></a>
                                        <a href='index.php?view=raport_ekskul_pembina&delete=$n[id_nilai_extrakulikuler]&nisn=$r[nisn]' class='btn btn-xs btn-danger' onclick=\"return confirm('Apa anda yakin untuk hapus Data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                                      </td>
                                  </tr>";
                        }
                        $no++;
                    }

                    echo "</tbody></table>";
                    ?>
                </div>
            </div>
        </div>
    </div>

    <style>
        .table-responsive {
            overflow-x: auto;
        }

        @media (min-width: 768px) {
            .table-responsive {
                overflow-x: visible;
            }
        }
    </style>
<?php } ?>