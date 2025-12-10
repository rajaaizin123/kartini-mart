<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing suppliers
        \App\Models\Supplier::truncate();
        
        // Create supplier users and suppliers
        $suppliers = [
            [
                'kode_supplier' => 'SUP001',
                'nama' => 'PT. Sumber Makmur',
                'alamat' => 'Jl. Raya Industri No. 123, Jakarta',
                'telepon' => '021-12345678',
                'email' => 'info@sumbermakmur.com',
                'kontak_person' => 'Budi Santoso',
                'username' => 'supplier1',
                'password' => 'password',
            ],
            [
                'kode_supplier' => 'SUP002',
                'nama' => 'CV. Mitra Jaya',
                'alamat' => 'Jl. Perdagangan No. 45, Bandung',
                'telepon' => '022-87654321',
                'email' => 'contact@mitrajaya.com',
                'kontak_person' => 'Siti Rahayu',
                'username' => 'supplier2',
                'password' => 'password',
            ],
            [
                'kode_supplier' => 'SUP003',
                'nama' => 'UD. Berkah Sejahtera',
                'alamat' => 'Jl. Pasar Besar No. 78, Surabaya',
                'telepon' => '031-55667788',
                'email' => 'berkah@sejahtera.co.id',
                'kontak_person' => 'Ahmad Hidayat',
                'username' => 'supplier3',
                'password' => 'password',
            ],
        ];
        
        foreach ($suppliers as $supplierData) {
            // Create user account for supplier
            $user = \App\Models\User::create([
                'username' => $supplierData['username'],
                'password' => bcrypt($supplierData['password']),
                'name' => $supplierData['nama'],
                'email' => $supplierData['email'],
                'role' => 'supplier',
            ]);
            
            // Create supplier with user_id
            \App\Models\Supplier::create([
                'kode_supplier' => $supplierData['kode_supplier'],
                'nama' => $supplierData['nama'],
                'alamat' => $supplierData['alamat'],
                'telepon' => $supplierData['telepon'],
                'email' => $supplierData['email'],
                'kontak_person' => $supplierData['kontak_person'],
                'user_id' => $user->id,
            ]);
        }
        
        // Re-enable foreign key checks
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
