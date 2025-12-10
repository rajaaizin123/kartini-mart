<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers with pagination and search
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode_supplier', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('created_at', 'desc')->paginate(20);

        $data = [
            'heading' => 'Kelola Supplier',
            'sub_heading' => 'Manajemen data supplier',
            'suppliers' => $suppliers,
            'search' => $request->search ?? ''
        ];

        return view('admin.supplier.index', $data);
    }

    /**
     * Show the form for creating a new supplier
     */
    public function create()
    {
        $data = [
            'heading' => 'Tambah Supplier',
            'sub_heading' => 'Tambah supplier baru'
        ];

        return view('admin.supplier.create', $data);
    }

    /**
     * Store a newly created supplier
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:50|unique:supplier,kode_supplier',
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'kontak_person' => 'nullable|string|max:100',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ], [
            'kode_supplier.required' => 'Kode supplier wajib diisi',
            'kode_supplier.unique' => 'Kode supplier sudah digunakan',
            'nama.required' => 'Nama supplier wajib diisi',
            'email.email' => 'Format email tidak valid',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        try {
            DB::beginTransaction();

            // Create user account (mandatory)
            $user = \App\Models\User::create([
                'username' => $validated['username'],
                'password' => bcrypt($validated['password']),
                'name' => $validated['nama'],
                'email' => $validated['email'] ?? $validated['username'] . '@supplier.com',
                'role' => 'supplier',
            ]);

            // Create supplier
            $supplier = Supplier::create([
                'kode_supplier' => $validated['kode_supplier'],
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'],
                'email' => $validated['email'],
                'kontak_person' => $validated['kontak_person'],
                'user_id' => $user->id,
            ]);

            DB::commit();

            $message = 'Supplier dan akun login berhasil dibuat';

            return redirect()->route('admin.supplier.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan supplier: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified supplier
     */
    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:50|unique:supplier,kode_supplier,' . $id,
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'kontak_person' => 'nullable|string|max:100',
        ], [
            'kode_supplier.required' => 'Kode supplier wajib diisi',
            'kode_supplier.unique' => 'Kode supplier sudah digunakan',
            'nama.required' => 'Nama supplier wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);

        try {
            $supplier->update($validated);

            return redirect()->route('admin.supplier.index')
                ->with('success', 'Supplier berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui supplier: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified supplier
     */
    public function destroy($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            
            // Check if supplier has any procurement requests
            if ($supplier->pengadaan()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Tidak dapat menghapus supplier yang memiliki data pengadaan');
            }

            $supplier->delete();

            return redirect()->route('admin.supplier.index')
                ->with('success', 'Supplier berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus supplier: ' . $e->getMessage());
        }
    }

    /**
     * Check if field value already exists
     */
    public function checkField($field, $value, Request $request)
    {
        $supplierId = $request->query('id');
        $exists = false;

        if ($field === 'kode_supplier') {
            $exists = Supplier::where('kode_supplier', $value)
                ->when($supplierId, fn($q) => $q->where('id', '!=', $supplierId))
                ->exists();
        } elseif ($field === 'email') {
            $exists = Supplier::where('email', $value)
                ->when($supplierId, fn($q) => $q->where('id', '!=', $supplierId))
                ->exists();
        } elseif ($field === 'username') {
            $exists = \App\Models\User::where('username', $value)
                ->exists();
        }

        return response()->json(['exists' => $exists]);
    }
}
