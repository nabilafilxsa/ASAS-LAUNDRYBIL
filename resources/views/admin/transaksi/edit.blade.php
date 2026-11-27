@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <span class="fw-bold">Edit Transaksi {{ $transaksi->kode_transaksi }}</span>
                <span class="small text-muted">{{ $transaksi->created_at->format('d/m/Y') }}</span>
            </div>
            <div class="card-body">
                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="nama_pelanggan" class="form-label fw-semibold">Nama Pelanggan</label>
                            <input type="text" class="form-control form-control-sm @error('nama_pelanggan') is-invalid @enderror"
                                   id="nama_pelanggan" name="nama_pelanggan"
                                   value="{{ old('nama_pelanggan', $transaksi->nama_pelanggan) }}" required>
                            @error('nama_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label fw-semibold">Nomor HP</label>
                            <input type="text" class="form-control form-control-sm @error('no_hp') is-invalid @enderror"
                                   id="no_hp" name="no_hp"
                                   value="{{ old('no_hp', $transaksi->no_hp) }}" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-8">
                            <label for="layanan_id" class="form-label fw-semibold">Jenis Layanan</label>
                            <select class="form-select form-select-sm @error('layanan_id') is-invalid @enderror" id="layanan_id" name="layanan_id" required>
                                @foreach($layanans as $layanan)
                                    <option value="{{ $layanan->id }}"
                                            data-harga="{{ $layanan->harga }}"
                                            {{ old('layanan_id', $transaksi->layanan_id) == $layanan->id ? 'selected' : '' }}>
                                        {{ $layanan->nama_layanan }} (Rp {{ number_format($layanan->harga, 0, ',', '.') }}/kg)
                                    </option>
                                @endforeach
                            </select>
                            @error('layanan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="berat" class="form-label fw-semibold">Berat (kg)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.1" min="0.1" class="form-control @error('berat') is-invalid @enderror"
                                       id="berat" name="berat" value="{{ old('berat', $transaksi->berat) }}" required>
                                <span class="input-group-text">kg</span>
                            </div>
                            @error('berat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-light border d-flex justify-content-between align-items-center py-2 mb-3">
                        <span class="small text-muted" id="infoTarif">Tarif: -</span>
                        <div>
                            <span class="small text-muted me-1">Total Biaya:</span>
                            <strong class="text-primary fs-6" id="infoTotal">Rp 0</strong>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status Pengerjaan</label>
                            <select class="form-select form-select-sm" id="status" name="status" required>
                                <option value="Proses" {{ old('status', $transaksi->status) === 'Proses' ? 'selected' : '' }}>Proses</option>
                                <option value="Selesai" {{ old('status', $transaksi->status) === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="status_bayar" class="form-label fw-semibold">Status Pembayaran</label>
                            <select class="form-select form-select-sm" id="status_bayar" name="status_bayar" required>
                                <option value="Belum Lunas" {{ old('status_bayar', $transaksi->status_bayar) === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                <option value="Lunas" {{ old('status_bayar', $transaksi->status_bayar) === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            </select>
                        </div>

                        <div class="col-12 mt-2">
                            <label for="catatan" class="form-label fw-semibold">Catatan</label>
                            <input type="text" class="form-control form-control-sm" id="catatan" name="catatan" value="{{ old('catatan', $transaksi->catatan) }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between pt-2 border-top">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const selectLayanan = document.getElementById('layanan_id');
    const inputBerat = document.getElementById('berat');
    const infoTarif = document.getElementById('infoTarif');
    const infoTotal = document.getElementById('infoTotal');

    function hitungTotal() {
        const opt = selectLayanan.options[selectLayanan.selectedIndex];
        if (!opt || !opt.dataset.harga) return;

        const harga = parseFloat(opt.dataset.harga) || 0;
        const berat = parseFloat(inputBerat.value) || 0;
        const total = Math.round(harga * berat);

        infoTarif.innerText = 'Tarif: Rp ' + harga.toLocaleString('id-ID') + ' / kg';
        infoTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    selectLayanan.addEventListener('change', hitungTotal);
    inputBerat.addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endpush
