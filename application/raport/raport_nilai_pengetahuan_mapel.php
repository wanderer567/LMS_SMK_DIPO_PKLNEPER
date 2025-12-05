<?php
if (isset($_POST['simpan-pengetahuan'])) {
  $kelas_id = mysql_real_escape_string($_GET['id']);
  $jumls = mysql_num_rows(mysql_query("SELECT * FROM rb_siswa WHERE kode_kelas = '$kelas_id' AND status_siswa = 'Aktif'"));

  $kode_jdwl = mysql_real_escape_string($_GET['jdwl']);
  $user_akses = mysql_real_escape_string($_SESSION['id']);
  $waktu = date('Y-m-d H:i:s');

  for ($ia = 1; $ia <= $jumls; $ia++) {
    $id_pengetahuan      = isset($_POST['id' . $ia]) ? mysql_real_escape_string($_POST['id' . $ia]) : '';
    $nisn                = isset($_POST['nisn' . $ia]) ? mysql_real_escape_string($_POST['nisn' . $ia]) : '';
    $nilai_uh            = isset($_POST['nilai_uh' . $ia]) ? mysql_real_escape_string($_POST['nilai_uh' . $ia]) : '';
    $sts                 = isset($_POST['sts' . $ia]) ? mysql_real_escape_string($_POST['sts' . $ia]) : '';
    $sas                 = isset($_POST['sas' . $ia]) ? mysql_real_escape_string($_POST['sas' . $ia]) : '';
    $nilai_akhir         = isset($_POST['nilai_akhir' . $ia]) ? mysql_real_escape_string($_POST['nilai_akhir' . $ia]) : '';
    $nilai_tertinggi     = isset($_POST['nilai_tertinggi' . $ia]) ? mysql_real_escape_string($_POST['nilai_tertinggi' . $ia]) : '';
    $nilai_terendah      = isset($_POST['nilai_terendah' . $ia]) ? mysql_real_escape_string($_POST['nilai_terendah' . $ia]) : '';
    $deskripsi_tertinggi = isset($_POST['deskripsi_tertinggi' . $ia]) ? mysql_real_escape_string($_POST['deskripsi_tertinggi' . $ia]) : '';
    $deskripsi_terendah  = isset($_POST['deskripsi_terendah' . $ia]) ? mysql_real_escape_string($_POST['deskripsi_terendah' . $ia]) : '';

    if (!empty($nisn)) {
      $query = mysql_query("SELECT * FROM rb_nilai_pengetahuan WHERE kodejdwl='$kode_jdwl' AND nisn='$nisn'");
      if (!$query) {
        $error_msg = mysql_error();
        echo "<script>alert('Query Check Error: $error_msg');</script>";
        continue;
      }

      if (mysql_num_rows($query) > 0) {
        $update_query = "UPDATE rb_nilai_pengetahuan 
                                 SET nilai_ulangan_harian='$nilai_uh', 
                                     nilai_sts='$sts', 
                                     nilai_sas='$sas', 
                                     nilai_akhir='$nilai_akhir', 
                                     nilai_tertinggi='$nilai_tertinggi', 
                                     nilai_terendah='$nilai_terendah', 
                                     deskripsi_tertinggi='$deskripsi_tertinggi', 
                                     deskripsi_terendah='$deskripsi_terendah', 
                                     user_akses='$user_akses', 
                                     waktu='$waktu' 
                                 WHERE id_nilai_pengetahuan='$id_pengetahuan' 
                                   AND kodejdwl='$kode_jdwl' 
                                   AND nisn='$nisn'";

        $result = mysql_query($update_query);
        if (!$result) {
          $error_msg = mysql_error();
          echo "<script>alert('Query Update Error: $error_msg');</script>";
        }
      } else {
        $insert_query = "INSERT INTO rb_nilai_pengetahuan 
                                 (kodejdwl, nisn, nilai_ulangan_harian, nilai_sts, nilai_sas, nilai_akhir, 
                                  nilai_tertinggi, nilai_terendah, deskripsi_tertinggi, deskripsi_terendah, 
                                  user_akses, waktu) 
                                 VALUES 
                                 ('$kode_jdwl', '$nisn', '$nilai_uh', '$sts', '$sas', '$nilai_akhir', 
                                  '$nilai_tertinggi', '$nilai_terendah', '$deskripsi_tertinggi', 
                                  '$deskripsi_terendah', '$user_akses', '$waktu')";

        $result = mysql_query($insert_query);
        if (!$result) {
          $error_msg = mysql_error();
          echo "<script>alert('Query Insert Error: $error_msg');</script>";
        }
      }
    }
  }

  // Redirect setelah semua data diproses
  echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=$kode_jdwl&id=" . mysql_real_escape_string($_GET['id']) . "&tahun=" . mysql_real_escape_string($_GET['tahun']) . "';</script>";
  exit;
}

