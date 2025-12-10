<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing users
        DB::table('users')->truncate();
        
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'name' => 'Admin Kartini',
                'email' => 'admin@kartini.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'owner',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'name' => 'Owner Kartini',
                'email' => 'owner@kartini.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'kasir',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
                'name' => 'Kasir Kartini',
                'email' => 'kasir@kartini.com',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
