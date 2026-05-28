@extends('layouts.app')

@section('title', 'Kategori Barang')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kategori Barang</h1>
            <p class="lead">Kelola pengelompokan barang yang digunakan pada data barang.</p>
        </div>
        <a class="button primary" href="{{ route('kategori.create') }}">Tambah Kategori</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kategori->kode_kategori }}</td>
                            <td>{{ $kategori->nama_kategori }}</td>

                            <td>
                                <div class="actions">
                                    <a class="button" href="{{ route('kategori.edit', $kategori) }}">Edit</a>
                                    <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
