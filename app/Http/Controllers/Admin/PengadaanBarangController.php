<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use App\Models\DetailPengadaan;
use App\Models\Supplier;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PengadaanBarangController extends Controller
{
    /**
     * Display a listing of procurement requests
     */
    public function index()
    {
        $pengadaan = Pengadaan::with(['supplier', 'admin', 'validator'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $data = [
            'heading' => 'Pengadaan Barang',
            'sub_heading' => 'Buat pengajuan pengadaan ke supplier',
            'pengadaan' => $pengadaan,
        ];

        return view('admin.pengadaan.index', $data);
    }

    /**
     * Show the form for creating a new procurement request
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        $barang = Barang::orderBy('nama')->get();

        $data = [
            'heading' => 'Buat Pengadaan Baru',
            'sub_heading' => 'Buat pengajuan pengadaan barang ke supplier',
            'suppliers' => $suppliers,
            'barang' => $barang,
        ];

        return view('admin.pengadaan.create', $data);
    }

    /**
     * Store a newly created procurement request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:supplier,id',
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barang,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ], [
            'supplier_id.required' => 'Supplier wajib dipilih',
            'tanggal.required' => 'Tanggal wajib diisi',
            'items.required' => 'Minimal harus ada 1 item barang',
            'items.*.barang_id.required' => 'Barang wajib dipilih',
            'items.*.qty.required' => 'Jumlah wajib diisi',
            'items.*.qty.min' => 'Jumlah minimal 1',
            'items.*.harga.required' => 'Harga wajib diisi',
        ]);

        try {
            DB::beginTransaction();

            // Generate nomor pengadaan
            $lastPengadaan = Pengadaan::latest('id')->first();
            $nextNumber = $lastPengadaan ? (intval(substr($lastPengadaan->no_pengadaan, 3)) + 1) : 1;
            $noPengadaan = 'PGD' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

            // Calculate total
            $total = 0;
            foreach ($validated['items'] as $item) {
                $total += $item['qty'] * $item['harga'];
            }

            // Create pengadaan
            $pengadaan = Pengadaan::create([
                'no_pengadaan' => $noPengadaan,
                'tanggal' => $validated['tanggal'],
                'admin_id' => Auth::id(),
                'supplier_id' => $validated['supplier_id'],
                'total' => $total,
                'status' => 'MENUNGGU_SUPPLIER',
            ]);

            // Create detail pengadaan
            foreach ($validated['items'] as $item) {
                DetailPengadaan::create([
                    'pengadaan_id' => $pengadaan->id,
                    'barang_id' => $item['barang_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['qty'] * $item['harga'],
                ]);
            }

            DB::commit();

            return redirect()->route('admin.pengadaan.index')
                ->with('success', 'Pengadaan berhasil dibuat dengan nomor ' . $noPengadaan);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat pengadaan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified procurement request
     */
    public function show($id)
    {
        $pengadaan = Pengadaan::with(['supplier', 'admin', 'validator', 'details.barang'])
            ->findOrFail($id);

        $data = [
            'heading' => 'Detail Pengadaan',
            'sub_heading' => 'Informasi lengkap pengadaan barang',
            'pengadaan' => $pengadaan,
        ];

        return view('admin.pengadaan.show', $data);
    }
}
