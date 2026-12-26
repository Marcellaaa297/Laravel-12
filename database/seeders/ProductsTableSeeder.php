<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'nama' => 'Beras 5KG',
                'barcode' => 'B0001',
                'id_kategori' => 1,
                'qty' => 20,
                'harga_beli' => 56000,
                'harga_jual' => 64000,
                'deskripsi' => 'Beras kemasan 5 kilogram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Kopi Sachet',
                'barcode' => 'B0002',
                'id_kategori' => 2,
                'qty' => 50,
                'harga_beli' => 1000,
                'harga_jual' => 1500,
                'deskripsi' => 'Kopi kemasan sachet',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Detergen 1KG',
                'barcode' => 'B0003',
                'id_kategori' => 3,
                'qty' => 15,
                'harga_beli' => 18000,
                'harga_jual' => 22000,
                'deskripsi' => 'Detergen kemasan 1 kilogram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Gula Pasir 1KG',
                'barcode' => 'B0004',
                'id_kategori' => 1,
                'qty' => 30,
                'harga_beli' => 14000,
                'harga_jual' => 17000,
                'deskripsi' => 'Gula pasir kemasan 1 kilogram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Air Mineral',
                'barcode' => 'B0005',
                'id_kategori' => 2,
                'qty' => 40,
                'harga_beli' => 2500,
                'harga_jual' => 3500,
                'deskripsi' => 'Air mineral kemasan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}