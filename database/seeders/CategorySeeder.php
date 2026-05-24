<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'nama' => 'Keyboard',
                'deskripsi' => 'Produk keyboard gaming',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Mouse',
                'deskripsi' => 'Produk mouse gaming',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Headset',
                'deskripsi' => 'Produk headset gaming',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Controller',
                'deskripsi' => 'Produk controller gaming',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}