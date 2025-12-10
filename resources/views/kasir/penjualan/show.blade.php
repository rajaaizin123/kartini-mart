@extends('kasir.layouts.kasir')

@section('title', 'Struk Penjualan')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Back Button --}}
    <div class="mb-6">
        <a href="{{ route('kasir.penjualan.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Receipt --}}
    <div id="receipt" class="bg-white rounded-lg shadow-lg p-8">
        {{-- Header --}}
        <div class="text-center border-b-2 border-dashed border-gray-300 pb-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">MINIMARKET KARTINI</h1>
            <p class="text-sm text-gray-600">Jl. Senggarang. 123, Kota Tanjungujung</p>
            <p class="text-sm text-gray-600">Telp: (021) 12345678</p>
        </div>

        {{-- Transaction Info --}}
        <div class="mb-6 space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">No. Transaksi:</span>
                <span class="font-semibold text-gray-900">{{ $penjualan->no_transaksi }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Tanggal:</span>
                <span class="text-gray-900">{{ $penjualan->tanggal->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Kasir:</span>
                <span class="text-gray-900">{{ $penjualan->kasir->name }}</span>
            </div>
        </div>

        {{-- Items --}}
        <div class="border-t-2 border-dashed border-gray-300 pt-4 mb-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-300">
                        <th class="text-left py-2 text-gray-600">Item</th>
                        <th class="text-center py-2 text-gray-600">Qty</th>
                        <th class="text-right py-2 text-gray-600">Harga</th>
                        <th class="text-right py-2 text-gray-600">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan->details as $detail)
                    <tr class="border-b border-gray-200">
                        <td class="py-3 text-gray-900">{{ $detail->barang->nama }}</td>
                        <td class="py-3 text-center text-gray-900">{{ $detail->qty }}</td>
                        <td class="py-3 text-right text-gray-900">{{ number_format($detail->harga, 0, ',', '.') }}</td>
                        <td class="py-3 text-right font-medium text-gray-900">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="border-t-2 border-dashed border-gray-300 pt-4 space-y-3">
            <div class="flex justify-between text-lg">
                <span class="font-semibold text-gray-900">Total:</span>
                <span class="font-bold text-gray-900">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Bayar:</span>
                <span class="text-gray-900">Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-lg">
                <span class="font-semibold text-gray-900">Kembalian:</span>
                <span class="font-bold text-green-600">Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Footer --}}
        <div class="border-t-2 border-dashed border-gray-300 mt-6 pt-6 text-center">
            <p class="text-sm text-gray-600 mb-2">Terima kasih atas kunjungan Anda</p>
            <p class="text-sm text-gray-600">Barang yang sudah dibeli tidak dapat dikembalikan</p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="mt-6 flex gap-3">
        <button 
            onclick="window.print()" 
            class="flex-1 px-6 py-3 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors font-medium flex items-center justify-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            <span>Cetak Struk</span>
        </button>
        <a 
            href="{{ route('kasir.penjualan.create') }}" 
            class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium flex items-center justify-center gap-2"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Transaksi Baru</span>
        </a>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #receipt, #receipt * {
        visibility: visible;
    }
    #receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none;
    }
}
</style>
@endsection
