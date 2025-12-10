<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display main report page
     */
    public function index()
    {
        $data = [
            'heading' => 'Laporan',
            'sub_heading' => 'Laporan penjualan dan stok barang',
        ];

        return view('owner.laporan.index', $data);
    }

    /**
     * Display sales report
     */
    public function penjualan(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Get sales data
        $penjualan = Penjualan::with(['kasir', 'details.barang'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'SELESAI')
            ->orderBy('tanggal', 'desc')
            ->get();

        // Calculate statistics
        $totalPenjualan = $penjualan->sum('total');
        $totalTransaksi = $penjualan->count();
        $rataRata = $totalTransaksi > 0 ? $totalPenjualan / $totalTransaksi : 0;

        // Group by date for chart
        $chartData = $penjualan->groupBy(function($item) {
            return Carbon::parse($item->tanggal)->format('Y-m-d');
        })->map(function($items) {
            return $items->sum('total');
        });

        $data = [
            'heading' => 'Laporan Penjualan',
            'sub_heading' => 'Laporan transaksi penjualan',
            'penjualan' => $penjualan,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalPenjualan' => $totalPenjualan,
            'totalTransaksi' => $totalTransaksi,
            'rataRata' => $rataRata,
            'chartData' => $chartData,
        ];

        return view('owner.laporan.penjualan', $data);
    }

    /**
     * Display stock report
     */
    public function stok(Request $request)
    {
        $kategori = $request->input('kategori', '');
        $lowStockOnly = $request->input('low_stock', false);

        // Get stock data
        $query = Barang::with('stok');

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $barang = $query->orderBy('nama')->get();

        // Filter low stock if requested
        if ($lowStockOnly) {
            $barang = $barang->filter(function($item) {
                return $item->stok && $item->stok->isLowStock();
            });
        }

        // Calculate statistics
        $totalBarang = $barang->count();
        $totalStok = $barang->sum(function($item) {
            return $item->stok ? $item->stok->jumlah_stok : 0;
        });
        $lowStockCount = $barang->filter(function($item) {
            return $item->stok && $item->stok->isLowStock();
        })->count();

        // Get categories for filter
        $categories = Barang::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $data = [
            'heading' => 'Laporan Stok',
            'sub_heading' => 'Laporan stok barang',
            'barang' => $barang,
            'kategori' => $kategori,
            'lowStockOnly' => $lowStockOnly,
            'categories' => $categories,
            'totalBarang' => $totalBarang,
            'totalStok' => $totalStok,
            'lowStockCount' => $lowStockCount,
        ];

        return view('owner.laporan.stok', $data);
    }

    /**
     * Export report to PDF
     */
    public function exportPDF(Request $request)
    {
        $type = $request->input('type', 'penjualan');
        
        if ($type === 'penjualan') {
            return $this->exportPenjualanPDF($request);
        } else {
            return $this->exportStokPDF($request);
        }
    }

    /**
     * Export sales report to PDF
     */
    private function exportPenjualanPDF(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $penjualan = Penjualan::with(['kasir', 'details.barang'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'SELESAI')
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPenjualan = $penjualan->sum('total');
        $totalTransaksi = $penjualan->count();

        // Detect role from URL
        $viewPrefix = request()->is('admin/*') ? 'admin' : 'owner';
        
        return view("{$viewPrefix}.laporan.pdf.penjualan", compact('penjualan', 'startDate', 'endDate', 'totalPenjualan', 'totalTransaksi'));
    }

    /**
     * Export stock report to PDF
     */
    private function exportStokPDF(Request $request)
    {
        $kategori = $request->input('kategori', '');
        
        $query = Barang::with('stok');
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        
        $barang = $query->orderBy('nama')->get();
        $totalStok = $barang->sum(function($item) {
            return $item->stok ? $item->stok->jumlah_stok : 0;
        });

        // Detect role from URL
        $viewPrefix = request()->is('admin/*') ? 'admin' : 'owner';
        
        return view("{$viewPrefix}.laporan.pdf.stok", compact('barang', 'kategori', 'totalStok'));
    }
}
