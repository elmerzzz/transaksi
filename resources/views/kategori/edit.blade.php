@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Kategori</h1>
            <p class="lead">Perbarui nama atau keterangan kategori.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form action="{{ route('kategori.update', $kategori) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field full">
                        <label for="kode_kategori">Kode Kategori</label>
                        <input id="kode_kategori" name="kode_kategori" value="{{ old('kode_kategori', $kategori->kode_kategori) }}" required maxlength="100">
                    </div>
                    <div class="field full">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"></input>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="button primary" type="submit">Simpan Perubahan</button>
                    <a class="button" href="{{ route('kategori.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
