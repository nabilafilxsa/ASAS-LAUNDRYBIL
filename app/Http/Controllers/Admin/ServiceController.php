<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index() {
        $services = Service::latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function create() {
        return view('admin.services.create');
    }

    public function store(Request $request) {
        // Validasi data
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price_per_unit' => 'required|integer|min:0',
            'unit_type' => 'required|in:Kg,Pcs',
            'description' => 'nullable|string',
        ]);

        // Simpan data
        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function edit(Service $service) {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service) {
        // Validasi data
        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'price_per_unit' => 'required|integer|min:0',
            'unit_type' => 'required|in:Kg,Pcs',
            'description' => 'nullable|string',
        ]);

        // Update data
        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy(Service $service) {
        $service->delete();
        return back()->with('success', 'Layanan berhasil dihapus!');
    }
}
