<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\User;
use App\Models\Barang;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    public function run()
    {
        // Get kasir users
        $kasirUsers = User::where('role', 'kasir')->get();
        
        if ($kasirUsers->isEmpty()) {
            $this->command->info('No kasir users found. Creating dummy kasir...');
            $kasir = User::create([
                'name' => 'Kasir Demo',
                'username' => 'kasir_demo',
                'email' => 'kasir@demo.com',
                'password' => bcrypt('password'),
                'role' => 'kasir'
            ]);
            $kasirUsers = collect([$kasir]);
        }

        // Get available barang
        $barangList = Barang::with('stok')->get();
        
        if ($barangList->isEmpty()) {
            $this->command->error('No barang found. Please run BarangSeeder first.');
            return;
        }

        $this->command->info('Creating penjualan dummy data...');

        // Generate sales data for the last 6 months (more realistic distribution)
        $startDate = Carbon::now()->subMonths(6);
        $endDate = Carbon::now();
        
        $transactionNumber = 1;

        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            // More realistic transaction distribution
            // Older months: fewer transactions, Recent months: more transactions
            $monthsAgo = $date->diffInMonths(Carbon::now());
            
            if ($monthsAgo >= 5) {
                $transactionsPerDay = rand(0, 2); // Very old: 0-2 transactions
            } elseif ($monthsAgo >= 3) {
                $transactionsPerDay = rand(1, 4); // Old: 1-4 transactions  
            } elseif ($monthsAgo >= 1) {
                $transactionsPerDay = rand(2, 6); // Recent: 2-6 transactions
            } else {
                $transactionsPerDay = rand(3, 8); // Current month: 3-8 transactions
            }
            
            for ($i = 0; $i < $transactionsPerDay; $i++) {
                $kasir = $kasirUsers->random();
                
                // Create random time for transaction
                $transactionTime = $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59));
                
                // Create penjualan record
                $penjualan = Penjualan::create([
                    'no_transaksi' => 'TRX' . str_pad($transactionNumber, 6, '0', STR_PAD_LEFT),
                    'tanggal' => $transactionTime,
                    'kasir_id' => $kasir->id,
                    'total' => 0, // Will be calculated later
                    'bayar' => 0, // Will be set later
                    'kembalian' => 0, // Will be calculated later
                    'status' => 'SELESAI',
                ]);

                // Add random items to this transaction (1-5 items)
                $itemCount = rand(1, 5);
                $totalAmount = 0;

                for ($j = 0; $j < $itemCount; $j++) {
                    $barang = $barangList->random();
                    $qty = rand(1, 3); // Random quantity 1-3
                    $harga = $barang->harga_jual;
                    $subtotal = $qty * $harga;

                    DetailPenjualan::create([
                        'penjualan_id' => $penjualan->id,
                        'barang_id' => $barang->id,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ]);

                    $totalAmount += $subtotal;
                }

                // Update penjualan with calculated totals
                $bayar = $totalAmount + rand(0, 50000); // Add some random extra payment
                $penjualan->update([
                    'total' => $totalAmount,
                    'bayar' => $bayar,
                    'kembalian' => $bayar - $totalAmount,
                ]);

                $transactionNumber++;
            }
        }

        $this->command->info('Penjualan dummy data created successfully!');
        $this->command->info('Total transactions: ' . ($transactionNumber - 1));
    }
}