<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai Peserta Didik - SMK</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            background-color: #fff;
            padding: 20px;
            font-size: 11pt;
        }
        
        .container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 15mm;
        }
        
        .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: #ddd;
            border: 2px solid #333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            text-align: center;
        }
        
        .header-text {
            flex: 1;
            text-align: center;
            padding: 0 15px;
        }
        
        .header-text h1 {
            font-size: 13pt;
            font-weight: bold;
            margin: 2px 0;
        }
        
        .header-text h2 {
            font-size: 11pt;
            font-weight: bold;
            margin: 2px 0;
        }
        
        .header-text p {
            font-size: 9pt;
            margin: 1px 0;
        }
        
        .title {
            text-align: center;
            margin: 15px 0 10px 0;
        }
        
        .title h3 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        
        .title p {
            font-size: 10pt;
        }
        
        .student-info {
            margin: 15px 0;
            font-size: 10pt;
        }
        
        .student-info table {
            width: 100%;
        }
        
        .student-info td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .student-info td:first-child {
            width: 200px;
        }
        
        .student-info td:nth-child(2) {
            width: 10px;
        }
        
        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 9pt;
        }
        
        .grades-table th,
        .grades-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }
        
        .grades-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .grades-table td.subject-name {
            text-align: left;
            padding-left: 8px;
        }
        
        .grades-table .group-header {
            background-color: #e0e0e0;
            font-weight: bold;
            text-align: left;
            padding-left: 8px;
        }
        
        .summary {
            margin: 15px 0;
            font-size: 10pt;
        }
        
        .summary table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary td {
            padding: 3px 0;
        }
        
        .footer-section {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 10pt;
        }
        
        .legend {
            width: 45%;
        }
        
        .legend table {
            width: 100%;
            font-size: 9pt;
        }
        
        .legend td {
            padding: 2px;
        }
        
        .signature {
            width: 45%;
            text-align: center;
        }
        
        .signature-space {
            margin-top: 60px;
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 200px;
        }
        
        .stamp-area {
            position: relative;
            height: 100px;
            margin: 10px 0;
        }
        
        .qr-code {
            margin-top: 20px;
            text-align: left;
            font-size: 9pt;
        }
        
        .qr-placeholder {
            width: 100px;
            height: 100px;
            border: 1px solid #000;
            display: inline-block;
            background: #f0f0f0;
        }
        
        .note {
            margin-top: 15px;
            font-size: 9pt;
            font-style: italic;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .container {
                padding: 10mm;
            }
            .no-print {
                display: none;
            }
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        
        .print-button:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <!-- <button class="print-button no-print" onclick="window.print()">🖨️ Cetak Transkrip</button> -->
    
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                [LOGO<br>PROVINSI]
            </div>
            <div class="header-text">
                <h1>PEMERINTAH PROVINSI JAWA TENGAH</h1>
                <h1>DINAS PENDIDIKAN DAN KEBUDAYAAN</h1>
                <h2>UNIT PELAKSANA TEKNIS</h2>
                <h1>SMK ISLAM DIPONEGORO</h1>
                <p>Jalan Wastukencana No. 3 Telp. (022) 4231189 Fax. (022) 4231189</p>
                <p>Website: https://www.smkdiponegoro.sch.id</p>
                <p>Email: info@smkn1bandung.sch.id</p>
            </div>
            <div class="logo">
                [LOGO<br>SEKOLAH]
            </div>
        </div>
        
        <!-- Title -->
        <div class="title">
            <h3>TRANSKRIP NILAI PESERTA DIDIK</h3>
            <p>Nomor : 421.3/638/SMA.05/PPG/Adm/2023</p>
        </div>
        
        <!-- Student Information -->
        <div class="student-info">
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tempat, Tanggal Lahir</td>
                    <td>:</td>
                    <td>Bandung, 15 Mei 2006</td>
                </tr>
                <tr>
                    <td>Nama Orang Tua / Wali</td>
                    <td>:</td>
                    <td>Ahmad Suryadi</td>
                </tr>
                <tr>
                    <td>Nomor Induk Siswa</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Nomor Induk Siswa Nasional</td>
                    <td>:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Peminatan / Jurusan</td>
                    <td>:</td>
                    <td>Rekayasa Perangkat Lunak (RPL)</td>
                </tr>
            </table>
        </div>
        
        <!-- Grades Table -->
        <table class="grades-table">
            <thead>
                <tr>
                    <th rowspan="3">NO.</th>
                    <th rowspan="3">Mata Pelajaran<br>(Kurikulum 2013)</th>
                    <th colspan="2">SM1</th>
                    <th colspan="2">SMA2</th>
                    <th colspan="2">SM3</th>
                    <th colspan="2">SPA4</th>
                    <th colspan="2">SM5</th>
                    <th colspan="2">SM6</th>
                    <th rowspan="3">Rerata</th>
                    <th rowspan="3">a-S</th>
                </tr>
                <tr>
                    <th>P</th>
                    <th>K</th>
                    <th>P</th>
                    <th>K</th>
                    <th>P</th>
                    <th>K</th>
                    <th>P</th>
                    <th>K</th>
                    <th>P</th>
                    <th>K</th>
                    <th>P</th>
                    <th>K</th>
                </tr>
                <tr>
                    <th colspan="2">70</th>
                    <th colspan="2">70</th>
                    <th colspan="2">71</th>
                    <th colspan="2">71</th>
                    <th colspan="2">72</th>
                    <th colspan="2">72</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kelompok A (Wajib) -->
                <tr>
                    <td colspan="16" class="group-header">Kelompok A (Wajib)</td>
                </tr>
                <tr>
                    <td>1</td>
                    <td class="subject-name">Pendidikan Agama dan Budi Pekerti</td>
                    <td>80</td><td>82</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>88</td><td>89</td>
                    <td>90</td><td>91</td>
                    <td>87.5</td>
                    <td>90.0</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td class="subject-name">Pendidikan Pancasila dan Kewarganegaraan</td>
                    <td>78</td><td>80</td>
                    <td>82</td><td>83</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>86</td><td>87</td>
                    <td>88</td><td>89</td>
                    <td>85.0</td>
                    <td>88.0</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td class="subject-name">Bahasa Indonesia</td>
                    <td>82</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>90</td><td>91</td>
                    <td>92</td><td>93</td>
                    <td>88.0</td>
                    <td>92.0</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td class="subject-name">Bahasa Inggris</td>
                    <td>75</td><td>77</td>
                    <td>80</td><td>82</td>
                    <td>83</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>84.0</td>
                    <td>88.0</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td class="subject-name">Matematika</td>
                    <td>80</td><td>82</td>
                    <td>83</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>91</td><td>92</td>
                    <td>86.5</td>
                    <td>90.0</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td class="subject-name">Sejarah Indonesia</td>
                    <td>78</td><td>80</td>
                    <td>81</td><td>82</td>
                    <td>83</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>84.5</td>
                    <td>88.0</td>
                </tr>
                
                <!-- Kelompok B (Wajib) -->
                <tr>
                    <td colspan="16" class="group-header">Kelompok B (Wajib)</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td class="subject-name">Seni Budaya</td>
                    <td>82</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>91</td><td>92</td>
                    <td>93</td><td>94</td>
                    <td>88.5</td>
                    <td>92.0</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td class="subject-name">Pendidikan Jasmani, Olahraga dan Kesehatan</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>91</td><td>92</td>
                    <td>92</td><td>93</td>
                    <td>94</td><td>95</td>
                    <td>90.5</td>
                    <td>93.0</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td class="subject-name">Prakarya dan Kewirausahaan</td>
                    <td>80</td><td>82</td>
                    <td>83</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>91</td><td>92</td>
                    <td>86.5</td>
                    <td>90.0</td>
                </tr>
                
                <!-- Kelompok C (Peminatan) -->
                <tr>
                    <td colspan="16" class="group-header">Kelompok C (Peminatan)</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td class="subject-name">Pemrograman Dasar</td>
                    <td>85</td><td>87</td>
                    <td>88</td><td>89</td>
                    <td>90</td><td>91</td>
                    <td>92</td><td>93</td>
                    <td>93</td><td>94</td>
                    <td>95</td><td>96</td>
                    <td>91.5</td>
                    <td>94.0</td>
                </tr>
                <tr>
                    <td>11</td>
                    <td class="subject-name">Basis Data</td>
                    <td>83</td><td>85</td>
                    <td>86</td><td>87</td>
                    <td>88</td><td>89</td>
                    <td>90</td><td>91</td>
                    <td>92</td><td>93</td>
                    <td>94</td><td>95</td>
                    <td>89.5</td>
                    <td>93.0</td>
                </tr>
                <tr>
                    <td>12</td>
                    <td class="subject-name">Pemrograman Berorientasi Objek</td>
                    <td>82</td><td>84</td>
                    <td>85</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>91</td><td>92</td>
                    <td>93</td><td>94</td>
                    <td>88.5</td>
                    <td>92.0</td>
                </tr>
                <tr>
                    <td>13</td>
                    <td class="subject-name">Pemrograman Web dan Mobile</td>
                    <td>84</td><td>86</td>
                    <td>87</td><td>88</td>
                    <td>89</td><td>90</td>
                    <td>91</td><td>92</td>
                    <td>93</td><td>94</td>
                    <td>95</td><td>96</td>
                    <td>90.5</td>
                    <td>94.0</td>
                </tr>
                <tr>
                    <td>14</td>
                    <td class="subject-name">Produk Kreatif dan Kewirausahaan</td>
                    <td>81</td><td>83</td>
                    <td>84</td><td>85</td>
                    <td>86</td><td>87</td>
                    <td>88</td><td>89</td>
                    <td>90</td><td>91</td>
                    <td>92</td><td>93</td>
                    <td>87.5</td>
                    <td>91.0</td>
                </tr>
                
                <!-- Summary Row -->
                <tr style="font-weight: bold;">
                    <td colspan="2">Jumlah</td>
                    <td colspan="2">1143</td>
                    <td colspan="2">1182</td>
                    <td colspan="2">1208</td>
                    <td colspan="2">1247</td>
                    <td colspan="2">1268</td>
                    <td colspan="2">1294</td>
                    <td colspan="2">1237</td>
                </tr>
                <tr style="font-weight: bold;">
                    <td colspan="2">Rata-rata</td>
                    <td colspan="2">81.6</td>
                    <td colspan="2">84.4</td>
                    <td colspan="2">86.3</td>
                    <td colspan="2">89.1</td>
                    <td colspan="2">90.6</td>
                    <td colspan="2">92.4</td>
                    <td colspan="2">88.4</td>
                </tr>
                <tr style="font-weight: bold;">
                    <td colspan="2">Indek Prestasi Kumulatif</td>
                    <td colspan="14">3.28</td>
                </tr>
                <tr style="font-weight: bold;">
                    <td colspan="2">Predikat</td>
                    <td colspan="14">Sangat Memuaskan</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Footer Section -->
        <div class="footer-section">
            <div class="legend">
                <p><strong>Keterangan:</strong></p>
                <table>
                    <tr>
                        <td>P</td>
                        <td>:</td>
                        <td>Nilai Pengetahuan</td>
                        <td>IPK</td>
                        <td>:</td>
                        <td>Indek Prestasi Kumulatif</td>
                    </tr>
                    <tr>
                        <td>K</td>
                        <td>:</td>
                        <td>Nilai Keterampilan</td>
                        <td>Predikat</td>
                        <td>:</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>AS</td>
                        <td>:</td>
                        <td>Nilai Akhir Semester</td>
                        <td>93 - 100</td>
                        <td>:</td>
                        <td>Sangat Memuaskan</td>
                    </tr>
                    <tr>
                        <td>NGPA</td>
                        <td>:</td>
                        <td>Kriteria Ketuntasan Minimal</td>
                        <td>84 - 92</td>
                        <td>:</td>
                        <td>Memuaskan</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>75 - 83</td>
                        <td>:</td>
                        <td>Cukup Memuaskan</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>< 75</td>
                        <td>:</td>
                        <td>Kurang Memuaskan</td>
                    </tr>
                </table>
            </div>
            
            <div class="signature">
                <p>Bandung, 25 Juni 2023</p>
                <p><strong>Kepala Sekolah,</strong></p>
                <div class="stamp-area">
                    <div style="width: 120px; height: 120px; border: 2px dashed #999; border-radius: 50%; margin: 10px auto; display: flex; align-items: center; justify-content: center; font-size: 9pt;">
                        [CAP SEKOLAH]
                    </div>
                </div>
                <div style="margin-top: 10px;">
                    <div class="signature-space" style="min-width: 180px; margin-bottom: 5px;"></div>
                    <p><strong>Drs. Supardi, M.Pd.</strong></p>
                    <p>NIP. 197008182005021010</p>
                </div>
            </div>
        </div>
        
        <!-- QR Code Section -->
        <div class="qr-code">
            <div class="qr-placeholder" style="display: inline-block; vertical-align: top;"></div>
        </div>
        
        <!-- Note -->
        <div class="note">
            <p><strong>Catatan:</strong></p>
            <p>Transkrip nilai ini dicetak/generated tanpa tanda tangan oleh sistem informasi akademik peserta didik</p>
        </div>
    </div>
</body>
</html>

<script>
    window.print();
</script>