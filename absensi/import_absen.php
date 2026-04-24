<?php
require_once '../Classes/SimpleXLSX.php';
include '../config/koneksi.php';

use Shuchkin\SimpleXLSX;

// ================= VALIDASI =================
if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== 0) {
    echo "<script>alert('Upload gagal'); history.back();</script>";
    exit;
}

if (!isset($_GET['tgl']) || empty($_GET['tgl'])) {
    echo "Tanggal tidak ditemukan!";
    exit;
}

$file     = $_FILES['excel_file']['tmp_name'];
$tanggal  = mysql_real_escape_string($_GET['tgl']);
$kodejdwl_param = mysql_real_escape_string($_GET['kodejdwl']);
$jam_param      = mysql_real_escape_string($_GET['jam']);

$absensi_guru_done = false;

// ================= TAHUN AKADEMIK =================
$tahun = mysql_fetch_array(mysql_query("
SELECT * FROM rb_tahun_akademik 
ORDER BY id_tahun_akademik DESC LIMIT 1
"));
$id_tahun_akademik = $tahun['id_tahun_akademik'];

// ================= PARSE EXCEL =================
if ($xlsx = SimpleXLSX::parse($file)) {

    $rows = $xlsx->rows();

    for ($i = 1; $i < count($rows); $i++) {

        $kodejdwl = mysql_real_escape_string($rows[$i][0]);
        $nisn     = mysql_real_escape_string($rows[$i][1]);

        if ($kodejdwl == '' || $nisn == '') continue;

        // ================= KEHADIRAN =================
        $kehadiran_raw = isset($rows[$i][3]) ? strtoupper(trim($rows[$i][3])) : '';
        $allowed = ['H','I','S','A'];
        $kehadiran = in_array($kehadiran_raw, $allowed) ? "'$kehadiran_raw'" : "NULL";

        // ================= NILAI =================
        $sikap_val = (isset($rows[$i][4]) && is_numeric($rows[$i][4])) ? $rows[$i][4] : NULL;
        $pengetahuan_val = (isset($rows[$i][5]) && is_numeric($rows[$i][5])) ? $rows[$i][5] : NULL;
        $keterampilan_val = (isset($rows[$i][6]) && is_numeric($rows[$i][6])) ? $rows[$i][6] : NULL;

        $sikap = ($sikap_val !== NULL) ? "'$sikap_val'" : "NULL";
        $pengetahuan = ($pengetahuan_val !== NULL) ? "'$pengetahuan_val'" : "NULL";
        $keterampilan = ($keterampilan_val !== NULL) ? "'$keterampilan_val'" : "NULL";

        // ================= TOTAL CHILD =================
        $total = 0;
        $count = 0;

        if ($sikap_val !== NULL) { $total += $sikap_val; $count++; }
        if ($pengetahuan_val !== NULL) { $total += $pengetahuan_val; $count++; }
        if ($keterampilan_val !== NULL) { $total += $keterampilan_val; $count++; }

        $total_nilai = $count > 0 ? round($total / $count) : 0;

        // ================= INSERT / UPDATE CHILD =================
        $cek = mysql_query("
            SELECT * FROM rb_absensi_siswa 
            WHERE kodejdwl='$kodejdwl' 
            AND nisn='$nisn' 
            AND tanggal='$tanggal'
        ");

        if (mysql_num_rows($cek) > 0) {

            mysql_query("
                UPDATE rb_absensi_siswa SET
                    kode_kehadiran=$kehadiran,
                    nilai_sikap=$sikap,
                    nilai_pengetahuan=$pengetahuan,
                    nilai_keterampilan=$keterampilan,
                    total='$total_nilai',
                    id_tahun_akademik='$id_tahun_akademik'
                WHERE kodejdwl='$kodejdwl'
                AND nisn='$nisn'
                AND tanggal='$tanggal'
            ");

        } else {

            mysql_query("
                INSERT INTO rb_absensi_siswa (
                    kodejdwl, nisn, kode_kehadiran,
                    nilai_sikap, nilai_pengetahuan, nilai_keterampilan,
                    total, tanggal, id_tahun_akademik, waktu_input
                ) VALUES (
                    '$kodejdwl',
                    '$nisn',
                    $kehadiran,
                    $sikap,
                    $pengetahuan,
                    $keterampilan,
                    '$total_nilai',
                    '$tanggal',
                    '$id_tahun_akademik',
                    NOW()
                )
            ");
        }

        // ================= UPDATE KE PARENT =================
        $j = mysql_fetch_array(mysql_query("
            SELECT * FROM rb_journal_list 
            WHERE kodejdwl='$kodejdwl' 
            AND tanggal='$tanggal'
        "));

        if ($j && $j['id_parent_journal']) {

            $parent = mysql_fetch_array(mysql_query("
                SELECT * FROM rb_journal_list 
                WHERE id_journal='".$j['id_parent_journal']."'
            "));

            if ($parent) {

                $parent_kode = $parent['kodejdwl'];
                $parent_tgl  = $parent['tanggal'];

                $cekParent = mysql_query("
                    SELECT * FROM rb_absensi_siswa 
                    WHERE kodejdwl='$parent_kode'
                    AND nisn='$nisn'
                    AND tanggal='$parent_tgl'
                ");

                if (mysql_num_rows($cekParent) > 0) {

                    $dataParent = mysql_fetch_array($cekParent);

                    // ambil nilai lama (JANGAN DIUBAH JADI 0)
                    $s_parent = $dataParent['nilai_sikap'];
                    $p_parent = $dataParent['nilai_pengetahuan'];
                    $k_parent = $dataParent['nilai_keterampilan'];

                    // isi hanya jika ada nilai baru
                    if ($sikap_val !== NULL) $s_parent = $sikap_val;
                    if ($pengetahuan_val !== NULL) $p_parent = $pengetahuan_val;
                    if ($keterampilan_val !== NULL) $k_parent = $keterampilan_val;

                    // ================= HITUNG TOTAL PARENT =================
                    $total_p = 0;
                    $count_p = 0;

                    if ($s_parent !== NULL) { $total_p += $s_parent; $count_p++; }
                    if ($p_parent !== NULL) { $total_p += $p_parent; $count_p++; }
                    if ($k_parent !== NULL) { $total_p += $k_parent; $count_p++; }

                    $total_parent = $count_p > 0 ? round($total_p / $count_p) : 0;

                    mysql_query("
                        UPDATE rb_absensi_siswa SET
                            nilai_sikap=" . ($s_parent !== NULL ? "'$s_parent'" : "NULL") . ",
                            nilai_pengetahuan=" . ($p_parent !== NULL ? "'$p_parent'" : "NULL") . ",
                            nilai_keterampilan=" . ($k_parent !== NULL ? "'$k_parent'" : "NULL") . ",
                            total='$total_parent'
                        WHERE kodejdwl='$parent_kode'
                        AND nisn='$nisn'
                        AND tanggal='$parent_tgl'
                    ");
                }
            }
        }

        // ================= ABSENSI GURU =================
        if (!$absensi_guru_done) {

            $getGuru = mysql_fetch_array(mysql_query("
                SELECT nip FROM rb_jadwal_pelajaran 
                WHERE kodejdwl='$kodejdwl_param'
            "));

            $nip = isset($getGuru['nip']) ? $getGuru['nip'] : '';

            $cekGuru = mysql_query("
                SELECT * FROM rb_absensi_guru 
                WHERE kodejdwl='$kodejdwl_param' 
                AND tanggal='$tanggal'
            ");

            if (mysql_num_rows($cekGuru) == 0) {

                mysql_query("
                    INSERT INTO rb_absensi_guru VALUES (
                        NULL,
                        '$kodejdwl_param',
                        '$nip',
                        'H',
                        '$jam_param',
                        '$tanggal',
                        NOW()
                    )
                ");
            }

            $absensi_guru_done = true;
        }
    }

    // ================= REDIRECT =================
    $host = $_SERVER['HTTP_HOST'];

    echo "<script>
    document.location='https://$host/index.php?view=rekapsrl&id=".$_GET['kode_kelas']."&kd=".$_GET['pelajaran']."&idjr=".$_GET['kodejdwl']."&tgl=".$_GET['tgl']."&jam=".$_GET['jam']."&tahun=".$_GET['tahun']."&id_journal=".$_GET['id_journal']."&absen=true';
    </script>";

} else {
    echo "<script>alert('File tidak bisa dibaca'); history.back();</script>";
}