@extends('layouts.app')

@section('title', 'Rekap Transaksi')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <p class="text-gray-500 text-sm">Pantau dan kelola semua transaksi laundry di sini.</p>
        <a href="{{ route('transaksi.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition flex items-center justify-center w-full md:w-auto">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Transaksi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">{{ session('success') }}</div>
    @endif

    <!-- Kartu Statistik (Responsive Grid: 1 kolom di HP, 2 di Tab, 4 di Laptop) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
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

    <!-- Tabel Transaksi (Bisa digeser di HP) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="p-4 font-semibold">Pelanggan</th>
                        <th class="p-4 font-semibold">No HP</th>
                        <th class="p-4 font-semibold">Layanan (Berat)</th>
                        <th class="p-4 font-semibold">Total Harga</th>
                        <th class="p-4 font-semibold">Status</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($orders as $o)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-medium">{{ $o->customer_name }}</td>
                        <td class="p-4 text-sm">{{ $o->whatsapp_number }}</td>
                        <td class="p-4 text-sm">
                            {{ $o->orderDetails->first()->service->service_name ?? '-' }}
                            <span class="text-gray-400">({{ $o->orderDetails->first()->qty_or_weight ?? '-' }} Kg)</span>
                        </td>
                        <td class="p-4 font-medium">Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $o->status == 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $o->status }}
                            </span>
                            <span class="ml-2 px-2 py-1 text-xs rounded border {{ $o->payment_status == 'Lunas' ? 'border-green-500 text-green-600' : 'border-red-500 text-red-600' }}">
                                {{ $o->payment_status }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            @if($o->status != 'Selesai')
                            <form action="{{ route('admin.orders.status', $o->id) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="Selesai">
                                <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white text-sm px-3 py-1.5 rounded transition shadow-sm whitespace-nowrap">Set Selesai</button>
                            </form>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
