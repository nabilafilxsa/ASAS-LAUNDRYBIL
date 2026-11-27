<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class ReportController extends Controller
{
    public function index() {
        // 1. Ambil data transaksi
        $orders = Order::with('orderDetails.service')->latest()->get();

        // 2. Hitung statistik SEBELUM memanggil view
        $totalTransaksi = $orders->count();
        $proses = $orders->where('status', 'Proses')->count(); // Perhatikan huruf besar 'P'
        $selesai = $orders->where('status', 'Selesai')->count(); // Perhatikan huruf besar 'S'
        $pendapatan = $orders->where('payment_status', 'Lunas')->sum('total_price');

        // 3. Kirim data ke view
        // PERHATIKAN: Kita gunakan 'admin.laporan.index' sesuai nama folder yang kita buat
        return view('admin.laporan.index', compact('orders', 'totalTransaksi', 'proses', 'selesai', 'pendapatan'));
    }
}
