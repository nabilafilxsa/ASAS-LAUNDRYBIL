@extends('layouts.app')

@section('title', 'Laporan Transaksi Laundry')

@section('content')
    <style>
        @media print {
            body { background: white; }
            aside, header, .no-print { display: none !important; }
            main { padding: 0 !important; }
            .print-area { width: 100% !important; box-shadow: none !important; border: none !important; }
        }
    </style>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 no-print">
        <p class="text-gray-500 text-sm">Berikut adalah rekapitulasi seluruh data transaksi.</p>
        <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white font-medium py-2 px-4 rounded-lg shadow-md transition flex items-center justify-center w-full md:w-auto">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Laporan
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8 print-area">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-gray-500 font-medium">Total Transaksi</p>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-yellow-600 font-medium">Sedang Diproses</p>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $proses }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-green-600 font-medium">Selesai</p>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $selesai }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <p class="text-sm text-indigo-600 font-medium">Total Pendapatan</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden print-area">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider border-b-2 border-gray-200">
                        <th class="p-4 font-semibold">Tanggal</th>
                        <th class="p-4 font-semibold">Pelanggan</th>
                        <th class="p-4 font-semibold">Layanan (Berat)</th>
                        <th class="p-4 font-semibold">Total Harga</th>
                        <th class="p-4 font-semibold">Pembayaran</th>
                        <th class="p-4 font-semibold">Status Pesanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($orders as $o)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 text-sm">{{ $o->created_at->format('d M Y') }}</td>
                        <td class="p-4">
                            <div class="font-medium">{{ $o->customer_name }}</div>
                            <div class="text-xs text-gray-500">{{ $o->whatsapp_number }}</div>
                        </td>
                        <td class="p-4 text-sm">
                            {{ $o->orderDetails->first()->service->service_name ?? '-' }}
                            <span class="text-gray-400">({{ $o->orderDetails->first()->qty_or_weight ?? '-' }} Kg)</span>
                        </td>
                        <td class="p-4 font-medium">Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 text-xs rounded border {{ $o->payment_status == 'Lunas' ? 'border-green-500 text-green-600' : 'border-red-500 text-red-600' }}">
                                {{ $o->payment_status }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $o->status == 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $o->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada data laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
