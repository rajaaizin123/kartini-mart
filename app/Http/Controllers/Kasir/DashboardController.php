<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's sales by this kasir
        $penjualan_hari_ini = Penjualan::where('kasir_id', Auth::id())
            ->whereDate('tanggal', today())
            ->where('status', 'SELESAI')
            ->sum('total');

        $transaksi_hari_ini = Penjualan::where('kasir_id', Auth::id())
            ->whereDate('tanggal', today())
            ->where('status', 'SELESAI')
            ->count();

        // Recent transactions
        $recent_transactions = Penjualan::with(['details'])
            ->where('kasir_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $data = [
            'heading' => 'Dashboard Kasir',
            'sub_heading' => 'Selamat datang di sistem kasir Minimarket Kartini',
            'penjualan_hari_ini' => $penjualan_hari_ini,
            'transaksi_hari_ini' => $transaksi_hari_ini,
            'recent_transactions' => $recent_transactions,
        ];

        return view('kasir.dashboard', $data);
    }
}
