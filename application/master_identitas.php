<?php
if (!isset($_GET['act']) || $_GET['act'] == '') {

    if (isset($_POST['update'])) {

        $logo_name = '';

        if (!empty($_FILES['logo']['name'])) {

            $tmp_name = $_FILES['logo']['tmp_name'];
            $orig_name = $_FILES['logo']['name'];
            $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($ext, $allowed)) {

            // Auto rename file
            $logo_name = "logo_" . time() . "_" . rand(1000, 9999) . "." . $ext;

            $upload_dir = realpath(__DIR__ . '/../images/logo/') . '/';
            
            // Debug: Tampilkan info path
            echo "<div style='background:#f8f9fa; padding:10px; margin:10px 0; border:1px solid #ddd'>";
            echo "<strong>DEBUG INFO:</strong><br>";
            echo "Upload Directory: " . $upload_dir . "<br>";
            echo "Directory exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "<br>";
            echo "Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "<br>";
            echo "</div>";
            exit;

            if (!is_dir($upload_dir)) {
                echo "<div style='background:#e3f2fd; padding:10px; margin:10px 0; border:1px solid #2196f3'>";
                echo "Membuat directory: " . $upload_dir . "<br>";
                $mkdir_result = mkdir($upload_dir, 0777, true);
                echo "Directory created: " . ($mkdir_result ? 'SUCCESS' : 'FAILED') . "<br>";
                echo "</div>";
            }

            if (!move_uploaded_file($tmp_name, $upload_dir . $logo_name)) {
                echo "<div style='color:red;font-weight:bold'>
                        ERROR: Gagal upload file ke folder $upload_dir<br>
                        Error: " . error_get_last()['message'] . "
                      </div>";
                $logo_name = '';
            } else {
                echo "<div style='color:green;font-weight:bold'>
                        SUCCESS: File berhasil diupload ke $upload_dir$logo_name
                      </div>";
            }
        } else {
            echo "<div style='color:red;font-weight:bold'>
                    ERROR: Format file tidak diizinkan (hanya JPG/PNG/GIF)
                  </div>";
        }
        }

        $logo_update = (!empty($logo_name)) ? ", logo = '$logo_name'" : "";

        $query = "UPDATE rb_identitas_sekolah SET 
                    nama_sekolah = '".mysql_real_escape_string($_POST['a'])."',
                    npsn = '".mysql_real_escape_string($_POST['b'])."',
                    nss = '".mysql_real_escape_string($_POST['c'])."',
                    alamat_sekolah = '".mysql_real_escape_string($_POST['d'])."',
                    kode_pos = '".mysql_real_escape_string($_POST['e'])."',
                    no_telpon = '".mysql_real_escape_string($_POST['f'])."',
                    kelurahan = '".mysql_real_escape_string($_POST['g'])."',
                    kecamatan = '".mysql_real_escape_string($_POST['h'])."',
                    kabupaten_kota = '".mysql_real_escape_string($_POST['i'])."',
                    provinsi = '".mysql_real_escape_string($_POST['j'])."',
                    website = '".mysql_real_escape_string($_POST['k'])."',
                    email = '".mysql_real_escape_string($_POST['l'])."'
                    $logo_update
                    WHERE id_identitas_sekolah='".intval($_POST['id'])."'";

        $result = mysql_query($query);

        if (!$result) {
            echo "<div style='color:red; font-weight:bold;'>MySQL ERROR: ".mysql_error()."</div>";
        } else {
            echo "<script>document.location='index.php?view=identitas';</script>";
        }
    }

    // Ambil data terakhir
    $edit = mysql_query("SELECT * FROM rb_identitas_sekolah ORDER BY id_identitas_sekolah DESC LIMIT 1");
    $s = mysql_fetch_array($edit);

    echo "<div class='col-md-12'>
            <div class='box box-info'>
              <div class='box-header with-border'>
                <h3 class='box-title'>Data Identitas Sekolah</h3>
              </div>
              <div class='box-body'>
                <form method='POST' class='form-horizontal' action='' enctype='multipart/form-data'>
                  <div class='col-md-12'>
                    <table class='table table-condensed table-bordered'>
                      <tbody>
                      <input type='hidden' name='id' value='$s[id_identitas_sekolah]'>
                      <tr><th width='140px'>Nama Sekolah</th><td><input type='text' class='form-control' name='a' value='$s[nama_sekolah]'></td></tr>
                      <tr><th>NPSN</th><td><input type='text' class='form-control' name='b' value='$s[npsn]'></td></tr>
                      <tr><th>NSS</th><td><input type='text' class='form-control' name='c' value='$s[nss]'></td></tr>
                      <tr><th>Alamat Sekolah</th><td><input type='text' class='form-control' name='d' value='$s[alamat_sekolah]'></td></tr>
                      <tr><th>Kode Pos</th><td><input type='text' class='form-control' name='e' value='$s[kode_pos]'></td></tr>
                      <tr><th>No Telepon</th><td><input type='text' class='form-control' name='f' value='$s[no_telpon]'></td></tr>
                      <tr><th>Kelurahan</th><td><input type='text' class='form-control' name='g' value='$s[kelurahan]'></td></tr>
                      <tr><th>Kecamatan</th><td><input type='text' class='form-control' name='h' value='$s[kecamatan]'></td></tr>
                      <tr><th>Kabupaten / Kota</th><td><input type='text' class='form-control' name='i' value='$s[kabupaten_kota]'></td></tr>
                      <tr><th>Provinsi</th><td><input type='text' class='form-control' name='j' value='$s[provinsi]'></td></tr>
                      <tr><th>Website</th><td><input type='text' class='form-control' name='k' value='$s[website]'></td></tr>
                      <tr><th>Email</th><td><input type='text' class='form-control' name='l' value='$s[email]'></td></tr>
                      <tr><th>Logo Sekolah</th>
                          <td>";
    if (!empty($s['logo'])) {
        echo "<div style='margin-bottom:15px;'>
                <label>Logo saat ini:</label><br>
                <img src='../images/logo/$s[logo]' height='90' style='border:1px solid #ccc; padding:5px; background:#fff'>
              </div>";
    }
    echo "<input type='file' class='form-control' name='logo' accept='image/*'></td></tr>
                      </tbody>
                    </table>
                  </div>
                  <div class='box-footer'>
                    <button type='submit' name='update' class='btn btn-info'>Update</button>
                    <a href='index.php?view=identitas'><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                  </div>
                </form>
              </div>
            </div>
          </div>";
}
?>
