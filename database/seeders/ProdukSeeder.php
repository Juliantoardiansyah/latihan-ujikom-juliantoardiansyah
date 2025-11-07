<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create([
            'id_produk' => 1,
            'nama_produk' => 'Kaos Polos',
            'ukuran' => 'L',
            'warna' => 'Hitam',
            'harga' => '75000',
            'stok' => '20',
            'diskon' => '0',
        ]);

        Produk::create([
            'id_produk' => 2,
            'nama_produk' => 'Celana Jeans',
            'ukuran' => 'M',
            'warna' => 'Biru',
            'harga' => '150000',
            'stok' => '15',
            'diskon' => '10',
        ]);
    }
}
