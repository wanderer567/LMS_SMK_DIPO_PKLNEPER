<?php
// --- koneksi database ---
$koneksi = mysqli_connect("localhost", "root", "", "dbsekolah");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (!isset($_GET['act']) || $_GET['act'] == '') {
?>
    <div class="col-xs-12">  
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Data Industri Mitra</h3>
          <?php if($_SESSION['level']!='kepala'){ ?>
          <a class='pull-right btn btn-primary btn-sm' href='index.php?view=industri_mitra&act=tambah'>Tambahkan Data</a>
          <?php } ?> 
        </div>
        <div class="box-body">
          <div class="table-responsive">
          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th style='width:30px'>No</th>
                <th>Nama Perusahaan</th>
                <th>Bidang Usaha</th>
                <th>Kontak Person</th>
                <th>No Telp</th>
                <th>Email</th>
                <th>Kerjasama</th>
                <th>Status</th>
                <?php if($_SESSION['level']!='kepala'){ ?>
                <th style='width:70px'>Action</th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
          <?php 
            $tampil = mysqli_query($koneksi, "SELECT * FROM industri_mitra ORDER BY id_industri_mitra DESC");
            $no = 1;
            while($r = mysqli_fetch_assoc($tampil)){
                echo "<tr>
                        <td>{$no}</td>
                        <td>".htmlspecialchars($r['nama_perusahaan'])."</td>
                        <td>".htmlspecialchars($r['bidang_usaha'])."</td>
                        <td>".htmlspecialchars($r['kontak_person'])."</td>
                        <td>".htmlspecialchars($r['no_telp'])."</td>
                        <td>".htmlspecialchars($r['email'])."</td>
                        <td>".date('d-m-Y', strtotime($r['kerjasama_mulai']))." s/d ".date('d-m-Y', strtotime($r['kerjasama_selesai']))."</td>
                        <td>".htmlspecialchars($r['status'])."</td>";
                if($_SESSION['level']!='kepala'){
                    echo "<td><center>
                            <a class='btn btn-primary btn-xs' title='Detail Data' href='?view=industri_mitra&act=detail&id={$r['id_industri_mitra']}'><span class='glyphicon glyphicon-search'></span></a>
                            <a class='btn btn-success btn-xs' title='Edit Data' href='?view=industri_mitra&act=edit&id={$r['id_industri_mitra']}'><span class='glyphicon glyphicon-edit'></span></a>
                            <a class='btn btn-danger btn-xs' title='Delete Data' href='?view=industri_mitra&hapus={$r['id_industri_mitra']}' onclick=\"return confirm('Yakin hapus data ini?')\"><span class='glyphicon glyphicon-remove'></span></a>
                          </center></td>";
                }
                echo "</tr>";
                $no++;
            }

            if (isset($_GET['hapus'])) {
                $id = intval($_GET['hapus']);
                mysqli_query($koneksi, "DELETE FROM industri_mitra WHERE id_industri_mitra='$id'");
                echo "<script>document.location='index.php?view=industri_mitra';</script>";
            }
          ?>
            </tbody>
          </table>
          </div>
        </div>
      </div>
    </div>

<?php 
}elseif($_GET['act']=='tambah'){
    if (isset($_POST['tambah'])){
        $sql = "INSERT INTO industri_mitra 
                (nama_perusahaan,bidang_usaha,alamat,kontak_person,no_telp,email,website,deskripsi,kerjasama_mulai,kerjasama_selesai,status) 
                VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sssssssssss", 
            $_POST['a'], $_POST['b'], $_POST['c'], $_POST['d'], 
            $_POST['e'], $_POST['f'], $_POST['g'], $_POST['h'], 
            $_POST['i'], $_POST['j'], $_POST['k']);
        mysqli_stmt_execute($stmt);
        echo "<script>document.location='index.php?view=industri_mitra';</script>";
    }
?>
    <!-- Form Tambah -->
    <div class='col-md-12'>
      <div class='box box-info'>
        <div class='box-header with-border'>
          <h3 class='box-title'>Tambah Data Industri Mitra</h3>
        </div>
        <div class='box-body'>
          <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
            <div class='col-md-12'>
              <table class='table table-condensed table-bordered'>
              <tbody>
                <tr><th>Nama Perusahaan</th><td><input type='text' class='form-control' name='a'></td></tr>
                <tr><th>Bidang Usaha</th><td><input type='text' class='form-control' name='b'></td></tr>
                <tr><th>Alamat</th><td><textarea class='form-control' name='c'></textarea></td></tr>
                <tr><th>Kontak Person</th><td><input type='text' class='form-control' name='d'></td></tr>
                <tr><th>No Telp</th><td><input type='text' class='form-control' name='e'></td></tr>
                <tr><th>Email</th><td><input type='email' class='form-control' name='f'></td></tr>
                <tr><th>Website</th><td><input type='text' class='form-control' name='g'></td></tr>
                <tr><th>Deskripsi</th><td><textarea class='form-control' name='h'></textarea></td></tr>
                <tr><th>Kerjasama Mulai</th><td><input type='date' class='form-control' name='i'></td></tr>
                <tr><th>Kerjasama Selesai</th><td><input type='date' class='form-control' name='j'></td></tr>
                <tr><th>Status</th><td>
                    <input type='radio' name='k' value='Aktif' checked> Aktif
                    <input type='radio' name='k' value='Nonaktif'> Nonaktif
                </td></tr>
              </tbody>
              </table>
            </div>
        </div>
        <div class='box-footer'>
              <button type='submit' name='tambah' class='btn btn-info'>Tambahkan</button>
              <a href='index.php?view=industri_mitra'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
        </div>
        </form>
      </div>
    </div>
<?php
}elseif($_GET['act']=='edit'){
    if (isset($_POST['update'])){
        $sql = "UPDATE industri_mitra SET 
                    nama_perusahaan=?, bidang_usaha=?, alamat=?, kontak_person=?, no_telp=?, email=?, website=?, deskripsi=?, kerjasama_mulai=?, kerjasama_selesai=?, status=? 
                WHERE id_industri_mitra=?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sssssssssssi", 
            $_POST['a'], $_POST['b'], $_POST['c'], $_POST['d'], 
            $_POST['e'], $_POST['f'], $_POST['g'], $_POST['h'], 
            $_POST['i'], $_POST['j'], $_POST['k'], $_POST['id']);
        mysqli_stmt_execute($stmt);
        echo "<script>document.location='index.php?view=industri_mitra';</script>";
    }
    $id = intval($_GET['id']);
    $edit = mysqli_query($koneksi, "SELECT * FROM industri_mitra WHERE id_industri_mitra='$id'");
    $s = mysqli_fetch_assoc($edit);
