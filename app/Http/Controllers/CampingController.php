<?php

namespace App\Http\Controllers;

use App\Models\Camping;
use Illuminate\Http\Request;

class CampingController extends Controller
{
    // 1. Tampilkan Semua Data Alat Camping
    public function index()
    {
        $campings = Camping::latest()->get();
        return view('admin.camping.index', compact('campings'));
    }

    // 2. Form Tambah Alat Camping
    public function create()
    {
        return view('admin.camping.create');
    }

    // 3. Simpan Alat Camping Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'harga_per_hari' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        Camping::create($request->all());

        return redirect()->route('admin.camping.index')->with('success', 'Alat camping berhasil ditambahkan!');
    }

    // 4. Form Edit Alat Camping
    public function edit($id)
    {
        $camping = Camping::findOrFail($id);
        return view('admin.camping.edit', compact('camping'));
    }

    // 5. Update Data Alat Camping
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'harga_per_hari' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $camping = Camping::findOrFail($id);
        $camping->update($request->all());

        return redirect()->route('admin.camping.index')->with('success', 'Data alat camping berhasil diubah!');
    }

    // 6. Hapus Data Alat Camping
    public function destroy($id)
    {
        $camping = Camping::findOrFail($id);
        $camping->delete();

        return redirect()->route('admin.camping.index')->with('success', 'Alat camping berhasil dihapus!');
    }
}
