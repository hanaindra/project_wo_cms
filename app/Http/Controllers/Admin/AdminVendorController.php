<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;

class AdminVendorController extends Controller
{
    // Tampilkan Semua Vendor di Panel Admin
    public function index()
    {
        $vendors = Vendor::orderBy('ID', 'desc')->get();
        return view('admin.vendors.index', compact('vendors'));
    }

    // Form Tambah Vendor
    public function create()
    {
        return view('admin.vendors.create');
    }

    // Simpan Vendor Baru ke Oracle
    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor'   => 'required|string|max:150',
            'jenis_layanan' => 'required|string',
            'harga'         => 'required|numeric',
            'alamat'        => 'nullable|string|max:255',
            'deskripsi'     => 'nullable|string|max:500',
        ]);

        try {
            $vendor = new Vendor();
            $vendor->NAMA_VENDOR   = $request->nama_vendor;
            $vendor->JENIS_LAYANAN = $request->jenis_layanan;
            $vendor->HARGA         = $request->harga;
            $vendor->ALAMAT        = $request->alamat;
            $vendor->DESKRIPSI     = $request->deskripsi;
            $vendor->save();

            return redirect()->route('admin.vendors.index')->with('success', 'Vendor baru berhasil disimpan ke database Oracle!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan ke Oracle: ' . $e->getMessage());
        }
    }

    // Form Edit Vendor
    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendors.edit', compact('vendor'));
    }

    // Update Vendor di Oracle
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor'   => 'required|string|max:150',
            'jenis_layanan' => 'required|string',
            'harga'         => 'required|numeric',
            'alamat'        => 'nullable|string|max:255',
            'deskripsi'     => 'nullable|string|max:500',
        ]);

        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->NAMA_VENDOR   = $request->nama_vendor;
            $vendor->JENIS_LAYANAN = $request->jenis_layanan;
            $vendor->HARGA         = $request->harga;
            $vendor->ALAMAT        = $request->alamat;
            $vendor->DESKRIPSI     = $request->deskripsi;
            $vendor->save();

            return redirect()->route('admin.vendors.index')->with('success', 'Data vendor berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    // Hapus Vendor dari Oracle
    public function destroy($id)
    {
        try {
            // PENGAMANAN AGRESIF: Hapus langsung menggunakan DB query builder berdasarkan ID
            \DB::table('WEDDING_VENDORS')->where('ID', $id)->delete();

            return redirect()->route('admin.vendors.index')->with('success', 'Vendor berhasil dihapus dari sistem dan Oracle!');
        } catch (\Exception $e) {
            return redirect()->route('admin.vendors.index')->with('error', 'Gagal menghapus vendor: ' . $e->getMessage());
        }
    }
}
