<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $total_barang = DB::table('barang')->count();
        $total_supplier = DB::table('supplier')->count();
        $total_stok = DB::table('stok')->sum('jumlah_stok');
        $penjualan_hari_ini = DB::table('penjualan')
            ->whereDate('tanggal', today())
            ->where('status', 'SELESAI')
            ->count();
        $total_penjualan = DB::table('penjualan')
            ->where('status', 'SELESAI')
            ->sum('total');
        $total_penjualan_hari_ini = DB::table('penjualan')
            ->whereDate('tanggal', today())
            ->where('status', 'SELESAI')
            ->sum('total');

        // Monthly sales data for chart (last 6 months)
        $monthlySales = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $total = Penjualan::whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->where('status', 'SELESAI')
                ->sum('total');
            
            $monthlySales[] = [
                'month' => $date->format('M Y'),
                'total' => $total
            ];
        }

       // dd($monthlySales);
        $data = [
            'total_barang' => $total_barang,
            'total_supplier' => $total_supplier,
            'total_stok' => $total_stok,
            'penjualan_hari_ini' => $penjualan_hari_ini,
            'transaksi_hari_ini' => $total_penjualan_hari_ini,
            'total_penjualan' => $total_penjualan,
            'monthlySales' => $monthlySales,
            'heading' => 'Dashboard',
            'sub_heading' => 'Selamat datang di sistem pengelolaan Minimarket Kartini',
        ];

        return view('admin.dashboard', $data);
    }
}
