<?php
if ($_GET['act'] == '') {
  $d = mysql_fetch_array(mysql_query("SELECT * FROM rb_kelas where kode_kelas='$_GET[id]'"));
  $m = mysql_fetch_array(mysql_query("SELECT * FROM rb_mata_pelajaran where kode_pelajaran='$_GET[kd]'"));

  // Get the filter values for month and year, default to current month and year
  $filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
  $filterTahun = isset($_GET['tahun']) ? (strlen($_GET['tahun']) == 2 ? '20' . $_GET['tahun'] : $_GET['tahun']) : date('Y');
  $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $filterBulan, $filterTahun);

  echo "<div class='col-md-12 print-page'>
              <div class='box box-info'>
                <div class='box-header with-border print-none'>
                  <h3 class='box-title'>Rekap Data Absensi Guru Tahun $filterTahun Bulan $filterBulan</h3>
              </div>
              
              <div class='box-body'>

              <div class='col-md-12'>
                <form method='GET' action=''>
                  <input type='hidden' name='view' value='rekapguru'>
                  <div class='form-group col-md-4'>
                    <label for='bulan'>Pilih Bulan:</label>
                    <select name='bulan' class='form-control'>
                      <option value='01' " . ($filterBulan == '01' ? 'selected' : '') . ">Januari</option>
                      <option value='02' " . ($filterBulan == '02' ? 'selected' : '') . ">Februari</option>
                      <option value='03' " . ($filterBulan == '03' ? 'selected' : '') . ">Maret</option>
                      <option value='04' " . ($filterBulan == '04' ? 'selected' : '') . ">April</option>
                      <option value='05' " . ($filterBulan == '05' ? 'selected' : '') . ">Mei</option>
                      <option value='06' " . ($filterBulan == '06' ? 'selected' : '') . ">Juni</option>
                      <option value='07' " . ($filterBulan == '07' ? 'selected' : '') . ">Juli</option>
                      <option value='08' " . ($filterBulan == '08' ? 'selected' : '') . ">Agustus</option>
                      <option value='09' " . ($filterBulan == '09' ? 'selected' : '') . ">September</option>
                      <option value='10' " . ($filterBulan == '10' ? 'selected' : '') . ">Oktober</option>
                      <option value='11' " . ($filterBulan == '11' ? 'selected' : '') . ">November</option>
                      <option value='12' " . ($filterBulan == '12' ? 'selected' : '') . ">Desember</option>
                    </select>
                  </div>
                  <div class='form-group col-md-4'>
                    <label for='tahun'>Pilih Tahun:</label>
                    <input type='number' name='tahun' value='$filterTahun' class='form-control'>
                  </div>
                  <div class='form-group col-md-4'>
                    <button type='submit' class='btn btn-primary' style='margin-top: 25px;'>Filter</button>
                    <button type='button' class='btn btn-success' style='margin-top: 25px;' onclick='window.print()'>Print</button>
                  </div>
                </form>
              </div>

              <div class='col-md-12'>
                <h4>Data Absensi Guru Periode: $filterBulan - $filterTahun</h4>
              </div>

              <table border='1' class='print-none' style='border-collapse: collapse; width: 20%; margin-left: 15px;'>
                <thead>
                    <tr>
                        <th align='center' style='text-align: center;'>Warna</th>
                        <th align='center'  style='text-align: center;'>Keterangan</th> 
                    </tr>
                </thead>
                  <tbody>
                      <tr>
                          <td style='background-color: green; color: white; opacity:0.2;'></td>
                          <td align='center'>Hadir</td>
                      </tr>
                      <tr>
                          <td style='background-color: yellow; color: black; opacity:0.2;'></td>
                          <td align='center'>Sakit</td>
                      </tr>
                      <tr>
                          <td style='background-color: blue; color: white; opacity:0.2;'></td>
                          <td align='center'>Izin</td>
                      </tr>
                      <tr>
                          <td style='background-color: grey; color: white; opacity:0.2;'></td>
                          <td align='center'>Alpa</td>
                      </tr>
                  </tbody>
              </table>


              <div class='col-md-12'>
                <div class='table-responsive'>
                  <table class='table table-condensed table-bordered table-striped table-hover'>
                    <thead>
                      <tr>
                        <th rowspan='2' style='text-align: center;'>No</th>
                        <th rowspan='2' style='text-align: center;'>Nip</th>
                        <th rowspan='2' style='text-align: center;'>Nama Guru</th>
                        <th colspan='$jumlahHari' style='text-align: center;'>Tanggal</th>
                        <th colspan='1' rowspan='2' align='center' style='text-align: center;'>H</th>
                        <th colspan='1' rowspan='2' align='center' style='text-align: center;'>S</th>
                        <th colspan='1' rowspan='2' align='center' style='text-align: center;'>I</th>
                        <th colspan='1' rowspan='2' align='center' style='text-align: center;'>A</th>
                      </tr>
                      <tr>";


  // Ambil data hari libur dari API
  // $url = "https://api-harilibur.vercel.app/api?month=$filterBulan&year=$filterTahun";
  // $response = file_get_contents($url);

  // Generate header tanggal sesuai bulan
  for ($i = 1; $i <= $jumlahHari; $i++) {
    echo "<th align='center'>$i</th>";
  }


  $no = 1;
  $tampil = mysql_query("SELECT * FROM rb_guru WHERE id_jenis_ptk NOT IN (6, 7) ORDER BY nama_guru ASC");
  while ($r = mysql_fetch_array($tampil)) {
    echo "<tr>
            <td>$no</td>
            <td>$r[nip]</td>
            <td>$r[nama_guru]</td>";

    $totalHadir = 0;
    $totalSakit = 0;
    $totalIzin = 0;
    $totalAlpa = 0;

    // Ambil tanggal hari ini
    $tanggalSekarang = date('Y-m-d');

    // Isi data absensi per tanggal
    for ($i = 1; $i <= $jumlahHari; $i++) {
      $tanggal = $filterTahun . '-' . $filterBulan . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

      // Cek apakah tanggal adalah hari Sabtu atau Minggu
      $dayOfWeek = date('N', strtotime($tanggal)); // 1 (Senin) hingga 7 (Minggu)
      $isWeekend = ($dayOfWeek == 6 || $dayOfWeek == 7); // Sabtu atau Minggu

      // Cek apakah tanggal adalah hari libur nasional
      $isNationalHoliday = strpos($response, $tanggal) !== false;

      // Jika hari libur atau akhir pekan, tampilkan '-'
      if ($isWeekend || $isNationalHoliday) {
        echo "<td align='center' style='background-color:red;opacity:0.2;'>-</td>";
        continue;
      }

      // Cek apakah tanggal melebihi hari ini
      if ($tanggal > $tanggalSekarang) {
        // Jangan tampilkan "A", cukup kosong atau tanda "-"
        echo "<td align='center' style='background-color:white;opacity:0.2;'></td>";
        continue;
      }

      // Ambil data absensi
      $absen = mysql_fetch_array(mysql_query("SELECT kode_kehadiran FROM rb_absensi_guru WHERE nip='$r[nip]' AND tanggal='$tanggal'"));
      $halangan = mysql_fetch_array(mysql_query("SELECT kode_kehadiran FROM rb_rekap_absen_guru WHERE nip='$r[nip]' AND tanggal='$tanggal'"));

      $status = $absen ? $absen['kode_kehadiran'] : '-';
      $halanganStatus = $halangan ? strtolower($halangan['kode_kehadiran']) : '-';

      // Tampilkan hasil absensi
      if ($status == 'Hadir') {
        echo "<td align='center' style='background-color:green;opacity:0.2;'>H</td>";
        $totalHadir++;
      } elseif ($halanganStatus == 'sakit') {
        echo "<td align='center' style='background-color:yellow;opacity:0.2;'>S</td>";
        $totalSakit++;
      } elseif ($halanganStatus == 'izin') {
        echo "<td align='center' style='background-color:blue;opacity:0.2;'>I</td>";
        $totalIzin++;
      } elseif ($halanganStatus == 'alpa') {
        echo "<td align='center' style='background-color:grey;opacity:0.2;'>A</td>";
        $totalAlpa++;
      } else {
        echo "<td align='center' style='background-color:grey;opacity:0.2;'>A</td>";
        $totalAlpa++;
      }
    }


    echo "<td align='center'>$totalHadir</td>";
    echo "<td align='center'>$totalSakit</td>";
    echo "<td align='center'>$totalIzin</td>";
    echo "<td align='center'>$totalAlpa</td>";

    echo "</tr>";
    $no++;
  }



  echo "</tbody>
                  </table>
                </div>
              </div>
            </div>";
}
?>

<style>
  @media print {

    .btn,
    .box-header,
    .box-title,
    .with-border,
    form {
      display: none;
      /* Sembunyikan elemen yang tidak perlu */
    }


    .print-none {
      display: none;
    }

    @page {
      size: A4 landscape;
      /* Ukuran halaman A4 dalam mode landscape */
      margin: 0;
      /* Hapus margin default */
    }

    /* Skala konten agar muat di halaman A4 landscape */
    .print-page {
      transform-origin: top center;
      /* Skala dari atas-tengah */
      width: 100%;
      /* Pastikan lebar 100% */
      margin: 0;
      /* Hapus margin */
      page-break-after: avoid;
      /* Hindari pemisahan halaman setelah elemen ini */
    }

    /* Tambahkan aturan untuk tabel jika diperlukan */
    table {
      width: 100%;
      /* Pastikan tabel menggunakan lebar penuh */
      border-collapse: collapse;
      /* Gabungkan border tabel */
    }

    th,
    td {
      border: 1px solid #000;
      /* Tambahkan border untuk sel */
      padding: 5px;
      /* Tambahkan padding untuk sel */
    }
  }
</style>