<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai SMK - Rekayasa Perangkat Lunak</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1e40af;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #1e40af;
            font-size: 28px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header .school-name {
            font-size: 32px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .document-title {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }

        .document-title h2 {
            font-size: 24px;
            color: #0f172a;
            display: inline-block;
            padding-bottom: 10px;
            border-bottom: 3px solid #f59e0b;
            font-weight: bold;
        }

        .student-info {
            background: #f8fafc;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #1e40af;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }

        .info-item {
            display: flex;
            font-size: 15px;
        }

        .info-label {
            font-weight: 600;
            width: 140px;
            color: #0f172a;
        }

        .info-value {
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            font-size: 14px;
        }

        thead {
            background: #1e40af;
            color: white;
        }

        thead th {
            padding: 15px 10px;
            text-align: center;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 13px;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        tbody td {
            padding: 12px 10px;
        }

        tbody td:first-child {
            font-weight: 600;
            color: #1e40af;
        }

        tbody td:nth-child(2) {
            color: #334155;
        }

        tbody td:nth-child(3),
        tbody td:nth-child(4),
        tbody td:nth-child(5),
        tbody td:nth-child(6),
        tbody td:nth-child(7),
        tbody td:nth-child(8) {
            text-align: center;
            font-weight: 600;
            color: #0f172a;
        }

        .grade-a { color: #059669 !important; }
        .grade-b { color: #3b82f6 !important; }
        .grade-c { color: #f59e0b !important; }
        .grade-empty { color: #cbd5e1 !important; }

        .summary-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .summary-card {
            background: #f8fafc;
            padding: 25px;
            border-radius: 8px;
            border-top: 4px solid #1e40af;
        }

        .summary-card h3 {
            color: #0f172a;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .semester-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .semester-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
        }

        .semester-name {
            font-weight: 600;
            color: #334155;
        }

        .semester-gpa {
            font-weight: 700;
            color: #1e40af;
            font-size: 16px;
        }

        .cumulative-card {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            border-top: none;
        }

        .cumulative-card h3 {
            color: white;
            border-bottom-color: rgba(255, 255, 255, 0.3);
        }

        .cumulative-value {
            text-align: center;
            margin: 20px 0;
        }

        .cumulative-value .value {
            font-size: 48px;
            font-weight: bold;
            color: #fbbf24;
        }

        .cumulative-value .label {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            margin-top: 5px;
        }

        .achievement {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            margin-top: 15px;
        }

        .achievement-label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 5px;
        }

        .achievement-value {
            font-size: 18px;
            font-weight: 700;
            color: #fbbf24;
        }

        .legend {
            background: #fffbeb;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            border-left: 4px solid #f59e0b;
        }

        .legend h4 {
            color: #92400e;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 700;
        }

        .legend-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            font-size: 13px;
            color: #78350f;
        }

        .print-button {
            display: block;
            margin: 30px auto 0;
            padding: 12px 30px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .print-button:hover {
            background: #1e3a8a;
        }

        .signature-section {
            display: none;
            margin-top: 60px;
            text-align: right;
        }

        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 250px;
        }

        .signature-space {
            height: 80px;
        }

        .signature-name {
            font-weight: 600;
            border-top: 2px solid #0f172a;
            padding-top: 8px;
            display: inline-block;
            min-width: 200px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 20px;
            }

            .print-button {
                display: none;
            }

            .signature-section {
                display: block;
            }

            tbody tr:hover {
                background-color: transparent;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .header .school-name {
                font-size: 24px;
            }

            .document-title h2 {
                font-size: 20px;
            }

            table {
                font-size: 12px;
            }

            thead th {
                padding: 10px 5px;
                font-size: 11px;
            }

            tbody td {
                padding: 8px 5px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="school-name">SMK NEGERI 1 JAKARTA</div>
            <p>Jl. Pendidikan No. 45, Jakarta Selatan 12345</p>
            <p>Telp: (021) 7654321 | Email: info@smkn1jakarta.sch.id</p>
        </div>

        <!-- Document Title -->
        <div class="document-title">
            <h2>TRANSKRIP NILAI SISWA</h2>
        </div>

        <!-- Student Info -->
        <div class="student-info">
            <div class="info-grid">
                <div>
                    <div class="info-item">
                        <span class="info-label">Nama Siswa</span>
                        <span class="info-value">: Andi Pratama Wijaya</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">NISN</span>
                        <span class="info-value">: 0051234567</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">NIS</span>
                        <span class="info-value">: 2021/0123</span>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <span class="info-label">Kompetensi Keahlian</span>
                        <span class="info-value">: Rekayasa Perangkat Lunak</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tahun Masuk</span>
                        <span class="info-value">: 2021</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tahun Lulus</span>
                        <span class="info-value">: 2024</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transcript Table -->
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th>SM1</th>
                    <th>SM2</th>
                    <th>SM3</th>
                    <th>SM4</th>
                    <th>SM5</th>
                    <th>SM6</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kelompok A: Mata Pelajaran Umum -->
                <tr style="background-color: #f1f5f9;">
                    <td colspan="8" style="font-weight: 700; color: #1e40af; padding: 10px;">KELOMPOK A - MATA PELAJARAN UMUM</td>
                </tr>
                <tr>
                    <td>A1</td>
                    <td>Pendidikan Agama dan Budi Pekerti</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-a">92</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">93</td>
                    <td class="grade-a">94</td>
                </tr>
                <tr>
                    <td>A2</td>
                    <td>Pendidikan Pancasila dan Kewarganegaraan</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">92</td>
                </tr>
                <tr>
                    <td>A3</td>
                    <td>Bahasa Indonesia</td>
                    <td class="grade-b">85</td>
                    <td class="grade-b">86</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                </tr>
                <tr>
                    <td>A4</td>
                    <td>Matematika</td>
                    <td class="grade-b">84</td>
                    <td class="grade-b">85</td>
                    <td class="grade-b">86</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                </tr>
                <tr>
                    <td>A5</td>
                    <td>Sejarah Indonesia</td>
                    <td class="grade-a">87</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">91</td>
                </tr>
                <tr>
                    <td>A6</td>
                    <td>Bahasa Inggris</td>
                    <td class="grade-b">86</td>
                    <td class="grade-a">87</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-a">92</td>
                </tr>

                <!-- Kelompok B: Mata Pelajaran Umum -->
                <tr style="background-color: #f1f5f9;">
                    <td colspan="8" style="font-weight: 700; color: #1e40af; padding: 10px;">KELOMPOK B - MATA PELAJARAN UMUM</td>
                </tr>
                <tr>
                    <td>B1</td>
                    <td>Seni Budaya</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>B2</td>
                    <td>Pendidikan Jasmani, Olahraga dan Kesehatan</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-a">92</td>
                    <td class="grade-a">93</td>
                    <td class="grade-a">92</td>
                    <td class="grade-a">94</td>
                </tr>

                <!-- Kelompok C1: Dasar Program Keahlian -->
                <tr style="background-color: #f1f5f9;">
                    <td colspan="8" style="font-weight: 700; color: #1e40af; padding: 10px;">KELOMPOK C1 - DASAR PROGRAM KEAHLIAN</td>
                </tr>
                <tr>
                    <td>C1.1</td>
                    <td>Simulasi dan Komunikasi Digital</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C1.2</td>
                    <td>Fisika</td>
                    <td class="grade-b">84</td>
                    <td class="grade-b">85</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C1.3</td>
                    <td>Kimia</td>
                    <td class="grade-b">82</td>
                    <td class="grade-b">83</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>

                <!-- Kelompok C2: Kompetensi Keahlian -->
                <tr style="background-color: #f1f5f9;">
                    <td colspan="8" style="font-weight: 700; color: #1e40af; padding: 10px;">KELOMPOK C2 - KOMPETENSI KEAHLIAN RPL</td>
                </tr>
                <tr>
                    <td>C2.1</td>
                    <td>Pemrograman Dasar</td>
                    <td class="grade-a">92</td>
                    <td class="grade-a">93</td>
                    <td class="grade-a">94</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.2</td>
                    <td>Dasar Design Grafis</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.3</td>
                    <td>Sistem Komputer</td>
                    <td class="grade-a">87</td>
                    <td class="grade-a">88</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.4</td>
                    <td>Komputer dan Jaringan Dasar</td>
                    <td class="grade-a">86</td>
                    <td class="grade-a">87</td>
                    <td class="grade-a">88</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.5</td>
                    <td>Pemrograman Berorientasi Objek</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-a">91</td>
                    <td class="grade-a">92</td>
                    <td class="grade-a">93</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.6</td>
                    <td>Basis Data</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                    <td class="grade-a">92</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.7</td>
                    <td>Pemrograman Web dan Perangkat Bergerak</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-a">89</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">92</td>
                    <td class="grade-a">93</td>
                </tr>
                <tr>
                    <td>C2.8</td>
                    <td>Produk Kreatif dan Kewirausahaan</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-a">88</td>
                    <td class="grade-a">90</td>
                    <td class="grade-a">91</td>
                </tr>
                <tr>
                    <td>C2.9</td>
                    <td>Praktik Kerja Lapangan (PKL)</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-a">95</td>
                    <td class="grade-empty">-</td>
                </tr>
                <tr>
                    <td>C2.10</td>
                    <td>Uji Kompetensi Keahlian</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-empty">-</td>
                    <td class="grade-a">96</td>
                </tr>
            </tbody>
        </table>

        <!-- Summary Section -->
        <div class="summary-section">
            <!-- Semester GPA -->
            <div class="summary-card">
                <h3>Rata-rata Nilai Per Semester</h3>
                <div class="semester-list">
                    <div class="semester-item">
                        <span class="semester-name">Semester 1</span>
                        <span class="semester-gpa">87.3</span>
                    </div>
                    <div class="semester-item">
                        <span class="semester-name">Semester 2</span>
                        <span class="semester-gpa">88.1</span>
                    </div>
                    <div class="semester-item">
                        <span class="semester-name">Semester 3</span>
                        <span class="semester-gpa">89.5</span>
                    </div>
                    <div class="semester-item">
                        <span class="semester-name">Semester 4</span>
                        <span class="semester-gpa">90.2</span>
                    </div>
                    <div class="semester-item">
                        <span class="semester-name">Semester 5</span>
                        <span class="semester-gpa">91.4</span>
                    </div>
                    <div class="semester-item">
                        <span class="semester-name">Semester 6</span>
                        <span class="semester-gpa">92.8</span>
                    </div>
                </div>
            </div>

            <!-- Cumulative Average -->
            <div class="summary-card cumulative-card">
                <h3>Ringkasan Kelulusan</h3>
                <div class="cumulative-value">
                    <div class="value">89.88</div>
                    <div class="label">Rata-rata Nilai Akhir</div>
                </div>
                <div class="achievement">
                    <div class="achievement-label">Predikat Kelulusan</div>
                    <div class="achievement-value">SANGAT MEMUASKAN</div>
                </div>
            </div>
        </div>

        <!-- Legend -->
        <div class="legend">
            <h4>KETERANGAN NILAI:</h4>
            <div class="legend-grid">
                <div>91 - 100 = Sangat Baik (A)</div>
                <div>81 - 90 = Baik (B)</div>
                <div>71 - 80 = Cukup (C)</div>
                <div>≤ 70 = Kurang (D)</div>
                <div>- = Belum diambil</div>
            </div>
        </div>

        <!-- Print Button -->
        <!-- <button class="print-button" onclick="window.print()">🖨️ Cetak Transkrip</button> -->

        <!-- Signature (only visible when printed) -->
        <!-- <div class="signature-section">
            <p style="margin-bottom: 5px;">Jakarta, <span id="currentDate"></span></p>
            <p style="margin-bottom: 60px;">Kepala Sekolah,</p>
            <div class="signature-box">
                <div class="signature-space"></div>
                <div class="signature-name">Drs. Budi Santoso, M.Pd</div>
                <div style="font-size: 13px; color: #64748b; margin-top: 5px;">NIP. 197001011995031001</div>
            </div>
        </div> -->
    </div>

<script>
    // Wait for document to fully load before executing
    window.onload = function() {
        // Set current date for signature
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const today = new Date();
        const dateString = today.getDate() + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();
        
        // Check if element exists before setting content
        const currentDateElement = document.getElementById('currentDate');
        if (currentDateElement) {
            currentDateElement.textContent = dateString;
        }

        // Add small delay before printing to ensure content is fully rendered
        setTimeout(function() {
            window.print();
        }, 500);
    }
</script>
</body>
</html>