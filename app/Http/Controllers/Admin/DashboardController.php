<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderDetails.service')->latest()->get();
        $totalTransaksi = $orders->count();
        $proses = $orders->where('status', 'proses')->count();
        $selesai = $orders->where('status', 'selesai')->count();
        $pendapatan = $orders->where('payment_status', 'lunas')->sum('total_price');
        return view('admin.dashboard', compact('orders', 'totalTransaksi', 'proses', 'selesai', 'pendapatan'));
    }
}
