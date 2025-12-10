<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login.index')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }
        
        // Statistics
        $totalPengajuan = Pengadaan::where('supplier_id', $supplier->id)
            ->where('status', 'MENUNGGU_SUPPLIER')
            ->count();
            
        $totalDisetujui = Pengadaan::where('supplier_id', $supplier->id)
            ->where('status', 'DISETUJUI')
            ->count();
            
        $totalDitolak = Pengadaan::where('supplier_id', $supplier->id)
            ->where('status', 'DITOLAK')
            ->count();

        $data = [
            'heading' => 'Dashboard Supplier',
            'sub_heading' => 'Selamat datang di portal supplier',
            'totalPengajuan' => $totalPengajuan,
            'totalDisetujui' => $totalDisetujui,
            'totalDitolak' => $totalDitolak,
        ];

        return view('supplier.dashboard', $data);
    }
}