<?php if ($_GET['act'] == '') { ?>
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Kelompok PKL</h3>
                <?php if ($_SESSION['level'] != 'kepala') { ?>
                    <a class='pull-right btn btn-primary btn-sm' href='index.php?view=master_kelompok_pkl&act=tambah'>Tambahkan
                        Data</a>
                <?php } ?>
            </div><!-- /.box-header -->

            <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style='width:40px'>No</th>
                            <th>Kode Kelas</th>
                            <th>Jurusan</th>
                            <th>Tempat PKL</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Instruktur</th>
                            <th>Guru Pembimbing</th>
                            <?php if ($_SESSION['level'] != 'kepala') { ?>
                                <th style='width:70px'>Action</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $tampil = mysql_query("SELECT k.*, 
                                            j.nama_jurusan, 
                                            g.nama_guru,
                                            c.nama_kelas 
                                    FROM rb_kelompok_pkl k
                                    LEFT JOIN rb_jurusan j ON k.id_jurusan=j.kode_jurusan
                                    LEFT JOIN rb_guru g ON k.nip_guru_pembimbing=g.nip
                                    LEFT JOIN rb_kelas c ON k.kode_kelas=c.kode_kelas
                                    ORDER BY k.id_kelompok_pkl DESC");
                        $no = 1;
                        while ($r = mysql_fetch_array($tampil)) {
                            echo "<tr>
                        <td>$no</td>
                        <td>" . $r['nama_kelas'] . "</td>
                        <td>" . $r['nama_jurusan'] . "</td>
                        <td>" . $r['tempat_pkl'] . "</td>
                        <td>" . $r['mulai_pkl'] . "</td>
                        <td>" . $r['selesai_pkl'] . "</td>
                        <td>" . $r['nama_instruktur_pkl'] . "</td>
                        <td>" . $r['nama_guru'] . "</td>";
                            if ($_SESSION['level'] != 'kepala') {
                                echo "<td><center>
                            <a class='btn btn-success btn-xs' title='Edit Data' href='index.php?view=master_kelompok_pkl&act=edit&id=" . $r['id_kelompok_pkl'] . "'><span class='glyphicon glyphicon-edit'></span></a>
                            <a class='btn btn-danger btn-xs' title='Delete Data' href='index.php?view=master_kelompok_pkl&hapus=" . $r['id_kelompok_pkl'] . "' onclick=\"return confirm('Yakin ingin menghapus data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                        </center></td>";
                            }
                            echo "</tr>";
                            $no++;
                        }

                        if (isset($_GET['hapus'])) {
                            mysql_query("DELETE FROM rb_kelompok_pkl WHERE id_kelompok_pkl='" . $_GET['hapus'] . "'");
                            echo "<script>document.location='index.php?view=master_kelompok_pkl';</script>";
                        }
                        ?>
                    </tbody>
                </table>
            </div><!-- /.box-body -->
        </div><!-- /.box -->
    </div>

    <?php
} elseif ($_GET['act'] == 'edit') {
    if (isset($_POST['update'])) {
        mysql_query("UPDATE rb_kelompok_pkl SET 
                            kode_kelas='" . $_POST['kode_kelas'] . "',
                            id_jurusan='" . $_POST['id_jurusan'] . "',
                            tempat_pkl='" . $_POST['tempat_pkl'] . "',
                            mulai_pkl='" . $_POST['mulai_pkl'] . "',
                            selesai_pkl='" . $_POST['selesai_pkl'] . "',
                            nama_instruktur_pkl='" . $_POST['nama_instruktur_pkl'] . "',
                            nip_guru_pembimbing='" . $_POST['nip_guru_pembimbing'] . "'
                        WHERE id_kelompok_pkl='" . $_POST['id'] . "'")
            or die(mysql_error());

        echo "<script>document.location='index.php?view=master_kelompok_pkl';</script>";
    }

    $edit = mysql_query("SELECT * FROM rb_kelompok_pkl WHERE id_kelompok_pkl='" . $_GET['id'] . "'");
    $s = mysql_fetch_array($edit);

    echo "<div class='col-md-12'>
                <div class='box box-info'>
                    <div class='box-header with-border'>
                    <h3 class='box-title'>Edit Data Kelompok PKL</h3>
                    </div>
                <div class='box-body'>
                <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                    <div class='col-md-12'>
                    <table class='table table-condensed table-bordered'>
                    <tbody>
                        <input type='hidden' name='id' value='" . $s['id_kelompok_pkl'] . "'>

                        <!-- Dropdown Kelas -->
                        <tr><th width='150px'>Kode Kelas</th>
                            <td>
                            <select class='form-control' name='kode_kelas' required>";
    $kelas = mysql_query("SELECT * FROM rb_kelas WHERE LOWER(nama_kelas) LIKE 'xii%'");
    while ($k = mysql_fetch_array($kelas)) {
        $selected = ($s['kode_kelas'] == $k['kode_kelas']) ? 'selected' : '';
        echo "<option value='" . $k['kode_kelas'] . "' $selected>" . $k['nama_kelas'] . "</option>";
    }
    echo "  </select>
                            </td>
                        </tr>

                        <!-- Dropdown Jurusan -->
                        <tr><th>Jurusan</th>
                            <td>
                            <select class='form-control' name='id_jurusan' required>";
    $jurusan = mysql_query("SELECT * FROM rb_jurusan");
    while ($j = mysql_fetch_array($jurusan)) {
        $selected = ($s['id_jurusan'] == $j['kode_jurusan']) ? 'selected' : '';
        echo "<option value='" . $j['kode_jurusan'] . "' $selected>" . $j['nama_jurusan'] . "</option>";
    }
    echo "  </select>
                            </td>
                        </tr>

                        <tr>
  <th>Tempat PKL</th>
  <td>
    <select class='form-control' name='tempat_pkl' required>
      <option value='' disabled selected>-- Pilih Perusahaan --</option>
      <?php
        $industri = mysql_query('SELECT * FROM industri_mitra ORDER BY nama_perusahaan ASC');
        while($i = mysql_fetch_array($industri)){
          // Cek jika edit data, otomatis pilih yang sesuai
          $selected = ($i[id_industri_mitra] == $s[tempat_pkl]) ? 'selected' : '';
          echo '<option value=''.$i[id_industri_mitra].'' $selected>'.$i[nama_perusahaan].'</option
}
</select>
</td>
</tr>

<tr>
    <th>Mulai PKL</th>
    <td><input type='date' class='form-control' name='mulai_pkl' value='" . $s[' mulai_pkl'] . "' required></td>
</tr>
<tr>
    <th>Selesai PKL</th>
    <td><input type='date' class='form-control' name='selesai_pkl' value='" . $s[' selesai_pkl'] . "' required></td>
</tr>

<tr>
    <th>Nama Instruktur</th>
    <td><input type='text' class='form-control' name='nama_instruktur_pkl' value='" . $s[' nama_instruktur_pkl'] . "'
            required></td>
</tr>

<!-- Dropdown Guru Pembimbing -->
<tr>
    <th>NIP Guru Pembimbing</th>
    <td>
        <select class='form-control' name='nip_guru_pembimbing' required>";
    $guru = mysql_query("SELECT * FROM rb_guru");
    while ($g = mysql_fetch_array($guru)) {
        $selected = ($s['nip_guru_pembimbing'] == $g['nip']) ? 'selected' : '';
        echo "<option value='" . $g[' nip'] . "' $selected>" . $g['nama_guru'] . " (" . $g['nip'] . ")</option>";
    }
    echo " </select>
    </td>
</tr>
</tbody>
</table>
</div>
</div>
<div class='box-footer'>
    <button type='submit' name='update' class='btn btn-info'>Update</button>
    <a href='index.php?view=master_kelompok_pkl'><button type='button'
            class='btn btn-default pull-right'>Cancel</button></a>
</div>
</form>
</div>";

} elseif ($_GET['act'] == 'tambah') {

    if (isset($_POST['tambah'])) {
        mysql_query("INSERT INTO rb_kelompok_pkl
(kode_kelas, id_jurusan, tempat_pkl, mulai_pkl, selesai_pkl, nama_instruktur_pkl, nip_guru_pembimbing)
VALUES
('" . $_POST['kode_kelas'] . "',
'" . $_POST['id_jurusan'] . "',
'" . $_POST['tempat_pkl'] . "',
'" . $_POST['mulai_pkl'] . "',
'" . $_POST['selesai_pkl'] . "',
'" . $_POST['nama_instruktur_pkl'] . "',
'" . $_POST['nip_guru_pembimbing'] . "')")
            or die(mysql_error());

        echo "
<script>document.location = 'index.php?view=master_kelompok_pkl';</script>";
    }


    echo "<div class='col-md-12'>
    <div class='box box-info'>
        <div class='box-header with-border'>
            <h3 class='box-title'>Tambah Data Kelompok PKL</h3>
        </div>
        <div class='box-body'>
            <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                <div class='col-md-12'>
                    <table class='table table-condensed table-bordered'>
                        <tbody>
                            <tr>
                                <th width='150px'>Kode Kelas</th>
                                <td>
                                    <select class='form-control' name='kode_kelas' required>
                                        <option value='' disabled selected>-- Pilih Kelas --</option>";
    $kelas = mysql_query("SELECT * FROM rb_kelas WHERE LOWER(nama_kelas) LIKE
                                        'xii%'");
    while ($k = mysql_fetch_array($kelas)) {
        echo "<option value='" . $k[' kode_kelas'] . "'>" . $k['nama_kelas'] . "</option>";
    }
    echo "
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <th>Jurusan</th>
                                <td>
                                    <select class='form-control' name='id_jurusan' required>
                                        <option value='' disabled selected>-- Pilih Jurusan --</option>";
    $jurusan = mysql_query("SELECT * FROM rb_jurusan");
    while ($j = mysql_fetch_array($jurusan)) {
        echo "<option value='" . $j[' kode_jurusan'] . "'>" . $j['nama_jurusan'] . "</option>";
    }
    echo "
                                    </select>
                                </td>
                            </tr>

                             <tr>
                                <th>Tempat PKL</th>
                                <td>
                                    <select class='form-control' name='tempat_pkl' required>
                                    <option value='' disabled selected>-- Pilih Perusahaan --</option>
                                    <?php
                                        $industri = mysql_query('SELECT * FROM industri_mitra ORDER BY nama_perusahaan ASC');
                                        while($i = mysql_fetch_array($industri)){
                                        // Cek jika edit data, otomatis pilih yang sesuai
                                        $selected = ($i[id_industri_mitra] == $s[tempat_pkl]) ? 'selected' : '';
                                        echo '<option value=''.$i[id_industri_mitra].'' $selected>'.$i[nama_perusahaan].'</option
                                }
                                </select>
                                </td>
                                </tr>

                            <tr>
                                <th>Mulai PKL</th>
                                <td><input type='date' class='form-control' name='mulai_pkl' required></td>
                            </tr>
                            <tr>
                                <th>Selesai PKL</th>
                                <td><input type='date' class='form-control' name='selesai_pkl' required></td>
                            </tr>

                            <tr>
                                <th>Nama Instruktur</th>
                                <td><input type='text' class='form-control' name='nama_instruktur_pkl' required></td>
                            </tr>

                            <tr>
                                <th>NIP Guru Pembimbing</th>
                                <td>
                                    <select class='form-control' name='nip_guru_pembimbing' required>
                                        <option value='' disabled selected>-- Pilih Guru Pembimbing --</option>";
    $guru = mysql_query("SELECT * FROM rb_guru");
    while ($g = mysql_fetch_array($guru)) {
        echo "<option value='" . $g[' nip'] . "'>" . $g['nama_guru'] . " (" . $g['nip'] . ")
                                        </option>";
    }
    echo "
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
        </div>
        <div class='box-footer'>
            <button type='submit' name='tambah' class='btn btn-info'>Tambahkan</button>
            <a href='index.php?view=master_kelompok_pkl'>
                <button type='button' class='btn btn-default pull-right'>Cancel</button>
            </a>
        </div>
        </form>
    </div>
</div>";
}
?>