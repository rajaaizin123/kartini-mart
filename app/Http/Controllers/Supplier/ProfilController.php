<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $supplier = $user->supplier;
        
        if (!$supplier) {
            return redirect()->route('login.index')
                ->with('error', 'Akun Anda belum terhubung dengan data supplier. Hubungi administrator.');
        }

        $data = [
            'heading' => 'Profil Supplier',
            'sub_heading' => 'Informasi data supplier Anda',
            'supplier' => $supplier,
            'user' => $user,
        ];

        return view('supplier.profil', $data);
    }
}
