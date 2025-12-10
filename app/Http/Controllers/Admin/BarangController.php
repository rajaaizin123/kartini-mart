<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Stok;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->query('query', '');
        $kategori = $request->query('kategori', '');

        $data_barang = Barang::query()
            ->when($query, function($q) use ($query) {
                $q->where(function($q2) use ($query) {
                    $q2->where('nama', 'like', "%{$query}%")
                    ->orWhere('kode_barang', 'like', "%{$query}%");
                });
            })
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $data_kategori = Barang::select('kategori')->distinct()->pluck('kategori');

        $data = [
            'data_barang' => $data_barang,
            'data_kategori' => $data_kategori,
            'heading' => 'Kelola Barang',
            'sub_heading' => 'Manajemen data barang',
            'query' => $query,
            'kategori' => $kategori,
        ];

        return view('admin.barang.index', $data);
    }

    public function search(Request $request)
    {
        $query = $request->query('query', '');
        $kategori = $request->query('kategori', '');

        $data_barang = Barang::query()
            ->when($query, function($q) use ($query) {
                $q->where(function($q2) use ($query) {
                    $q2->where('nama', 'like', "%{$query}%")
                    ->orWhere('kode_barang', 'like', "%{$query}%");
                });
            })
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->get();

        return view('admin.barang.table', compact('data_barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang',
            'nama' => 'required',
            'kategori' => 'nullable',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'satuan' => 'nullable',
            'stok_awal' => 'required|integer|min:0',
        ]);

        $barang = Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'satuan' => $request->satuan,
        ]);

        Stok::create([
            'barang_id' => $barang->id,
            'jumlah_stok' => $request->stok_awal,
            'lokasi' => 'Gudang Utama',
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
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
        $barang = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang,' . $barang->id,
            'nama' => 'required',
            'kategori' => 'nullable',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'nullable|integer',
        ]);

        $barang->update($request->all());

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            $barang->delete();

            return redirect()->route('admin.barang.index')
                ->with('success', 'Barang berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {

            return redirect()->route('admin.barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah digunakan di penjualan.');
        }
    }

    public function checkKode($kode, Request $request)
    {
        $barangId = $request->query('id');
        
        $exists = Barang::where('kode_barang', $kode)
            ->when($barangId, function($query) use ($barangId) {
                return $query->where('id', '!=', $barangId);
            })
            ->exists();

        return response()->json(['exists' => $exists]);
    }
}
