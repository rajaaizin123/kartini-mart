<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barang')->insert([
            [
                'kode_barang' => 'BRG001',
                'nama' => 'Pulpen',
                'kategori' => 'ATK',
                'harga_beli' => 2000,
                'harga_jual' => 3000,
                'satuan' => 'pcs',
            ],
            [
                'kode_barang' => 'BRG002',
                'nama' => 'Buku Tulis',
                'kategori' => 'ATK',
                'harga_beli' => 2500,
                'harga_jual' => 5000,
                'satuan' => 'pcs',
            ],
        ]);
    }
}
