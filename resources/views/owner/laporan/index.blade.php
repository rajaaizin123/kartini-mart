@extends('owner.layouts.owner')

@section('title', 'Laporan')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Laporan Penjualan Card --}}
        <a href="{{ route(Auth::user()->role . '.laporan.penjualan') }}" class="block">
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-200 overflow-hidden">
                <div class="bg-gradient-to-r from-[#1A73E8] to-[#1557b0] px-6 py-8">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="blue" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-xl">Laporan Penjualan</h3>
                            <p class="text-white opacity-90 text-sm mt-1">Lihat data transaksi penjualan</p>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Klik untuk melihat laporan</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </a>

        {{-- Laporan Stok Card --}}
        <a href="{{ route(Auth::user()->role . '.laporan.stok') }}" class="block">
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-200 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-8">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="green" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-xl">Laporan Stok</h3>
                            <p class="text-white opacity-90 text-sm mt-1">Lihat data stok barang</p>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Klik untuk melihat laporan</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
