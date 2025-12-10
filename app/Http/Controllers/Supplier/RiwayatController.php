<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login.index')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }
        
        $riwayats = Pengadaan::where('supplier_id', $supplier->id)
            ->whereIn('status', ['DISETUJUI', 'DITOLAK', 'DITOLAK_OWNER'])
            ->with('details.barang')
            ->orderBy('tanggal', 'desc')
            ->get();

        $data = [
            'heading' => 'Riwayat Pengadaan',
            'sub_heading' => 'Riwayat pengadaan yang sudah diproses',
            'riwayats' => $riwayats,
            'supplier' => $supplier,
        ];

        return view('supplier.riwayat.index', $data);
    }
}