if (isset($_GET['delete_pengetahuan'])) {
  $delete_query = "DELETE FROM rb_nilai_pengetahuan WHERE id_nilai_pengetahuan='" . mysql_real_escape_string($_GET['delete_pengetahuan']) . "'";
  $result = mysql_query($delete_query);
  if (!$result) {
    $error_msg = mysql_error();
    echo "<script>alert('Query Delete Error: $error_msg');</script>";
  } else {
    echo "<script>document.location='index.php?view=raport&act=listsiswa&jdwl=" . $_GET['jdwl'] . "&kd=" . $_GET['kd'] . "&id=" . $_GET['id'] . "&tahun=" . $_GET['tahun'] . "#" . $_GET['nisn'] . "';</script>";
  }
}
?>


<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
  function exportTableToExcel(tableID = 'nilaiRaport', filename = 'nilai_rapor.xlsx') {
    const table = document.getElementById(tableID);
    const data = [];

    // Header 2 baris
    data.push([
      "No", "Nama Lengkap", "Penilaian", "", "", "Nilai Rapor", "Nilai Tertinggi", "Deskripsi", "Nilai Terendah", "Deskripsi Terendah"
    ]);
    data.push([
      "", "", "UH", "STS", "SAS", "", "", "", "", ""
    ]);

    // Ambil data dari tbody
    const rows = table.querySelectorAll('tbody tr');
    let nomor = 1;
    rows.forEach((row) => {
      const cells = row.querySelectorAll('td');
      if (cells.length === 0) return; // Skip baris kosong

      const rowData = [nomor++]; // No
      rowData.push(cells[1]?.innerText.trim()); // Nama Lengkap

      // Penilaian: UH, STS, SAS
      rowData.push(
        cells[2]?.querySelector('input')?.value || "",
        cells[3]?.querySelector('input')?.value || "",
        cells[4]?.querySelector('input')?.value || ""
      );

      // Nilai Rapor, Tertinggi, Deskripsi, Terendah, Deskripsi Terendah
      rowData.push(
        cells[5]?.querySelector('input')?.value || "",
        cells[6]?.querySelector('input')?.value || "",
        cells[7]?.querySelector('input')?.value || "",
        cells[8]?.querySelector('input')?.value || "",
        cells[9]?.querySelector('input')?.value || ""
      );

      data.push(rowData);
    });

    // Buat worksheet dan merge header
    const ws = XLSX.utils.aoa_to_sheet(data);
    ws['!merges'] = [{
        s: {
          r: 0,
          c: 2
        },
        e: {
          r: 0,
          c: 4
        }
      }, // Merge "Penilaian"
      {
        s: {
          r: 0,
          c: 0
        },
        e: {
          r: 1,
          c: 0
        }
      }, // Merge "No"
      {
        s: {
          r: 0,
          c: 1
        },
        e: {
          r: 1,
          c: 1
        }
      }, // Merge "Nama Lengkap"
      {
        s: {
          r: 0,
          c: 5
        },
        e: {
          r: 1,
          c: 5
        }
      }, // Merge "Nilai Rapor"
      {
        s: {
          r: 0,
          c: 6
        },
        e: {
          r: 1,
          c: 6
        }
      }, // Merge "Nilai Tertinggi"
      {
        s: {
          r: 0,
          c: 7
        },
        e: {
          r: 1,
          c: 7
        }
      }, // Merge "Deskripsi"
      {
        s: {
          r: 0,
          c: 8
        },
        e: {
          r: 1,
          c: 8
        }
      }, // Merge "Nilai Terendah"
      {
        s: {
          r: 0,
          c: 9
        },
        e: {
          r: 1,
          c: 9
        }
      }, // Merge "Deskripsi Terendah"
    ];

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Nilai Siswa");

    XLSX.writeFile(wb, filename);
  }
</script>