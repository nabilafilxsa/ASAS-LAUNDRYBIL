@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

@section('content')
    <div class="max-w-3xl mx-auto">
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Pelanggan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan</label>
                        <input type="text" name="customer_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Masukkan nama..." required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. WhatsApp</label>
                        <input type="text" name="whatsapp_number" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="0812..." required>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2 mt-8">Detail Layanan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Layanan</label>
                        <select name="service_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($services as $s)
                                <option value="{{ $s->id }}">{{ $s->service_name }} (Rp {{ number_format($s->price_per_unit) }}/{{ $s->unit_type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Berat / Qty</label>
                        <input type="number" name="qty_or_weight" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" min="1" placeholder="Contoh: 3" required>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran</label>
                    <div class="flex flex-col md:flex-row md:space-x-4 space-y-2 md:space-y-0">
                        <label class="inline-flex items-center">
                            <input type="radio" name="payment_status" value="Belum Lunas" class="form-radio text-indigo-600" checked>
                            <span class="ml-2 text-gray-700">Belum Lunas</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="payment_status" value="Lunas" class="form-radio text-indigo-600">
                            <span class="ml-2 text-gray-700">Lunas</span>
                        </label>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row justify-end pt-4 border-t gap-3 md:gap-0">
                    <a href="{{ route('dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-6 rounded-lg md:mr-3 transition text-center">Batal</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg shadow-md transition text-center">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
@endsection
