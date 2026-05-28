@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Transaksi</h1>
            <p class="lead">Perubahan transaksi akan menyesuaikan stok barang.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form action="{{ route('transaksi.update', $transaksi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label for="tanggal">Tanggal</label>
                        <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $transaksi->tanggal->toDateString()) }}" required>
                    </div>
                    <div class="field">
                        <label for="jenis">Jenis Transaksi</label>
                        <select id="jenis" name="jenis" required>
                            <option value="masuk" @selected(old('jenis', $transaksi->jenis) === 'masuk')>Masuk</option>
                            <option value="keluar" @selected(old('jenis', $transaksi->jenis) === 'keluar')>Keluar</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="barang_id">Barang</label>
                        <select id="barang_id" name="barang_id" required>
                            <option value="">Pilih barang</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}" @selected(old('barang_id', $transaksi->barang_id) == $barang->id)>
                                    {{ $barang->kode }} - {{ $barang->nama }} (stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="jumlah">Jumlah</label>
                        <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $transaksi->jumlah) }}" required>
                    </div>
                    <div class="field full">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="button primary" type="submit">Simpan Perubahan</button>
                    <a class="button" href="{{ route('transaksi.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
