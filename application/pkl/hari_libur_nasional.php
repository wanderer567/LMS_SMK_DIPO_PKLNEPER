<?php if ($_GET['act']==''){ ?> 
    <div class="col-xs-12">  
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Hari Libur Nasional</h3>
          <?php if($_SESSION['level']!='kepala'){ ?>
          <a class='pull-right btn btn-primary btn-sm' href='index.php?view=hari_libur_nasional&act=tambah'>Tambahkan Data</a>
          <?php } ?>
        </div><!-- /.box-header -->

        <div class="box-body">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style='width:40px'>No</th>
                <th>Nama Libur</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <?php if($_SESSION['level']!='kepala'){ ?>
                <th style='width:70px'>Action</th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
          <?php 
            $tampil = mysql_query("SELECT * FROM hari_libur_nasional ORDER BY tanggal DESC");
            $no = 1;
            while($r=mysql_fetch_array($tampil)){
              echo "<tr>
                      <td>$no</td>
                      <td>".$r['nama_libur']."</td>
                      <td>".date('d-m-Y', strtotime($r['tanggal']))."</td>
                      <td>".$r['keterangan']."</td>
                    ";
                      if($_SESSION['level']!='kepala'){
                echo "<td><center>
                        <a class='btn btn-success btn-xs' title='Edit Data' href='index.php?view=hari_libur_nasional&act=edit&id=".$r['id']."'><span class='glyphicon glyphicon-edit'></span></a>
                        <a class='btn btn-danger btn-xs' title='Delete Data' href='index.php?view=hari_libur_nasional&hapus=".$r['id']."' onclick=\"return confirm('Yakin ingin menghapus data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                      </center></td>";
                      }
                    echo "</tr>";
                $no++;
            }

            if (isset($_GET['hapus'])){
                mysql_query("DELETE FROM hari_libur_nasional WHERE id='".$_GET['hapus']."'");
                echo "<script>document.location='index.php?view=hari_libur_nasional';</script>";
            }
          ?>
            </tbody>
          </table>
        </div><!-- /.box-body -->
      </div><!-- /.box -->
    </div>

<?php
}elseif($_GET['act']=='edit'){
    if (isset($_POST['update'])){
        mysql_query("UPDATE hari_libur_nasional SET 
                        nama_libur='".$_POST['nama_libur']."',
                        tanggal='".$_POST['tanggal']."',
                        keterangan='".$_POST['keterangan']."'
                     WHERE id='".$_POST['id']."'") 
        or die(mysql_error());

        echo "<script>document.location='index.php?view=hari_libur_nasional';</script>";
    }

    $edit = mysql_query("SELECT * FROM hari_libur_nasional WHERE id='".$_GET['id']."'");
    $s = mysql_fetch_array($edit);

    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Edit Hari Libur Nasional</h3>
                </div>
              <div class='box-body'>
              <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                <div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                    <input type='hidden' name='id' value='".$s['id']."'>
                    <tr><th width='150px'>Nama Libur</th> 
                        <td><input type='text' class='form-control' name='nama_libur' value='".$s['nama_libur']."' required></td></tr>
                    <tr><th>Tanggal</th> 
                        <td><input type='date' class='form-control' name='tanggal' value='".$s['tanggal']."' required></td></tr>
                    <tr><th>Keterangan</th> 
                        <td><textarea class='form-control' name='keterangan'>".$s['keterangan']."</textarea></td></tr>
                  </tbody>
                  </table>
                </div>
              </div>
              <div class='box-footer'>
                    <button type='submit' name='update' class='btn btn-info'>Update</button>
                    <a href='index.php?view=hari_libur_nasional'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
              </div>
              </form>
            </div>";

}elseif($_GET['act']=='tambah'){

    if (isset($_POST['tambah'])) {
        mysql_query("INSERT INTO hari_libur_nasional (nama_libur, tanggal, keterangan) 
                     VALUES ('".$_POST['nama_libur']."','".$_POST['tanggal']."','".$_POST['keterangan']."')") 
        or die(mysql_error());
    
        echo "<script>document.location='index.php?view=hari_libur_nasional';</script>";
    }
    
    echo"<div class='col-md-12'>
      <div class='box box-info'>
        <div class='box-header with-border'>
          <h3 class='box-title'>Tambah Hari Libur Nasional</h3>
        </div>
        <div class='box-body'>
          <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
            <div class='col-md-12'>
              <table class='table table-condensed table-bordered'>
                <tbody>
                  <tr><th width='150px'>Nama Libur</th> 
                      <td><input type='text' class='form-control' name='nama_libur' required></td></tr>
                  <tr><th>Tanggal</th> 
                      <td><input type='date' class='form-control' name='tanggal' required></td></tr>
                  <tr><th>Keterangan</th> 
                      <td><textarea class='form-control' name='keterangan'></textarea></td></tr>
                </tbody>
              </table>
            </div>
        </div>
        <div class='box-footer'>
          <button type='submit' name='tambah' class='btn btn-info'>Tambahkan</button>
          <a href='index.php?view=hari_libur_nasional'>
            <button type='button' class='btn btn-default pull-right'>Cancel</button>
          </a>
        </div>
        </form>
      </div>
    </div>";
}
?>
