<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    public function update(Request $request, Order $orderId)
    {
        $request->validate([
            'status' => 'required|in:Antrean, Proses, Selesai',
        ]);

        $order = \App\Models\Order::findOrFail($orderId);
        $order->status = $request->input('status');
        $order->save();

        return redirect()->back()->with('sukses', 'Status pesanan berhasil diperbarui.');
    }
}
