<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // READ: Menampilkan semua data
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }

    // CREATE (Tampilan Form): Menampilkan form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // CREATE (Proses): Menyimpan data barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nomor_barang' => 'required|unique:barangs|max:255',
            'nama_barang' => 'required',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan!');
    }

    // EDIT (Tampilan Form): Menampilkan form edit barang
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    // UPDATE (Proses): Memperbarui data barang
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            // Saat update, nomor_barang harus unik KECUALI untuk barang itu sendiri
            'nomor_barang' => 'required|max:255|unique:barangs,nomor_barang,' . $barang->id,
            'nama_barang' => 'required',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil diperbarui!');
    }

    // DELETE (Proses): Menghapus data barang
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil dihapus!');
    }
}