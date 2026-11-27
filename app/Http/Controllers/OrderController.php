<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create() {
        $services = Service::all();
        return view('admin.transaksi.create', compact('services'));
    }

    public function store(Request $request) {
        // 1. Validasi Input
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'service_id' => 'required|exists:services,id',
            'qty_or_weight' => 'required|integer|min:1',
            'payment_status' => 'required|in:Lunas,Belum Lunas',
            'pickup_date' => 'nullable|date', // TAMBAHKAN INI
        ]);

        // 2. Proses Simpan
        DB::beginTransaction();
        try {
            // Cari layanan yang dipilih
            $service = Service::findOrFail($request->service_id);

            // Hitung total harga (Harga Layanan x Berat)
            $total_price = $service->price_per_unit * $request->qty_or_weight;

            // Simpan ke tabel orders
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'whatsapp_number' => $request->whatsapp_number,
                'total_price' => $total_price,
                'payment_status' => $request->payment_status,
                'status' => 'Proses',
            ]);

            // Simpan ke tabel order_details
            $order->orderDetails()->create([
                'service_id' => $service->id,
                'qty_or_weight' => $request->qty_or_weight,
                'subtotal_price' => $total_price, // Pastikan nama kolom di database Anda 'subtotal_price'
            ]);

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Transaksi baru berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())->withInput();
        }
    }
}
