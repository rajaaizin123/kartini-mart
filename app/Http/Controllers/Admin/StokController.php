<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stok;
use App\Models\Barang;

class StokController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $data_barang = Barang::with('stok')
            ->when($search, function($q) use ($search) {
                $q->where(function($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(20);

        $data = [
            'heading' => 'Stok Barang',
            'sub_heading' => 'Monitor dan kelola stok barang',
            'data_barang' => $data_barang,
            'search' => $search,
        ];

        return view('admin.stok.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'type' => 'required|in:tambah,kurang',
                'jumlah' => 'required|integer|min:1'
            ]);

            $barang = Barang::findOrFail($id);
            
            // Get or create stok with default values
            $stok = $barang->stok()->firstOrCreate(
                ['barang_id' => $id],
                [
                    'jumlah_stok' => 0,
                    'lokasi' => 'Gudang Utama'
                ]
            );

            if ($request->type === 'tambah') {
                $stok->jumlah_stok += $request->jumlah;
            } else {
                $stok->jumlah_stok = max(0, $stok->jumlah_stok - $request->jumlah);
            }

            $stok->save();

            // Calculate status
            $status = 'Aman';
            if ($stok->jumlah_stok == 0) {
                $status = 'Habis';
            } elseif ($stok->jumlah_stok < 5) {
                $status = 'Hampir Habis';
            }

            return response()->json([
                'success' => true,
                'new_stok' => $stok->jumlah_stok,
                'status' => $status,
                'message' => 'Stok berhasil diupdate'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update stok: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
