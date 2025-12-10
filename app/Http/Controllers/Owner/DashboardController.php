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
        // Monthly sales data (last 6 months)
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

        // Current month statistics
        $totalSales = Penjualan::where('status', 'SELESAI')
            ->whereMonth('tanggal', Carbon::now()->month)
            ->sum('total');

        $totalProcurement = Pengadaan::where('status', 'DISETUJUI')
            ->whereMonth('tanggal', Carbon::now()->month)
            ->sum('total');

        $profit = $totalSales - $totalProcurement;

        // Total pengadaan (all approved)
        $totalPengadaan = Pengadaan::where('status', 'DISETUJUI')->count();

        $data = [
            'heading' => 'Dashboard Owner',
            'sub_heading' => 'Monitoring bisnis dan laporan keuangan',
            'monthlySales' => $monthlySales,
            'totalSales' => $totalSales,
            'totalProcurement' => $totalProcurement,
            'profit' => $profit,
            'totalPengadaan' => $totalPengadaan,
        ];

        return view('owner.dashboard', $data);
    }
}
