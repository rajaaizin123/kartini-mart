<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    /**
     * Display transaction history
     */
    public function index()
    {
        $penjualan = Penjualan::with(['kasir', 'details'])
            ->where('kasir_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $data = [
            'heading' => 'Riwayat Penjualan',
            'sub_heading' => 'Daftar transaksi penjualan',
            'penjualan' => $penjualan,
        ];

        return view('kasir.penjualan.index', $data);
    }

    /**
     * Show form to create new transaction
     */
    public function create()
    {
        $barang = Barang::with('stok')->orderBy('nama')->get();

        $data = [
            'heading' => 'Transaksi Penjualan',
            'sub_heading' => 'Buat transaksi penjualan baru',
            'barang' => $barang,
        ];

        return view('kasir.penjualan.create', $data);
    }

    /**
     * Get product by barcode (AJAX)
     */
    public function getBarangByBarcode(Request $request)
    {
        $barcode = $request->input('barcode');
        
        $barang = Barang::with('stok')
            ->where('kode_barang', $barcode)
            ->first();

        if (!$barang) {
            return response()->json(['error' => 'Barang tidak ditemukan'], 404);
        }

        $stok = $barang->stok ? $barang->stok->jumlah_stok : 0;

        return response()->json([
            'id' => $barang->id,
            'kode_barang' => $barang->kode_barang,
            'nama' => $barang->nama,
            'harga_jual' => $barang->harga_jual,
            'stok' => $stok,
        ]);
    }

    /**
     * Store new transaction
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barang,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
            'bayar' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Generate nomor transaksi
            $lastPenjualan = Penjualan::latest('id')->first();
            $nextNumber = $lastPenjualan ? (intval(substr($lastPenjualan->no_transaksi, 3)) + 1) : 1;
            $noTransaksi = 'TRX' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            // Calculate total
            $total = 0;
            foreach ($validated['items'] as $item) {
                // Check stock
                $stok = Stok::where('barang_id', $item['barang_id'])->first();
                if (!$stok || $stok->jumlah_stok < $item['qty']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Stok tidak mencukupi untuk beberapa barang');
                }
                $total += $item['qty'] * $item['harga'];
            }

            // Check if payment is enough
            if ($validated['bayar'] < $total) {
                DB::rollBack();
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Jumlah bayar kurang dari total');
            }

            // Create penjualan
            $penjualan = Penjualan::create([
                'no_transaksi' => $noTransaksi,
                'tanggal' => now(),
                'kasir_id' => Auth::id(),
                'total' => $total,
                'bayar' => $validated['bayar'],
                'kembalian' => $validated['bayar'] - $total,
                'status' => 'SELESAI',
            ]);

            // Create detail and reduce stock
            foreach ($validated['items'] as $item) {
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id' => $item['barang_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['qty'] * $item['harga'],
                ]);

                // Reduce stock
                $stok = Stok::where('barang_id', $item['barang_id'])->first();
                $stok->jumlah_stok -= $item['qty'];
                $stok->save();
            }

            DB::commit();

            return redirect()->route('kasir.penjualan.show', $penjualan->id)
                ->with('success', 'Transaksi berhasil dengan nomor ' . $noTransaksi);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display transaction receipt
     */
    public function show($id)
    {
        $penjualan = Penjualan::with(['kasir', 'details.barang'])
            ->findOrFail($id);

        $data = [
            'heading' => 'Struk Penjualan',
            'sub_heading' => 'Detail transaksi penjualan',
            'penjualan' => $penjualan,
        ];

        return view('kasir.penjualan.show', $data);
    }
}
