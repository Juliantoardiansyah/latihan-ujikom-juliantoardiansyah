<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LaporanPenjualan;

class LaporanPenjualanSeeder extends Seeder
{
    public function run(): void
    {
        LaporanPenjualan::create([
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
