@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Barang</h1>
            <p class="lead">Perbarui data master barang.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form action="{{ route('barang.update', $barang) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_id', $barang->kategori_id) == $kategori->id)>{{ $kategori->kode_kategori }} - {{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="kode">Kode Barang</label>
                        <input id="kode_barang" name="kode_barang" value="{{ old('kode', $barang->kode_barang) }}" required maxlength="50">
                    </div>
                    <div class="field">
                        <label for="nama">Nama Barang</label>
                        <input id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required maxlength="150">
                    </div>
                    {{-- <div class="field">
                        <label for="satuan">Satuan</label>
                        <input id="satuan" name="satuan" value="{{ old('satuan', $barang->satuan) }}" required maxlength="30">
                    </div> --}}
                    <div class="field">
                        <label for="stok">Stok</label>
                        <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $barang->stok) }}" required>
                    </div>
                    <div class="field">
                        <label for="harga_satuan">Harga</label>
                        <input id="harga_satuan" name="harga_satuan" type="number" min="0" step="0.01" value="{{ old('harga_satuan', $barang->harga_satuan) }}" required>
                    </div>
                    {{-- <div class="field full">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan">{{ old('keterangan', $barang->keterangan) }}</textarea>
                    </div> --}}
                </div>
                <div class="form-actions">
                    <button class="button primary" type="submit">Simpan Perubahan</button>
                    <a class="button" href="{{ route('barang.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
