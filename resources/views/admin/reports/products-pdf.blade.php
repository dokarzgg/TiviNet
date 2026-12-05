<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Produk - {{ $company->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
            padding: 16px 20px;
        }
        .kop {
            border-bottom: 3px solid #1d4ed8;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-company {
            font-size: 18px;
            font-weight: bold;
            color: #0b1f3a;
            margin: 0 0 2px 0;
        }
        .kop-tagline {
            font-size: 10px;
            color: #1d4ed8;
            margin: 0 0 4px 0;
        }
        .kop-contact {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #0b1f3a;
            margin: 10px 0 4px 0;
            letter-spacing: 0.4px;
        }
        .report-meta {
            text-align: center;
            font-size: 10px;
            color: #475569;
            margin: 0 0 14px 0;
        }
        .meta-bar {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10px;
            border-collapse: collapse;
        }
        .meta-bar td {
            padding: 2px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        table.data th {
            background-color: #0b1f3a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #0b1f3a;
            font-size: 10px;
        }
        table.data td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        table.data tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-aktif {
            color: #166534;
            font-weight: bold;
        }
        .badge-nonaktif {
            color: #64748b;
            font-weight: bold;
        }
        .footer {
            margin-top: 22px;
            font-size: 9.5px;
            color: #475569;
        }
        .signature {
            margin-top: 24px;
            width: 220px;
            margin-left: auto;
            text-align: center;
            font-size: 10px;
        }
        .signature-line {
            margin-top: 44px;
            border-top: 1px solid #334155;
            padding-top: 4px;
            font-weight: bold;
            color: #0b1f3a;
        }
    </style>
</head>
<body>
    <div class="kop">
        <p class="kop-company">{{ $company->name }}</p>
        <p class="kop-tagline">{{ $company->tagline }}</p>
        <p class="kop-contact">
            Alamat: {{ $company->address }} |
            WhatsApp: {{ $company->whatsapp_display }} |
            Email: {{ $company->email }}
        </p>
    </div>

    <h1 class="report-title">LAPORAN DAFTAR PRODUK / PAKET LAYANAN INTERNET</h1>
    <p class="report-meta">
        @if ($filterCategory || $filterStatus)
            Filter:
            {{ $filterCategory ? 'Kategori ' . $filterCategory : 'Semua Kategori' }}
            /
            {{ $filterStatus ? 'Status ' . ucfirst($filterStatus) : 'Semua Status' }}
        @else
            Seluruh Paket Layanan Terdaftar
        @endif
    </p>

    <table class="meta-bar">
        <tr>
            <td><strong>Tanggal Cetak:</strong> {{ $printedAt->format('d/m/Y H:i') }} WIB</td>
            <td class="text-right"><strong>Total Paket:</strong> {{ $products->count() }} paket</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">No</th>
                <th style="width: 115px;">Nama Paket</th>
                <th style="width: 95px;">Kategori</th>
                <th class="text-center" style="width: 68px;">Kecepatan</th>
                <th class="text-right" style="width: 85px;">Harga / Bulan</th>
                <th>Ringkasan</th>
                <th class="text-center" style="width: 55px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $product)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $product->name }}</strong>
                        @if ($product->is_popular)
                            <br><small>(Terlaris)</small>
                        @endif
                    </td>
                    <td>{{ $product->category_label }}</td>
                    <td class="text-center">{{ $product->speed_mbps }} Mbps</td>
                    <td class="text-right">{{ $product->price_rupiah }}</td>
                    <td>{{ $product->summary }}</td>
                    <td class="text-center">
                        <span class="{{ $product->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data produk untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari Panel Administrator {{ $company->name }} pada {{ $printedAt->format('d/m/Y H:i') }} WIB.
    </div>

    <div class="signature">
        <div>Administrator,</div>
        <div class="signature-line">{{ $printedBy }}</div>
    </div>
</body>
</html>
