@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="page-head">
    <div>
        <h1>Tambah Transaksi</h1>
        <p class="lead">Catat transaksi barang.</p>
    </div>
</div>

<section class="panel">
    <div class="panel-body">
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="field">
                    <label for="tanggal">Tanggal Transaksi</label>
                    <input
                        id="tanggal"
                        name="tanggal"
                        type="date"
                        value="{{ old('tanggal', now()->toDateString()) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="barang_id">Nama Barang</label>
                    <select id="barang_id" name="barang_id" required>
                        <option value="">Pilih barang</option>

                        @foreach ($barangs as $barang)
                            <option
                                value="{{ $barang->id }}"
                                data-harga="{{ intval($barang->harga_satuan) }}"
                                data-kategori="{{ $barang->kategori->nama_kategori }}"
                                @selected(old('barang_id') == $barang->id)
                            >
                                {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                (stok: {{ $barang->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="kategori">Kategori</label>
                    <input id="kategori" type="text" readonly>
                </div>

                <div class="field">
                    <label for="harga_satuan">Harga Satuan</label>
                    <input id="harga_satuan" type="text" readonly>
                </div>

                <div class="field">
                    <label for="jumlah">Jumlah</label>
                    <input
                        id="jumlah"
                        name="jumlah"
                        type="number"
                        min="1"
                        value="{{ old('jumlah', 1) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="diskon">Diskon</label>
                    <input
                        id="diskon"
                        name="diskon"
                        type="text"
                        value="{{ old('diskon', 0) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="total">Total</label>
                    <input id="total" type="text" readonly>
                </div>

            </div>

            <div class="form-actions">
                <button class="button primary" type="submit">Simpan</button>
                <a class="button" href="{{ route('transaksi.index') }}">Batal</a>
            </div>
        </form>
    </div>
</section>

<script>
const barangSelect = document.getElementById('barang_id');
const kategoriInput = document.getElementById('kategori');
const hargaInput = document.getElementById('harga_satuan');
const jumlahInput = document.getElementById('jumlah');
const diskonInput = document.getElementById('diskon');
const totalInput = document.getElementById('total');

function angkaSaja(nilai) {
    return nilai.toString().replace(/[^0-9]/g, '');
}

function formatRupiah(angka) {
    angka = angkaSaja(angka);
    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function hitungTotal() {
    let harga = parseInt(angkaSaja(hargaInput.value)) || 0;
    let jumlah = parseInt(jumlahInput.value) || 0;
    let diskon = parseInt(angkaSaja(diskonInput.value)) || 0;

    let total = (harga * jumlah) - diskon;

    if (total < 0) {
        total = 0;
    }

    totalInput.value = formatRupiah(total);
}

barangSelect.addEventListener('change', function () {
    let selected = this.options[this.selectedIndex];

    let harga = selected.getAttribute('data-harga') || 0;
    let kategori = selected.getAttribute('data-kategori') || '';

    hargaInput.value = formatRupiah(harga);
    kategoriInput.value = kategori;

    hitungTotal();
});

jumlahInput.addEventListener('input', hitungTotal);

diskonInput.addEventListener('input', function () {
    this.value = formatRupiah(this.value);
    hitungTotal();
});
</script>
@endsection
