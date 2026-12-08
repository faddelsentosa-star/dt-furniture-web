<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk — {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</title>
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
            color: #1f1a17;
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
            margin: 0;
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
        .badge-ok {
            color: #146c43;
            font-weight: bold;
        }
        .badge-no {
            color: #6c757d;
            font-weight: bold;
        }
        .summary-box {
            background-color: #f5efe6;
            border: 1px solid #d7c7b2;
            padding: 10px 12px;
            margin-bottom: 18px;
        }
        .summary-table {
            width: 100%;
        }
        .summary-table td {
            font-size: 10.5px;
            padding: 2px 0;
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
                <div class="report-title">Laporan Katalog Produk &amp; Layanan Furniture</div>
                <div class="report-meta">Tanggal Cetak: {{ $tanggalCetak }}</div>
            </td>
            <td class="text-right">
                <div class="report-meta"><strong>Total Data:</strong> {{ $totalProduk }} Produk</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="28" class="text-center">No</th>
                <th width="150">Nama Produk</th>
                <th width="70">Kategori</th>
                <th>Deskripsi Singkat</th>
                <th width="95" class="text-right">Harga</th>
                <th width="65" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produks as $index => $produk)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $produk->nama_produk }}</strong></td>
                    <td>{{ $produk->kategori }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($produk->deskripsi, 110) }}</td>
                    <td class="text-right"><strong>{{ $produk->harga_format }}</strong></td>
                    <td class="text-center">
                        @if($produk->status_tersedia)
                            <span class="badge-ok">Tersedia</span>
                        @else
                            <span class="badge-no">Pre-Order</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data produk furniture.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <table class="summary-table" cellspacing="0" cellpadding="0">
            <tr>
                <td><strong>Total Seluruh Produk:</strong> {{ $totalProduk }} item</td>
                <td><strong>Produk Tersedia:</strong> {{ $totalTersedia }} item</td>
                <td class="text-right"><strong>Akumulasi Harga Katalog:</strong> Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="signature-wrap">
        <div class="signature-box">
            <div>Mengetahui,</div>
            <div><strong>Manajemen {{ $profil->nama_perusahaan ?? 'DT Furniture' }}</strong></div>
            <div class="signature-space"></div>
            <div>( _______________________ )</div>
        </div>
    </div>
</body>
</html>