?>
    <!-- Form Edit -->
    <div class='col-md-12'>
      <div class='box box-info'>
        <div class='box-header with-border'>
          <h3 class='box-title'>Edit Data Industri Mitra</h3>
        </div>
        <div class='box-body'>
          <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
            <input type='hidden' name='id' value='<?php echo $s['id_industri_mitra']; ?>'>
            <div class='col-md-12'>
              <table class='table table-condensed table-bordered'>
              <tbody>
                <tr><th>Nama Perusahaan</th><td><input type='text' class='form-control' name='a' value='<?php echo htmlspecialchars($s['nama_perusahaan']); ?>'></td></tr>
                <tr><th>Bidang Usaha</th><td><input type='text' class='form-control' name='b' value='<?php echo htmlspecialchars($s['bidang_usaha']); ?>'></td></tr>
                <tr><th>Alamat</th><td><textarea class='form-control' name='c'><?php echo htmlspecialchars($s['alamat']); ?></textarea></td></tr>
                <tr><th>Kontak Person</th><td><input type='text' class='form-control' name='d' value='<?php echo htmlspecialchars($s['kontak_person']); ?>'></td></tr>
                <tr><th>No Telp</th><td><input type='text' class='form-control' name='e' value='<?php echo htmlspecialchars($s['no_telp']); ?>'></td></tr>
                <tr><th>Email</th><td><input type='email' class='form-control' name='f' value='<?php echo htmlspecialchars($s['email']); ?>'></td></tr>
                <tr><th>Website</th><td><input type='text' class='form-control' name='g' value='<?php echo htmlspecialchars($s['website']); ?>'></td></tr>
                <tr><th>Deskripsi</th><td><textarea class='form-control' name='h'><?php echo htmlspecialchars($s['deskripsi']); ?></textarea></td></tr>
                <tr><th>Kerjasama Mulai</th><td><input type='date' class='form-control' name='i' value='<?php echo $s['kerjasama_mulai']; ?>'></td></tr>
                <tr><th>Kerjasama Selesai</th><td><input type='date' class='form-control' name='j' value='<?php echo $s['kerjasama_selesai']; ?>'></td></tr>
                <tr><th>Status</th><td>
                    <input type='radio' name='k' value='Aktif' <?php if($s['status']=='Aktif') echo 'checked'; ?>> Aktif
                    <input type='radio' name='k' value='Nonaktif' <?php if($s['status']=='Nonaktif') echo 'checked'; ?>> Nonaktif
                </td></tr>
              </tbody>
              </table>
            </div>
        </div>
        <div class='box-footer'>
              <button type='submit' name='update' class='btn btn-info'>Update</button>
              <a href='index.php?view=industri_mitra'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
        </div>
        </form>
      </div>
    </div>
