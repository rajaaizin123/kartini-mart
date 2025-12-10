@extends('supplier.layouts.supplier')

@section('title', 'Profil Supplier')

@section('content')
<div class="bg-white rounded-xl p-6 border border-gray-200">
    <div class="flex items-center gap-6 mb-6 pb-6 border-b border-gray-200">
        <div class="w-20 h-20 bg-[#1A73E8] rounded-full flex items-center justify-center">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $supplier->nama }}</h2>
            <p class="text-gray-500">Supplier</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Nama Supplier</label>
            <p class="text-gray-900 font-medium">{{ $supplier->nama }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Alamat</label>
            <p class="text-gray-900 font-medium">{{ $supplier->alamat }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Telepon</label>
            <p class="text-gray-900 font-medium">{{ $supplier->telepon }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
            <p class="text-gray-900 font-medium">{{ $supplier->email }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Username</label>
            <p class="text-gray-900 font-medium">{{ Auth::user()->username }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">
                Aktif
            </span>
        </div>
    </div>
</div>
@endsection