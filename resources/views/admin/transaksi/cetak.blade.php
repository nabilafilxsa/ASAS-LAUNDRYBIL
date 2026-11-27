<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota - {{ $transaksi->kode_transaksi }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .nota-box {
            max-width: 300px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 15px;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        hr { border-top: 1px dashed #000; }
        .btn-print {
            display: block;
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            background: #0d6efd;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        @media print {
            .btn-print { display: none; }
            body { margin: 0; }
            .nota-box { border: none; }
        }
    </style>
</head>
<body>
    <div class="nota-box">
        <button class="btn-print" onclick="window.print()">Cetak Nota</button>

        <div class="text-center">
            <h3 style="margin: 0;">TOKO LAUNDRY</h3>
            <small>Jl. Pendidikan No. 123</small>
        </div>
        <hr>

        <div><strong>No:</strong> {{ $transaksi->kode_transaksi }}</div>
        <div><strong>Tgl:</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}</div>
        <div><strong>Pelanggan:</strong> {{ $transaksi->nama_pelanggan }} ({{ $transaksi->no_hp }})</div>
        <div><strong>Kasir:</strong> {{ $transaksi->user->name ?? 'Kasir' }}</div>

        <hr>

        <div style="display: flex; justify-content: space-between;">
            <span>{{ $transaksi->layanan->nama_layanan ?? 'Cucian' }} ({{ $transaksi->berat }} kg)</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        <small style="color: #555;">@ Rp {{ number_format($transaksi->layanan->harga ?? 0, 0, ',', '.') }}/kg</small>

        @if($transaksi->catatan)
        <div style="font-size: 11px; margin-top: 4px;">Catatan: {{ $transaksi->catatan }}</div>
        @endif

        <hr>

        <div style="display: flex; justify-content: space-between; font-weight: bold;">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        <div><strong>Status Bayar:</strong> {{ $transaksi->status_bayar }}</div>
        <div><strong>Status Cucian:</strong> {{ $transaksi->status }}</div>

        <hr>
        <div class="text-center" style="font-size: 11px;">
            Terima kasih atas kunjungan Anda.
        </div>
    </div>
</body>
</html>
