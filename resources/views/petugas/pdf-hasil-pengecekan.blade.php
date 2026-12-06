<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengecekan - {{ $alat->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1F2937;
            margin: 0;
            padding: 15px;
        }
        .header-box {
            background-color: #12345A;
            color: #ffffff;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 14px;
        }
        .header-box h1 {
            margin: 0;
            font-size: 16px;
            letter-spacing: 0.5px;
        }
        .header-box p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #93C5FD;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            background: #F8FAFC;
        }
        .info-table td {
            padding: 7px 10px;
            border: 1px solid #CBD5E1;
            font-size: 10.5px;
        }
        .info-label {
            font-weight: bold;
            width: 22%;
            background: #EEF2F7;
            color: #12345A;
        }
        .diagram-box {
            text-align: center;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 14px;
            background: #ffffff;
        }
        .diagram-box img {
            max-height: 130px;
            max-width: 100%;
        }
        .checklist-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .checklist-table th {
            background-color: #1D4E89;
            color: #ffffff;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
            border: 1px solid #1D4E89;
        }
        .checklist-table td {
            padding: 8px 10px;
            border: 1px solid #CBD5E1;
            vertical-align: middle;
        }
        .badge-bagus {
            display: inline-block;
            padding: 3px 8px;
            background-color: #DCFCE7;
            color: #166534;
            font-weight: bold;
            border-radius: 4px;
            font-size: 10px;
        }
        .badge-tidak {
            display: inline-block;
            padding: 3px 8px;
            background-color: #FEE2E2;
            color: #991B1B;
            font-weight: bold;
            border-radius: 4px;
            font-size: 10px;
        }
        .catatan-box {
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 18px;
        }
        .catatan-title {
            font-weight: bold;
            color: #12345A;
            margin-bottom: 4px;
        }
        .footer-sign {
            width: 100%;
            margin-top: 20px;
        }
        .footer-sign td {
            width: 50%;
            vertical-align: top;
        }
    </style>
</head>
<body>

    <div class="header-box">
        <h1>LAPORAN HASIL PEMERIKSAAN FASILITAS</h1>
        <p>{{ $template->nama }} &bull; Kode Laporan: {{ $kodeLaporan }}</p>
    </div>

    <!-- Informasi Unit & Petugas -->
    <table class="info-table">
        <tr>
            <td class="info-label">ID Alat</td>
            <td><strong>{{ $alat->id }}</strong></td>
            <td class="info-label">Waktu Cek</td>
            <td>{{ $waktuCek->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="info-label">Kategori / Lokasi</td>
            <td>{{ $alat->kategoriAlat->nama ?? '-' }} ({{ $alat->lokasi ?? '-' }})</td>
            <td class="info-label">Petugas</td>
            <td>{{ $petugas->nama }} ({{ $petugas->id }})</td>
        </tr>
        <tr>
            <td class="info-label">Status Akhir</td>
            <td colspan="3">
                @if($statusHasil === 'bagus')
                    <span class="badge-bagus">BAGUS / TERPENUHI SEMUA</span>
                @else
                    <span class="badge-tidak">KURANG BAGUS / PERLU PERBAIKAN</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Gambar Acuan Pengujian (Jika ada di storage) -->
    @if($pathGambarLokal && file_exists($pathGambarLokal))
        <div class="diagram-box">
            <div style="font-size: 10px; color: #64748B; margin-bottom: 6px;">Diagram Acuan Pengujian</div>
            <img src="{{ $pathGambarLokal }}" alt="Diagram">
        </div>
    @endif

    <!-- Tabel Hasil Jawaban Checklist -->
    <table class="checklist-table">
        <thead>
            <tr>
                <th style="width: 7%; text-align: center;">No</th>
                <th style="width: 68%;">Poin Pemeriksaan</th>
                <th style="width: 25%; text-align: center;">Hasil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daftarTugas as $index => $tugas)
                @php
                    $jawab = $jawabanUser[$tugas->id] ?? 'bagus';
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $tugas->nama }}</td>
                    <td style="text-align: center;">
                        @if($jawab === 'bagus')
                            <span class="badge-bagus">&#10003; Terpenuhi</span>
                        @else
                            <span class="badge-tidak">&#10007; Tidak</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Catatan Pemeriksaan -->
    <div class="catatan-box">
        <div class="catatan-title">Catatan Pemeriksaan:</div>
        <div style="white-space: pre-line;">{{ $catatan !== '' ? $catatan : 'Tidak ada catatan tambahan.' }}</div>
    </div>

    <table class="footer-sign">
        <tr>
            <td style="font-size: 9.5px; color: #64748B;">
                Dokumen ini digenerate otomatis oleh Sistem Inspeksi Digital.<br>
                Tersimpan otomatis ke arsip Google Drive.
            </td>
            <td style="text-align: right;">
                <div style="font-size: 10px; color: #64748B;">Pemeriksa,</div>
                <div style="margin-top: 28px; font-weight: bold; color: #12345A;">{{ $petugas->nama }}</div>
                <div style="font-size: 9.5px; color: #64748B;">ID: {{ $petugas->id }}</div>
            </td>
        </tr>
    </table>

</body>
</html>