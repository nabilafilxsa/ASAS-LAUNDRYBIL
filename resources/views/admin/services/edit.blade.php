@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Layanan</label>
                <input type="text" name="service_name" value="{{ $service->service_name }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Satuan (Rp)</label>
                    <input type="number" name="price_per_unit" value="{{ $service->price_per_unit }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                    <select name="unit_type" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <option value="Kg" {{ $service->unit_type == 'Kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                        <option value="Pcs" {{ $service->unit_type == 'Pcs' ? 'selected' : '' }}>Pcs / Satuan</option>
                    </select>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi / Estimasi Waktu</label>
                <textarea name="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $service->description }}</textarea>
            </div>

            <div class="flex flex-col md:flex-row justify-end pt-4 border-t gap-3 md:gap-0">
                <a href="{{ route('admin.services.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-6 rounded-lg md:mr-3 transition text-center">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg shadow-md transition text-center">Update Layanan</button>
            </div>
        </form>
    </div>
@endsection
