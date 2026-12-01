<?php

namespace Tests\Feature;

use App\Livewire\Management\AlokasiStok;
use App\Livewire\Produksi\PermintaanRestockLapak;
use App\Livewire\Sales\KasirLapak;
use App\Livewire\Sales\LaporanPenutupan;
use App\Livewire\Sales\PenerimaanStok;
use App\Models\DistribusiStok;
use App\Models\Lapak;
use App\Models\Produk;
use App\Models\Role;
use App\Models\StokLapak;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->roleSales = Role::firstOrCreate(['nama' => 'sales']);
    $this->roleProduksi = Role::firstOrCreate(['nama' => 'produksi']);
    $this->roleManagement = Role::firstOrCreate(['nama' => 'management']);
    $this->roleAdmin = Role::firstOrCreate(['nama' => 'admin']);

    $this->lapak = Lapak::create([
        'nama_lapak' => 'Lapak Utama',
        'lokasi'     => 'Jl. Sudirman No. 1',
        'status'     => 'aktif',
    ]);

    $this->userSales = User::create([
        'name'              => 'Kasir Sales',
        'email'             => 'sales@beekopi.com',
        'email_verified_at' => now(),
        'password'          => bcrypt('password'),
    ]);
    $this->userSales->forceFill([
        'role_id'  => $this->roleSales->id,
        'lapak_id' => $this->lapak->id,
        'status'   => 'aktif',
    ])->save();

    $this->userProduksi = User::create([
        'name'              => 'Staff Produksi',
        'email'             => 'produksi@beekopi.com',
        'email_verified_at' => now(),
        'password'          => bcrypt('password'),
    ]);
    $this->userProduksi->forceFill(['role_id' => $this->roleProduksi->id, 'status' => 'aktif'])->save();

    $this->userManagement = User::create([
        'name'              => 'Manager',
        'email'             => 'management@beekopi.com',
        'email_verified_at' => now(),
        'password'          => bcrypt('password'),
    ]);
    $this->userManagement->forceFill(['role_id' => $this->roleManagement->id, 'status' => 'aktif'])->save();

    $this->produk = Produk::create([
        'nama_produk' => 'Kopi Susu Aren',
        'kategori'    => 'Kopi',
        'harga_jual'  => 15000,
        'stok_pusat'  => 50,
        'status'      => 'aktif',
    ]);

    $this->stokLapak = StokLapak::create([
        'lapak_id'     => $this->lapak->id,
        'produk_id'    => $this->produk->id,
        'jumlah_stok'  => 10,
        'stok_minimum' => 5,
    ]);
});

test('user sales dapat mengakses halaman kasir pos dan ditolak mengakses modul admin', function () {
    $this->actingAs($this->userSales)
        ->get(route('sales.kasir'))
        ->assertStatus(200);

    $this->actingAs($this->userSales)
        ->get(route('admin.users'))
        ->assertStatus(403);
});

test('komponen kasir lapak dapat memproses transaksi dan memotong stok lapak', function () {
    Livewire::actingAs($this->userSales)
        ->test(KasirLapak::class)
        ->assertStatus(200)
        ->assertSee('Kopi Susu Aren')
        ->call('tambahKeKeranjang', $this->produk->id)
        ->call('prosesTransaksi');

    expect($this->stokLapak->fresh()->jumlah_stok)->toBe(9);
});

test('siklus distribusi stok memotong stok pusat satu kali saat dispatch dan menambah stok lapak saat diterima', function () {
    // 1. Management terbitkan tiket alokasi (stok pusat belum terpotong)
    Livewire::actingAs($this->userManagement)
        ->test(AlokasiStok::class)
        ->set('lapak_id', $this->lapak->id)
        ->set("jumlah_cup.{$this->produk->id}", 5)
        ->call('kirimStok');

    $distribusi = DistribusiStok::first();
    expect($distribusi->status)->toBe('pending');
    expect($this->produk->fresh()->stok_pusat)->toBe(50);

    // 2. Produksi dispatch barang (stok pusat terpotong 1x -> 45, status -> dalam_transit)
    Livewire::actingAs($this->userProduksi)
        ->test(PermintaanRestockLapak::class)
        ->call('konfirmasiSiapKirim', $distribusi->id);

    expect($distribusi->fresh()->status)->toBe('dalam_transit');
    expect($this->produk->fresh()->stok_pusat)->toBe(45);

    // 3. Sales menerima barang (stok lapak bertambah -> 15, status -> diterima)
    Livewire::actingAs($this->userSales)
        ->test(PenerimaanStok::class)
        ->call('terimaStok', $distribusi->id);

    expect($distribusi->fresh()->status)->toBe('diterima');
    expect($this->stokLapak->fresh()->jumlah_stok)->toBe(15);
});

test('laporan penutupan memotong stok minum gratis dan stok rusak tanpa memotong setoran bersih', function () {
    Livewire::actingAs($this->userSales)
        ->test(LaporanPenutupan::class)
        ->set('minum_gratis_orang', 1)
        ->set('minum_gratis_items.0.nama', 'Budi')
        ->set('minum_gratis_items.0.alasan', 'Brand Ambassador')
        ->set('minum_gratis_items.0.produk_id', $this->produk->id)
        ->set('minum_gratis_items.0.jumlah_cup', 2)
        ->set("rusak_per_produk.{$this->produk->id}", 1)
        ->set('alasan_stok_rusak', '1 cup tumpah saat pengantaran')
        ->set("sisa_fisik_per_produk.{$this->produk->id}", 7)
        ->call('kirimLaporan');

    expect($this->stokLapak->fresh()->jumlah_stok)->toBe(7);
});
