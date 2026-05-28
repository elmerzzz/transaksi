<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_kategori_menu(): void
    {
        $this->get('/')->assertRedirect('/kategori');
    }

    public function test_kategori_menu_displays_table(): void
    {
        $this->get('/kategori')
            ->assertOk()
            ->assertSee('Kategori Barang')
            ->assertSee('Tambah Kategori');
    }

    public function test_transaksi_keluar_reduces_barang_stock(): void
    {
        $kategori = Kategori::create([
            'nama' => 'ATK',
        ]);

        $barang = Barang::create([
            'kategori_id' => $kategori->id,
            'kode' => 'BRG-001',
            'nama' => 'Pulpen',
            'satuan' => 'pcs',
            'stok' => 10,
            'harga' => 2500,
        ]);

        $this->post('/transaksi', [
            'barang_id' => $barang->id,
            'tanggal' => '2026-05-28',
            'jenis' => 'keluar',
            'jumlah' => 3,
        ])->assertRedirect('/transaksi');

        $this->assertSame(7, $barang->fresh()->stok);
        $this->assertDatabaseHas('transaksis', [
            'barang_id' => $barang->id,
            'jenis' => 'keluar',
            'jumlah' => 3,
        ]);
    }
}
