<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('kategori')->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $harga_satuan = str_replace('.', '', $request->harga_satuan);

        $request->merge([
            'harga_satuan' => $harga_satuan
        ]);

        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'kategori_id' => 'required',
            'nama_barang' => 'required',
            'stok' => 'required|numeric|min:1',
            'harga_satuan' => 'required|numeric|min:1',
        ]);

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'kategori_id' => $request->kategori_id,
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga_satuan' => $request->harga_satuan,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $harga_satuan = str_replace('.', '', $request->harga_satuan);

        $request->merge([
            'harga_satuan' => $harga_satuan
        ]);

        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'kategori_id' => 'required',
            'nama_barang' => 'required',
            'stok' => 'required|numeric|min:1',
            'harga_satuan' => 'required|numeric|min:1',
        ]);

        $barang->update([
            'kode_barang' => $request->kode_barang,
            'kategori_id' => $request->kategori_id,
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga_satuan' => $request->harga_satuan,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
