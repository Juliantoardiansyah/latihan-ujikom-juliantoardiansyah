<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data dummy untuk di-seed
        $transaksis = [
            [
                'id_transaksi' => 'TRX-' . Str::upper(Str::random(8)),
                'tanggal' => Carbon::now()->subDays(5)->toDateString(),
                'total_harga' => 150000.00,
                'metode_pembayaran' => 'Transfer Bank',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            [
                'id_transaksi' => 'TRX-' . Str::upper(Str::random(8)),
                'tanggal' => Carbon::now()->subDays(2)->toDateString(),
                'total_harga' => 250500.50,
                'metode_pembayaran' => 'E-Wallet (Dana)',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            [
                'id_transaksi' => 'TRX-' . Str::upper(Str::random(8)),
                'tanggal' => Carbon::now()->toDateString(),
                'total_harga' => 75000.00,
                'metode_pembayaran' => 'Cash On Delivery (COD)',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        // Masukkan data ke tabel 'transaksis'
        DB::table('transaksis')->insert($transaksis);
    }
}
