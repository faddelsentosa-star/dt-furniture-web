<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Artikel — {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f1a17;
            margin: 0;
            padding: 16px 20px;
        }
        .kop-table {
            width: 100%;
            border-bottom: 3px double #1f1a17;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-logo {
            width: 64px;
            vertical-align: middle;
        }
        .kop-logo img {
            width: 58px;
            height: 58px;
            border: none;
            padding: 0;
        }
        .kop-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 2px 0;
        }
        .kop-tagline {
            font-size: 10.5px;
            color: #7c5830;
            margin: 0 0 3px 0;
            font-weight: bold;
        }
        .kop-contact {
            font-size: 9.5px;
            color: #555;
        }
        .report-header {
            width: 100%;
            margin-bottom: 12px;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .report-meta {
            font-size: 10px;
            color: #555;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #c9bba8;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.data-table thead th {
            background-color: #2d231d;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #faf7f2;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .summary-box {
            background-color: #f5efe6;
            border: 1px solid #d7c7b2;
            padding: 10px 12px;
            margin-bottom: 18px;
            font-size: 10.5px;
        }
        .signature-wrap {
            width: 100%;
            margin-top: 20px;
        }
        .signature-box {
            width: 220px;
            float: right;
            text-align: center;
            font-size: 10.5px;
        }
        .signature-space {
            height: 55px;
        }
    </style>
</head>
<body>
    <table class="kop-table" cellspacing="0" cellpadding="0">
        <tr>
            @if(!empty($logoDataUri))
                <td class="kop-logo">
                    <img src="{{ $logoDataUri }}" alt="Logo">
                </td>
            @endif
            <td>
                <div class="kop-title">{{ $profil->nama_perusahaan ?? 'DT Furniture' }}</div>
                <div class="kop-tagline">{{ $profil->tagline ?? 'Spesialis Furniture Kayu & Interior Custom' }}</div>
                <div class="kop-contact">
                    {{ $profil->alamat ?? 'Jl. Raya Furniture No. 88, Jepara' }} &bull;
                    Telp/WA: {{ $profil->telepon ?? '0812-3456-7890' }} &bull;
                    Email: {{ $profil->email ?? 'info@dtfurniture.com' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="report-header" cellspacing="0" cellpadding="0">
        <tr>
            <td>
                <div class="report-title">Laporan Publikasi Artikel &amp; Berita</div>
                <div class="report-meta">Tanggal Cetak: {{ $tanggalCetak }}</div>
            </td>
            <td class="text-right">
                <div class="report-meta"><strong>Total Data:</strong> {{ $totalArtikel }} Artikel</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="28" class="text-center">No</th>
                <th width="160">Judul Artikel</th>
                <th width="85">Kategori</th>
                <th width="85">Tanggal</th>
                <th>Ringkasan Konten</th>
            </tr>
        </thead>
        <tbody>
            @forelse($artikels as $index => $artikel)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $artikel->judul }}</strong></td>
                    <td>{{ $artikel->kategori }}</td>
                    <td>{{ $artikel->tanggal_publikasi?->translatedFormat('d M Y') }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($artikel->konten), 140) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data artikel.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <strong>Total Artikel Terpublikasi:</strong> {{ $totalArtikel }} artikel
    </div>

    <div class="signature-wrap">
        <div class="signature-box">
            <div>Mengetahui,</div>
            <div><strong>Redaksi {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</strong></div>
            <div class="signature-space"></div>
            <div>( _______________________ )</div>
        </div>
    </div>
</body>
</html>
