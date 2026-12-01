<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produkList = [
            ['nama_produk' => 'Kopi Soft', 'kategori' => 'Kopi', 'harga_jual' => 12000, 'stok_pusat' => 20, 'status' => 'aktif'],
            ['nama_produk' => 'Kopi Strong', 'kategori' => 'Kopi', 'harga_jual' => 15000, 'stok_pusat' => 20, 'status' => 'aktif'],
            ['nama_produk' => 'Kopi Susu Butterscotch', 'kategori' => 'Kopi', 'harga_jual' => 16000, 'stok_pusat' => 15, 'status' => 'aktif'],
            ['nama_produk' => 'Matcha', 'kategori' => 'Non-Kopi', 'harga_jual' => 15000, 'stok_pusat' => 15, 'status' => 'aktif'],
            ['nama_produk' => 'Cokelat', 'kategori' => 'Non-Kopi', 'harga_jual' => 14000, 'stok_pusat' => 15, 'status' => 'aktif'],
        ];

        foreach ($produkList as $p) {
            Produk::updateOrCreate(['nama_produk' => $p['nama_produk']], $p);
        }
    }
}