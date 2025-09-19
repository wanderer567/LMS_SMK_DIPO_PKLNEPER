<?php if ($_GET['act'] == '') { ?>
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Data Ekstrakulikuler</h3>
                <?php if ($_SESSION['level'] != 'kepala') { ?>
                    <a class='pull-right btn btn-primary btn-sm'
                        href='index.php?view=master_ekstrakulikuler&act=tambah'>Tambahkan Data</a>
                <?php } ?>
            </div><!-- /.box-header -->

            <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style='width:40px'>No</th>
                            <th>Nama Ekstrakulikuler</th>
                            <th>Keterangan</th>
                            <th>Dibuat Pada</th>
                            <?php if ($_SESSION['level'] != 'kepala') { ?>
                                <th style='width:70px'>Action</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Join ke master untuk ambil nama ekskul
                        $tampil = mysql_query("SELECT e.*, m.nama_ekstrakulikuler AS nama_master
                                               FROM rb_ekstrakulikuler e
                                               LEFT JOIN rb_ekstrakulikuler_master m
                                                    ON e.id_ekstrakulikuler_master = m.id_ekstrakulikuler
                                               ORDER BY e.id DESC");
                        $no = 1;
                        while ($r = mysql_fetch_array($tampil)) {
                            echo "<tr>
                                    <td>$no</td>
                                    <td>$r[nama_master]</td>
                                    <td>$r[keterangan]</td>
                                    <td>$r[created_at]</td>";
                            if ($_SESSION['level'] != 'kepala') {
                                echo "<td><center>
                                    <a class='btn btn-success btn-xs' title='Edit Data' href='index.php?view=master_ekstrakulikuler&act=edit&id=$r[id]'><span class='glyphicon glyphicon-edit'></span></a>
                                    <a class='btn btn-danger btn-xs' title='Delete Data' href='index.php?view=master_ekstrakulikuler&hapus=$r[id]' onclick=\"return confirm('Yakin ingin menghapus data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                                </center></td>";
                            }
                            echo "</tr>";
                            $no++;
                        }

                        if (isset($_GET['hapus'])) {
                            mysql_query("DELETE FROM rb_ekstrakulikuler WHERE id='$_GET[hapus]'") or die(mysql_error());
                            echo "<script>document.location='index.php?view=master_ekstrakulikuler';</script>";
                        }
                        ?>
                    </tbody>
                </table>
            </div><!-- /.box-body -->
        </div><!-- /.box -->
    </div>

    <?php
        // ================= EDIT =================
    } elseif ($_GET['act'] == 'edit') {
        if (isset($_POST['update'])) {
            mysql_query("UPDATE rb_ekstrakulikuler SET 
                        id_ekstrakulikuler_master='$_POST[id_ekstrakulikuler]',
                        keterangan='$_POST[keterangan]'
                     WHERE id='$_POST[id]'") or die(mysql_error());
            echo "<script>document.location='index.php?view=master_ekstrakulikuler';</script>";
        }

        $edit = mysql_query("SELECT * FROM rb_ekstrakulikuler WHERE id='$_GET[id]'");
        $s = mysql_fetch_array($edit);

        echo "<div class='col-md-12'>
            <div class='box box-info'>
                <div class='box-header with-border'>
                    <h3 class='box-title'>Edit Data Ekstrakulikuler</h3>
                </div>
                <div class='box-body'>
                <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                    <div class='col-md-12'>
                        <table class='table table-condensed table-bordered'>
                            <tbody>
                                <input type='hidden' name='id' value='$s[id]'>

                                <tr>
                                    <th width='150px'>Nama Ekstrakulikuler</th>
                                    <td>
                                        <select class='form-control' name='id_ekstrakulikuler' required>
                                            <option value='' disabled>-- Pilih Ekstrakulikuler --</option>";
        $master = mysql_query("SELECT * FROM rb_ekstrakulikuler_master ORDER BY nama_ekstrakulikuler ASC");
        while ($m = mysql_fetch_array($master)) {
            $selected = ($s['id_ekstrakulikuler_master'] == $m['id_ekstrakulikuler']) ? 'selected' : '';
            echo "<option value='$m[id_ekstrakulikuler]' $selected>$m[nama_ekstrakulikuler]</option>";
        }
        echo "</select>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Keterangan</th>
                                    <td><textarea class='form-control' name='keterangan' rows='3'>$s[keterangan]</textarea></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class='box-footer'>
                    <button type='submit' name='update' class='btn btn-info'>Update</button>
                    <a href='index.php?view=master_ekstrakulikuler'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                </div>
                </form>
            </div>
          </div>";

        // ================= TAMBAH =================
    } elseif ($_GET['act'] == 'tambah') {
        if (isset($_POST['tambah'])) {
            mysql_query("INSERT INTO rb_ekstrakulikuler 
                        (id_ekstrakulikuler_master, keterangan, created_at)
                     VALUES
                        ('$_POST[id_ekstrakulikuler]',
                         '$_POST[keterangan]',
                         NOW())") or die(mysql_error());
            echo "<script>document.location='index.php?view=master_ekstrakulikuler';</script>";
        }

        echo "<div class='col-md-12'>
            <div class='box box-info'>
                <div class='box-header with-border'>
                    <h3 class='box-title'>Tambah Data Ekstrakulikuler</h3>
                </div>
                <div class='box-body'>
                    <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                        <div class='col-md-12'>
                            <table class='table table-condensed table-bordered'>
                                <tbody>
                                    <tr>
                                        <th width='150px'>Nama Ekstrakulikuler</th>
                                        <td>
                                            <select class='form-control' name='id_ekstrakulikuler' required>
                                                <option value='' disabled selected>-- Pilih Ekstrakulikuler --</option>";
        $master = mysql_query("SELECT * FROM rb_ekstrakulikuler_master ORDER BY nama_ekstrakulikuler ASC");
        while ($m = mysql_fetch_array($master)) {
            echo "<option value='$m[id_ekstrakulikuler]'>$m[nama_ekstrakulikuler]</option>";
        }
        echo "</select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Keterangan</th>
                                        <td><textarea class='form-control' name='keterangan' rows='3'></textarea></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                </div>
                <div class='box-footer'>
                    <button type='submit' name='tambah' class='btn btn-info'>Tambahkan</button>
                    <a href='index.php?view=master_ekstrakulikuler'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                </div>
                    </form>
            </div>
          </div>";
    }
    ?>