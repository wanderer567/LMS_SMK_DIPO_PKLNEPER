<?php
require_once '../Classes/SimpleXLSX.php';
include '../config/koneksi.php';

use Shuchkin\SimpleXLSX;

$file = $_FILES['excel_file']['tmp_name'];

// Ambil tahun akademik terbaru
$tahun = mysql_fetch_array(mysql_query("SELECT * FROM rb_tahun_akademik ORDER BY id_tahun_akademik DESC LIMIT 1"));
$id_tahun_akademik = $tahun['id_tahun_akademik'];

if ($xlsx = SimpleXLSX::parse($file)) {

    $rows = $xlsx->rows();

    for ($i = 1; $i < count($rows); $i++) {

        $kodejdwl = mysql_real_escape_string($rows[$i][0]);
        $nisn     = mysql_real_escape_string($rows[$i][1]);
        $kehadiran= mysql_real_escape_string($rows[$i][3]);
        $sikap    = is_numeric($rows[$i][4]) ? $rows[$i][4] : 0;
        $pengetahuan = is_numeric($rows[$i][5]) ? $rows[$i][5] : 0;
        $keterampilan = is_numeric($rows[$i][6]) ? $rows[$i][6] : 0;
        $tanggal  = date('Y-m-d', strtotime($rows[$i][8]));

        if ($kodejdwl == '' || $nisn == '' || $tanggal == '') continue;

        // 🔥 HITUNG NILAI
        $total_nilai = round(($sikap + $pengetahuan + $keterampilan) / 3);

        // 🔥 AMBIL DATA JOURNAL
        $j = mysql_fetch_array(mysql_query("
            SELECT * FROM rb_journal_list 
            WHERE kodejdwl='$kodejdwl' 
            AND tanggal='$tanggal'
        "));

        // 🔥 CEK DATA EXIST
        $cek = mysql_query("
            SELECT * FROM rb_absensi_siswa 
            WHERE kodejdwl='$kodejdwl' 
            AND nisn='$nisn' 
            AND tanggal='$tanggal'
        ");

        if (mysql_num_rows($cek) > 0) {

            // ================= UPDATE =================
            mysql_query("
                UPDATE rb_absensi_siswa SET
                    kode_kehadiran='$kehadiran',
                    nilai_sikap='$sikap',
                    nilai_pengetahuan='$pengetahuan',
                    nilai_keterampilan='$keterampilan',
                    total='$total_nilai',
                    id_tahun_akademik='$id_tahun_akademik'
                WHERE kodejdwl='$kodejdwl'
                AND nisn='$nisn'
                AND tanggal='$tanggal'
            ");

        } else {

            // ================= INSERT =================
            mysql_query("
                INSERT INTO rb_absensi_siswa VALUES (
                    NULL,
                    '$kodejdwl',
                    '$nisn',
                    '$kehadiran',
                    '$sikap',
                    '$pengetahuan',
                    '$keterampilan',
                    '$total_nilai',
                    '$tanggal',
                    '$id_tahun_akademik',
                    NOW()
                )
            ");
        }

        // ================= 🔥 HANDLE PARENT =================
        if ($j['id_parent_journal']) {

            $parent = mysql_fetch_array(mysql_query("
                SELECT * FROM rb_journal_list 
                WHERE id_journal='$j[id_parent_journal]'
            "));

            $dataParent = mysql_fetch_array(mysql_query("
                SELECT * FROM rb_absensi_siswa 
                WHERE nisn='$nisn' 
                AND kodejdwl='$kodejdwl' 
                AND tanggal='$parent[tanggal]'
            "));

            if ($dataParent) {

                // Tambah nilai (bukan replace)
                $nilai_sikap = $dataParent['nilai_sikap'] + $sikap;
                $nilai_pengetahuan = $dataParent['nilai_pengetahuan'] + $pengetahuan;
                $nilai_keterampilan = $dataParent['nilai_keterampilan'] + $keterampilan;

                $total_parent = round(($nilai_sikap + $nilai_pengetahuan + $nilai_keterampilan) / 3);

                mysql_query("
                    UPDATE rb_absensi_siswa SET
                        nilai_sikap='$nilai_sikap',
                        nilai_pengetahuan='$nilai_pengetahuan',
                        nilai_keterampilan='$nilai_keterampilan',
                        total='$total_parent'
                    WHERE nisn='$nisn'
                    AND kodejdwl='$kodejdwl'
                    AND tanggal='$parent[tanggal]'
                ");
            }
        }
    }

    echo "<script>alert('Import berhasil (dengan parent logic)!'); history.back();</script>";

} else {
    echo "<script>alert('File tidak valid'); history.back();</script>";
}