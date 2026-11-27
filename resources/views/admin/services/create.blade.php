@extends('layouts.app')

@section('title', 'Tambah Layanan Baru')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Layanan</label>
                <input type="text" name="service_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Misal: Reguler, Ekspress" required>
            </div>

            <!-- Grid di HP 1 kolom, di Laptop 2 kolom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Satuan (Rp)</label>
                    <input type="number" name="price_per_unit" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="7000" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                    <select name="unit_type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <option value="Kg">Kilogram (Kg)</option>
                        <option value="Pcs">Pcs / Satuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi / Estimasi Waktu</label>
                <textarea name="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Selesai dalam 3-4 hari"></textarea>
            </div>

            <div class="flex flex-col md:flex-row justify-end pt-4 border-t gap-3 md:gap-0">
                <a href="{{ route('admin.services.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-6 rounded-lg md:mr-3 transition text-center">Batal</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg shadow-md transition text-center">Simpan Layanan</button>
            </div>
        </form>
    </div>
@endsection
