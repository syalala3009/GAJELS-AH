<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Akun Siswa</title>
    <style>
        @page {
            margin: 20mm;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #f97316;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18pt;
            color: #f97316;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 14pt;
            color: #666;
            font-weight: normal;
        }
        
        .header p {
            margin: 5px 0 0 0;
            font-size: 9pt;
            color: #999;
        }
        
        .info-box {
            background: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #f97316;
        }
        
        .info-box p {
            margin: 3px 0;
            font-size: 9pt;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table thead {
            background: #f97316;
            color: white;
        }
        
        table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 9pt;
            font-weight: bold;
            border: 1px solid #ddd;
        }
        
        table td {
            padding: 6px 5px;
            font-size: 8pt;
            border: 1px solid #ddd;
        }
        
        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        table tbody tr:hover {
            background: #fff3e0;
        }
        
        .no-col {
            width: 30px;
            text-align: center;
        }
        
        .nama-col {
            width: 120px;
        }
        
        .nopeserta-col {
            width: 90px;
            font-family: 'Courier New', monospace;
        }
        
        .email-col {
            width: 140px;
            font-family: 'Courier New', monospace;
            font-size: 7pt;
        }
        
        .password-col {
            width: 60px;
            font-family: 'Courier New', monospace;
            text-align: center;
        }
        
        .sekolah-col {
            width: 100px;
            font-size: 7pt;
        }
        
        .jurusan-col {
            font-size: 7pt;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
            text-align: center;
            font-size: 8pt;
            color: #999;
        }
        
        .note {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            margin-top: 20px;
            border-radius: 4px;
        }
        
        .note h4 {
            margin: 0 0 5px 0;
            color: #856404;
            font-size: 10pt;
        }
        
        .note p {
            margin: 3px 0;
            font-size: 8pt;
            color: #856404;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK TUNAS MEDIA</h1>
        <h2>Data Akun Siswa - Seleksi Bakat & Minat</h2>
        <p>Dicetak pada: {{ $tanggal_export }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th class="no-col">No</th>
                <th class="nama-col">Nama Lengkap</th>
                <th class="nopeserta-col">No Peserta</th>
                <th class="email-col">Email / Username</th>
                <th class="password-col">Password</th>
                <th class="sekolah-col">Sekolah Asal</th>
                <th class="jurusan-col">Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesertas as $index => $peserta)
                <tr>
                    <td class="no-col">{{ $index + 1 }}</td>
                    <td class="nama-col">{{ $peserta->nama }}</td>
                    <td class="nopeserta-col">{{ $peserta->no_peserta }}</td>
                    <td class="email-col">{{ $peserta->user->email ?? '-' }}</td>
                    <td class="password-col">{{ $peserta->tanggal_lahir->format('dmY') }}</td>
                    <td class="sekolah-col">{{ \Str::limit($peserta->sekolah_asal, 30) }}</td>
                    <td class="jurusan-col">{{ \Str::limit($peserta->jurusan, 25) }}</td>
                </tr>
                
                @if(($index + 1) % 30 == 0 && !$loop->last)
                    </tbody>
                    </table>
                    <div class="page-break"></div>
                    
                    <div class="header">
                        <h1>SMK TUNAS MEDIA</h1>
                        <h2>Data Akun Siswa - Seleksi Bakat & Minat</h2>
                        <p>Dicetak pada: {{ $tanggal_export }} (Lanjutan)</p>
                    </div>
                    
                    <table>
                    <thead>
                        <tr>
                            <th class="no-col">No</th>
                            <th class="nama-col">Nama Lengkap</th>
                            <th class="nopeserta-col">No Peserta</th>
                            <th class="email-col">Email / Username</th>
                            <th class="password-col">Password</th>
                            <th class="sekolah-col">Sekolah Asal</th>
                            <th class="jurusan-col">Jurusan</th>
                        </tr>
                    </thead>
                    <tbody>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="note">
        <h4>Catatan Penting:</h4>
        <p>• Username untuk login bisa menggunakan <strong>No Peserta</strong> atau <strong>Email</strong></p>
        <p>• Password adalah tanggal lahir siswa dengan format <strong>ddmmyyyy</strong> (8 digit)</p>
        <p>• Contoh: Lahir 15 Agustus 2008 → Password: <strong>15082008</strong></p>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh Sistem Seleksi Bakat & Minat SMK Tunas Media</p>
        <p>© {{ date('Y') }} SMK Tunas Media - School of Technology & Business</p>
    </div>
</body>
</html>
