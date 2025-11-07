<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DetailTransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ID transaksi dan produk dummy (ganti sesuai dengan ID yang benar di database Anda)
        $detailtransaksis = [
            [
                'transaksi_id' => 1, // Relasi ke Transaksi ID 1
                'produk_id' => 1,    // Relasi ke Produk ID 1
                'jumlah' => 2,
                'subtotal' => 30000.00, // 2 * Harga Produk 1
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'transaksi_id' => 1, // Masih Transaksi ID 1
                'produk_id' => 3,    // Relasi ke Produk ID 3
                'jumlah' => 1,
                'subtotal' => 50000.00,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'transaksi_id' => 2, // Relasi ke Transaksi ID 2
                'produk_id' => 2,
                'jumlah' => 5,
                'subtotal' => 125000.00,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('detailtransaksis')->insert($detailtransaksis);
    }
}
