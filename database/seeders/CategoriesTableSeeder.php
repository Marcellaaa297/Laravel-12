<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'nama_kategori' => 'Makanan',
                'deskripsi' => 'Kategori produk makanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Minuman',
                'deskripsi' => 'Kategori produk minuman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Kebutuhan Rumah',
                'deskripsi' => 'Kategori kebutuhan rumah tangga',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}