<?php
}elseif($_GET['act']=='detail'){
    $id = intval($_GET['id']);
    $edit = mysqli_query($koneksi, "SELECT * FROM industri_mitra WHERE id_industri_mitra='$id'");
    $s = mysqli_fetch_assoc($edit);
?>
    <!-- Detail -->
    <div class='col-md-12'>
      <div class='box box-info'>
        <div class='box-header with-border'>
          <h3 class='box-title'>Detail Data Industri Mitra</h3>
        </div>
        <div class='box-body'>
          <div class='col-md-12'>
            <table class='table table-condensed table-bordered'>
            <tbody>
              <tr><th>Nama Perusahaan</th><td><?php echo htmlspecialchars($s['nama_perusahaan']); ?></td></tr>
              <tr><th>Bidang Usaha</th><td><?php echo htmlspecialchars($s['bidang_usaha']); ?></td></tr>
              <tr><th>Alamat</th><td><?php echo htmlspecialchars($s['alamat']); ?></td></tr>
              <tr><th>Kontak Person</th><td><?php echo htmlspecialchars($s['kontak_person']); ?></td></tr>
              <tr><th>No Telp</th><td><?php echo htmlspecialchars($s['no_telp']); ?></td></tr>
              <tr><th>Email</th><td><?php echo htmlspecialchars($s['email']); ?></td></tr>
              <tr><th>Website</th><td><?php echo htmlspecialchars($s['website']); ?></td></tr>
              <tr><th>Deskripsi</th><td><?php echo htmlspecialchars($s['deskripsi']); ?></td></tr>
              <tr><th>Kerjasama Mulai</th><td><?php echo date('d-m-Y', strtotime($s['kerjasama_mulai'])); ?></td></tr>
              <tr><th>Kerjasama Selesai</th><td><?php echo date('d-m-Y', strtotime($s['kerjasama_selesai'])); ?></td></tr>
              <tr><th>Status</th><td><?php echo htmlspecialchars($s['status']); ?></td></tr>
            </tbody>
            </table>
          </div>
        </div>
        <div class='box-footer'>
              <a href='index.php?view=industri_mitra'><button type='button' class='btn btn-default pull-right'>Kembali</button></a>
        </div>
      </div>
    </div>
<?php
}
?>

<style>
    .table-responsive { overflow-x: auto; }
    @media (min-width: 768px) { .table-responsive { overflow-x: visible; } }
</style>
