<?php

echo "<pre>";

// 1. CEK FILE
var_dump($_FILES);

// 2. PARSE EXCEL
if ($xlsx = SimpleXLSX::parse($file)) {

    $rows = $xlsx->rows();

    echo "\n=== TOTAL ROW ===\n";
    var_dump(count($rows));

    for ($i = 1; $i < count($rows); $i++) {

        echo "\n=========================\n";
        echo "ROW KE-$i\n";

        // 3. LIHAT RAW DATA
        var_dump($rows[$i]);

        // 4. MAPPING
        $kodejdwl = mysql_real_escape_string($rows[$i][0]);
        $nisn     = mysql_real_escape_string($rows[$i][1]);
        $kehadiran= mysql_real_escape_string($rows[$i][3]);
        $sikap    = is_numeric($rows[$i][4]) ? $rows[$i][4] : 0;
        $pengetahuan = is_numeric($rows[$i][5]) ? $rows[$i][5] : 0;
        $keterampilan = is_numeric($rows[$i][6]) ? $rows[$i][6] : 0;

        $tanggal_raw = $rows[$i][8];
        $tanggal  = date('Y-m-d', strtotime($tanggal_raw));

        echo "\n=== DATA HASIL MAPPING ===\n";
        var_dump($kodejdwl, $nisn, $kehadiran, $sikap, $pengetahuan, $keterampilan, $tanggal);

        // 5. VALIDASI
        if ($kodejdwl == '' || $nisn == '' || $tanggal == '') {
            echo "❌ SKIP karena kosong\n";
            continue;
        }

        // 6. CEK JOURNAL
        $qj = "
        SELECT * FROM rb_journal_list 
        WHERE kodejdwl='$kodejdwl' 
        AND tanggal='$tanggal'
        ";

        echo "\n=== QUERY JOURNAL ===\n$qj\n";

        $j = mysql_fetch_array(mysql_query($qj));

        echo "\n=== HASIL JOURNAL ===\n";
        var_dump($j);

        // 7. CEK ABSENSI
        $qc = "
        SELECT * FROM rb_absensi_siswa 
        WHERE kodejdwl='$kodejdwl' 
        AND nisn='$nisn' 
        AND tanggal='$tanggal'
        ";

        echo "\n=== QUERY CEK ABSENSI ===\n$qc\n";

        $cek = mysql_query($qc);

        echo "\n=== JUMLAH DATA ===\n";
        var_dump(mysql_num_rows($cek));

        // 8. HITUNG NILAI
        $total_nilai = round(($sikap + $pengetahuan + $keterampilan) / 3);

        echo "\n=== TOTAL NILAI ===\n";
        var_dump($total_nilai);

        // 9. STOP DI SINI DULU (BIAR LIHAT 1 DATA)
        exit;
    }

} else {
    echo "❌ Excel gagal dibaca";
}

?>