---
title: 'Aplikasi Transaksi Barang'
type: 'feature'
created: '2026-05-28'
status: 'done'
baseline_commit: 'NO_VCS'
context: []
---

<frozen-after-approval reason="human-owned intent - do not modify unless human renegotiates">

## Intent

**Problem:** Project belum memiliki fitur untuk mengelola kategori barang, data barang, dan transaksi barang dalam database MySQL.

**Approach:** Tambahkan aplikasi Laravel sederhana dengan tiga menu utama: Kategori, Data Barang, dan Transaksi. Data ditampilkan dalam tabel, dikelola melalui form CRUD, dan struktur database dibuat melalui migration.

## Boundaries & Constraints

**Always:** Gunakan migration untuk tabel domain, gunakan database MySQL bernama `sik_transaksi`, tampilkan data dalam tabel, dan sediakan navigasi untuk tiga menu utama.

**Ask First:** Perubahan autentikasi, perubahan desain besar, atau import/export data massal.

**Never:** Jangan memakai SQLite untuk fitur final, jangan membuat schema manual tanpa migration, dan jangan menambah dependency baru.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Kelola kategori | Nama kategori valid | Kategori tersimpan dan muncul di tabel | Validasi wajib nama |
| Kelola barang | Kategori, kode, nama, satuan, stok, harga valid | Barang tersimpan dan muncul dengan nama kategori | Kode barang harus unik |
| Transaksi masuk | Barang dan jumlah valid | Transaksi tersimpan dan stok barang bertambah | Validasi jumlah minimal 1 |
| Transaksi keluar | Jumlah melebihi stok | Transaksi tidak disimpan | Tampilkan pesan error stok tidak cukup |

</frozen-after-approval>

## Code Map

- `routes/web.php` -- route halaman utama dan resource menu.
- `app/Models` -- model Eloquent untuk kategori, barang, dan transaksi.
- `app/Http/Controllers` -- controller CRUD dan logika penyesuaian stok.
- `database/migrations` -- schema tabel domain.
- `resources/views` -- layout, navigasi, form, dan tabel.
- `.env` / `.env.example` -- konfigurasi koneksi MySQL `sik_transaksi`.

## Tasks & Acceptance

**Execution:**
- [x] `database/migrations/*` -- tambah tabel kategori, barang, transaksi.
- [x] `app/Models/*` -- tambah relasi dan mass assignment.
- [x] `app/Http/Controllers/*` -- tambah CRUD dan validasi.
- [x] `routes/web.php` -- tambah menu utama dan resource routes.
- [x] `resources/views/*` -- tambah layout, form, dan tabel untuk 3 menu.
- [x] `.env` / `.env.example` -- arahkan DB ke MySQL `sik_transaksi`.

**Acceptance Criteria:**
- Given aplikasi dibuka, when user membuka menu Kategori, Data Barang, atau Transaksi, then data masing-masing tampil dalam tabel.
- Given user menyimpan transaksi masuk, when jumlah valid, then stok barang bertambah.
- Given user menyimpan transaksi keluar, when jumlah lebih besar dari stok tersedia, then transaksi ditolak dengan pesan error.

## Verification

**Commands:**
- `php artisan migrate` -- expected: migration berhasil di database `sik_transaksi`.
- `php -l <changed php file>` -- expected: tidak ada syntax error.
- `php artisan route:list` -- expected: route kategori, barang, dan transaksi tersedia.

## Suggested Review Order

**Entry Point**

- Resource route tiga menu dan redirect halaman utama.
  [`web.php:8`](../../routes/web.php#L8)

**Schema**

- Tabel kategori menjadi induk data barang.
  [`2026_05_28_100000_create_kategoris_table.php:11`](../../database/migrations/2026_05_28_100000_create_kategoris_table.php#L11)

- Tabel barang menyimpan kategori, kode unik, stok, dan harga.
  [`2026_05_28_100001_create_barangs_table.php:11`](../../database/migrations/2026_05_28_100001_create_barangs_table.php#L11)

- Tabel transaksi membatasi jenis masuk/keluar dan relasi barang.
  [`2026_05_28_100002_create_transaksis_table.php:11`](../../database/migrations/2026_05_28_100002_create_transaksis_table.php#L11)

**Domain Logic**

- Transaksi baru mengunci barang dan menyesuaikan stok.
  [`TransaksiController.php:32`](../../app/Http/Controllers/TransaksiController.php#L32)

- Edit transaksi membalik stok lama sebelum menerapkan stok baru.
  [`TransaksiController.php:55`](../../app/Http/Controllers/TransaksiController.php#L55)

- Validasi stok keluar mencegah stok negatif.
  [`TransaksiController.php:105`](../../app/Http/Controllers/TransaksiController.php#L105)

**UI**

- Layout menyediakan navigasi utama dan style tabel responsif.
  [`app.blade.php:298`](../../resources/views/layouts/app.blade.php#L298)

- Menu kategori menampilkan tabel dan aksi CRUD.
  [`index.blade.php:16`](../../resources/views/kategori/index.blade.php#L16)

- Menu barang menampilkan tabel stok dan harga.
  [`index.blade.php:16`](../../resources/views/barang/index.blade.php#L16)

- Menu transaksi menampilkan riwayat masuk/keluar.
  [`index.blade.php:16`](../../resources/views/transaksi/index.blade.php#L16)

**Config And Tests**

- Environment utama diarahkan ke MySQL `sik_transaksi`.
  [`.env:23`](../../.env#L23)

- Test memakai database MySQL terpisah agar database utama aman.
  [`phpunit.xml:26`](../../phpunit.xml#L26)

- Feature test mengecek redirect, tabel kategori, dan pengurangan stok.
  [`ExampleTest.php:14`](../../tests/Feature/ExampleTest.php#L14)
