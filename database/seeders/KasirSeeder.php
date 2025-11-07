<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Kasir;

class KasirSeeder extends Seeder
{
    public function run(): void
    {
        Kasir::create([
            'name' => 'Kasir Utama',
            'username' => 'kasir1',
            'password' => Hash::make('123456'),
        ]);

        Kasir::create([
            'name' => 'Kasir Kedua',
            'username' => 'kasir2',
            'password' => Hash::make('123456'),
        ]);
    }
}
