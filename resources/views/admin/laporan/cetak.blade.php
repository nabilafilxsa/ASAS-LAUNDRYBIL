<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Toko Laundry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn-print {
            padding: 6px 12px;
            background: #0d6efd;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-bottom: 15px;
        }
        @media print {
            .btn-print { display: none; }
            body { margin: 10px; }
        }
    </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">Cetak Laporan</button>

    <div class="text-center">
        <h2 style="margin: 0;">TOKO LAUNDRY</h2>
        <p style="margin: 4px 0;">Laporan Transaksi & Keuangan</p>
        <small>Dicetak pada: {{ date('d/m/Y H:i') }}</small>
    </div>

    <table style="margin-bottom: 15px;">
        <tr>
            <td><strong>Total Transaksi:</strong> {{ $totalTransaksi }}</td>
            <td><strong>Total Berat:</strong> {{ $totalBerat }} kg</td>
            <td><strong>Pendapatan Lunas:</strong> Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            <td><strong>Belum Lunas:</strong> Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th class="text-end">Berat</th>
                <th class="text-end">Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $trx->kode_transaksi }}</td>
                <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                <td>{{ $trx->nama_pelanggan }}</td>
                <td>{{ $trx->layanan->nama_layanan ?? '-' }}</td>
                <td class="text-end">{{ $trx->berat }} kg</td>
                <td class="text-end">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                <td>{{ $trx->status_bayar }}</td>
                <td>{{ $trx->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f2f2f2;">
                <td colspan="5" class="text-end">TOTAL:</td>
                <td class="text-end">{{ $totalBerat }} kg</td>
                <td class="text-end">Rp {{ number_format($totalPendapatan + $totalBelumLunas, 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
