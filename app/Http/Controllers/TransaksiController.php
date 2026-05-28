<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('barang.kategori')->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::with('kategori')->get();
        return view('transaksi.create', compact('barangs'));
    }

    private function generateKodeTransaksi($tanggal)
    {
        $jumlah = Transaksi::whereDate('tanggal', $tanggal)->count() + 1;

        return str_pad($jumlah, 3, '0', STR_PAD_LEFT) . '-' . $tanggal;
    }

    public function store(Request $request)
    {
        $diskon = str_replace('.', '', $request->diskon ?? 0);

        $request->merge([
            'diskon' => $diskon
        ]);

        $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->stok) {
            return back()->withErrors([
                'jumlah' => 'Stok barang tidak mencukupi. Stok tersedia: ' . $barang->stok
            ])->withInput();
        }

        $harga = $barang->harga_satuan;
        $jumlah = $request->jumlah;
        $diskon = $request->diskon ?? 0;

        $total = ($harga * $jumlah) - $diskon;

        if ($total < 0) {
            $total = 0;
        }

        Transaksi::create([
            'kode_transaksi' => $this->generateKodeTransaksi($request->tanggal),
            'tanggal' => $request->tanggal,
            'barang_id' => $barang->id,
            'harga_satuan' => $harga,
            'jumlah' => $jumlah,
            'diskon' => $diskon,
            'total' => $total,
        ]);

        $barang->stok = $barang->stok - $jumlah;
        $barang->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Transaksi $transaksi)
    {
        $barangs = Barang::with('kategori')->get();
        return view('transaksi.edit', compact('transaksi', 'barangs'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $diskon = str_replace('.', '', $request->diskon ?? 0);

        $request->merge([
            'diskon' => $diskon
        ]);

        $request->validate([
            'tanggal' => 'required|date',
            'barang_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        $barangLama = Barang::findOrFail($transaksi->barang_id);
        $barangLama->stok = $barangLama->stok + $transaksi->jumlah;
        $barangLama->save();

        $barangBaru = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barangBaru->stok) {
            $barangLama->stok = $barangLama->stok - $transaksi->jumlah;
            $barangLama->save();

            return back()->withErrors([
                'jumlah' => 'Stok barang tidak mencukupi. Stok tersedia: ' . $barangBaru->stok
            ])->withInput();
        }

        $harga = $barangBaru->harga_satuan;
        $jumlah = $request->jumlah;
        $diskon = $request->diskon ?? 0;

        $total = ($harga * $jumlah) - $diskon;

        if ($total < 0) {
            $total = 0;
        }

        $transaksi->update([
            'tanggal' => $request->tanggal,
            'barang_id' => $barangBaru->id,
            'harga_satuan' => $harga,
            'jumlah' => $jumlah,
            'diskon' => $diskon,
            'total' => $total,
        ]);

        $barangBaru->stok = $barangBaru->stok - $jumlah;
        $barangBaru->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy(Transaksi $transaksi)
    {
        $barang = Barang::findOrFail($transaksi->barang_id);

        $barang->stok = $barang->stok + $transaksi->jumlah;
        $barang->save();

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
