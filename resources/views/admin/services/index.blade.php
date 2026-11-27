@extends('layouts.app')

@section('title', 'Data Layanan Laundry')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <p class="text-gray-500 text-sm">Kelola daftar harga dan jenis layanan.</p>
        <a href="{{ route('admin.services.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition w-full md:w-auto text-center">
            + Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-max">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="p-4 font-semibold">Nama Layanan</th>
                        <th class="p-4 font-semibold">Harga</th>
                        <th class="p-4 font-semibold">Satuan</th>
                        <th class="p-4 font-semibold">Deskripsi</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @foreach($services as $s)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 font-medium text-indigo-600">{{ $s->service_name }}</td>
                        <td class="p-4">Rp {{ number_format($s->price_per_unit, 0, ',', '.') }}</td>
                        <td class="p-4">{{ $s->unit_type }}</td>
                        <td class="p-4 text-sm text-gray-500">{{ $s->description ?? '-' }}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('admin.services.edit', $s->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm mr-3">Edit</a>
                            <form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
