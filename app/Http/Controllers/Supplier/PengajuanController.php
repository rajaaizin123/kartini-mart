<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login.index')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }

        $pengajuans = Pengadaan::where('supplier_id', $supplier->id)
            ->where('status', 'MENUNGGU_SUPPLIER')
            ->with('details.barang')
            ->orderBy('tanggal', 'desc')
            ->get();

        $data = [
            'heading' => 'Pengajuan Masuk',
            'sub_heading' => 'Daftar pengajuan pengadaan yang menunggu validasi',
            'pengajuans' => $pengajuans,
            'supplier' => $supplier
        ];

        return view('supplier.pengajuan.index', $data);
    }

    public function show($id)
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login.index')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }
        
        $pengajuan = Pengadaan::where('supplier_id', $supplier->id)
            ->where('id', $id)
            ->with('details.barang')
            ->firstOrFail();

        $data = [
            'heading' => 'Detail Pengajuan',
            'sub_heading' => 'Detail pengajuan pengadaan #' . $pengajuan->id,
            'pengajuan' => $pengajuan,
            'supplier' => $supplier,
        ];

        return view('supplier.pengajuan.show', $data);
    }

    public function approve($id)
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login.index')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }
        
        $pengajuan = Pengadaan::where('supplier_id', $supplier->id)
            ->where('id', $id)
            ->where('status', 'MENUNGGU_SUPPLIER')
            ->firstOrFail();

        $pengajuan->update([
            'status' => 'DISETUJUI',
            'tgl_validasi' => now()
        ]);

        return redirect()->route('supplier.pengajuan.index')
            ->with('success', 'Pengajuan berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }
        
        $pengajuan = Pengadaan::where('supplier_id', $supplier->id)
            ->where('id', $id)
            ->where('status', 'MENUNGGU_SUPPLIER')
            ->firstOrFail();

        $pengajuan->update([
            'status' => 'DITOLAK',
            'alasan_tolak' => $request->keterangan ?? 'Ditolak oleh supplier',
            'tgl_validasi' => now()
        ]);

        return redirect()->route('supplier.pengajuan.index')
            ->with('success', 'Pengajuan berhasil ditolak');
    }
}
