@extends('layouts.app')

@section('title', 'Data Transaksi')

@section('content')
<div class="page-head">
    <div>
        <h1>Data Transaksi</h1>
        <p class="lead">Daftar transaksi barang.</p>
    </div>

    <a class="button primary" href="{{ route('transaksi.create') }}">
        + Tambah Transaksi
    </a>
</div>

<section class="panel">
    <div class="panel-body">

        <table class="table">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Diskon</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td>{{ $transaksi->kode_transaksi }}</td>
                        <td>{{ date('Y/m/d', strtotime($transaksi->tanggal)) }}</td>
                        <td>{{ $transaksi->barang->nama_barang }}</td>
                        <td>{{ $transaksi->barang->kategori->nama_kategori }}</td>
                        <td>Rp {{ number_format($transaksi->harga_satuan, 0, ',', '.') }}</td>
                        <td>{{ $transaksi->jumlah }}</td>
                        <td>Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        <td>
                            <a class="button small" href="{{ route('transaksi.edit', $transaksi->id) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('transaksi.destroy', $transaksi->id) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    class="button danger small"
                                    onclick="return confirm('Hapus transaksi ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Data transaksi belum tersedia
                        </td>
                    </tr>
                @endforelse

                <tr>
                    <td colspan="7" style="text-align:center; font-weight:bold;">
                        Sub Total
                    </td>
                    <td style="font-weight:bold;">
                        Rp {{ number_format($transaksis->sum('total'), 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>

    </div>
</section>
@endsection
