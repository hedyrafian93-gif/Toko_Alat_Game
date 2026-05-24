<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'category_id' => 1,
                'nama_produk' => 'Keyboard RGB K500',
                'harga' => 350000,
                'stok' => 20,
                'deskripsi' => 'Keyboard gaming RGB dengan desain mechanical.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'nama_produk' => 'Mouse Gaming M200',
                'harga' => 150000,
                'stok' => 30,
                'deskripsi' => 'Mouse gaming ringan dengan DPI tinggi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'nama_produk' => 'Headset Gaming H300',
                'harga' => 250000,
                'stok' => 15,
                'deskripsi' => 'Headset gaming dengan suara jernih.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}