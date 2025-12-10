<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Pengadaan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Penjualan::where('status', 'SELESAI')->sum('total');
        $totalProcurement = Pengadaan::where('status', 'DITERIMA')->sum('total');
        
        // Calculate profit based on actual cost of goods sold (COGS)
        $totalCOGS = 0;
        $detailPenjualan = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.penjualan_id', '=', 'penjualan.id')
            ->join('barang', 'detail_penjualan.barang_id', '=', 'barang.id')
            ->where('penjualan.status', 'SELESAI')
            ->select('detail_penjualan.qty', 'barang.harga_beli')
            ->get();
            
        foreach ($detailPenjualan as $detail) {
            $totalCOGS += $detail->qty * $detail->harga_beli;
        }
        
        // Gross profit = Sales - Cost of Goods Sold
        $grossProfit = $totalSales - $totalCOGS;
        
        // If no COGS data, use simple estimation (70% of sales as cost)
        if ($totalCOGS == 0) {
            $grossProfit = $totalSales * 0.3; // Assume 30% margin
        }
        $totalPengadaan = Pengadaan::count();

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

        // Daily sales for current month
        $dailySales = [];
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        for ($date = $startOfMonth->copy(); $date <= $endOfMonth; $date->addDay()) {
            $total = Penjualan::whereDate('tanggal', $date)
                ->where('status', 'SELESAI')
                ->sum('total');
            
            $dailySales[] = [
                'date' => $date->format('d'),
                'total' => $total
            ];
        }

        $data = [
            'heading' => 'Dashboard Owner',
            'sub_heading' => 'Monitoring bisnis dan laporan keuangan',
            'totalSales' => $totalSales,
            'totalProcurement' => $totalProcurement,
            'totalCOGS' => $totalCOGS,
            'grossProfit' => $grossProfit,
            'profit' => $grossProfit,
            'totalPengadaan' => $totalPengadaan,
            'monthlySales' => $monthlySales,
            'dailySales' => $dailySales,
        ];

        return view('owner.dashboard', $data);
    }
}
