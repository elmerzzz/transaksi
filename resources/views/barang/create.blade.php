@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Barang</h1>
            <p class="lead">Isi data master barang baru.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>{{ $kategori->kode_kategori }} - {{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="kode">Kode Barang</label>
                        <input id="kode" name="kode_barang" value="{{ old('kode') }}" required maxlength="50">
                    </div>
                    <div class="field">
                        <label for="nama">Nama Barang</label>
                        <input id="nama" name="nama_barang" value="{{ old('nama') }}" required maxlength="150">
                    </div>
                    {{-- <div class="field">
                        <label for="satuan">Satuan</label>
                        <input id="satuan" name="satuan" value="{{ old('satuan') }}" required maxlength="30" placeholder="pcs, dus, kg">
                    </div> --}}
                    <div class="field">
                        <label for="stok">Stok Awal</label>
                        <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', 0) }}" required>
                    </div>
                    <div class="field">
                        <label for="harga">Harga</label>
                        <input id="harga_satuan" name="harga_satuan" type="number" min="0" step="0.01" value="{{ old('harga', 0) }}" required>
                    </div>
                    {{-- <div class="field full">
                        <label for="keterangan">Keterangan</label>
                        <textarea id="keterangan" name="keterangan">{{ old('keterangan') }}</textarea>
                    </div> --}}
                </div>
                <div class="form-actions">
                    <button class="button primary" type="submit">Simpan</button>
                    <a class="button" href="{{ route('barang.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
