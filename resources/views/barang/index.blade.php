@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    <div class="page-head">
        <div>
            <h1>Data Barang</h1>
            <p class="lead">Kelola master barang, stok awal, harga, dan kategori.</p>
        </div>
        <a class="button primary" href="{{ route('barang.create') }}">Tambah Barang</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        {{-- <th>Satuan</th> --}}
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori?->nama_kategori ?? '-' }}</td>
                            {{-- <td>{{ $barang->satuan }}</td> --}}
                            <td><span class="badge">{{ $barang->stok }}</span></td>
                            <td>Rp {{ number_format((float) $barang->harga_satuan, 0, ',', '.') }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button" href="{{ route('barang.edit', $barang) }}">Edit</a>
                                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
