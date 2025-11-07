<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'name' => 'Budi Santoso',
            'alamat' => 'Jl. Merdeka No.10',
            'no_telp' => '081234567890',
        ]);

        Customer::create([
            'name' => 'Siti Aisyah',
            'alamat' => 'Jl. Kenangan No.5',
            'no_telp' => '089876543210',
        ]);
    }
}
