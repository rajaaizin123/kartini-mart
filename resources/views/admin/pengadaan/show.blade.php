@extends('admin.layouts.admin')

@section('title', 'Detail Pengadaan')

@section('content')
<div class="max-w-4xl space-y-6">
    {{-- Back Button --}}
    <div>
        <a 
            href="{{ route('admin.pengadaan.index') }}" 
            class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Header Card --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $pengadaan->no_pengadaan }}</h2>
                <p class="text-gray-500 mt-1">{{ \Carbon\Carbon::parse($pengadaan->tanggal)->format('d F Y') }}</p>
            </div>
            @php
                $statusColors = [
                    'MENUNGGU_SUPPLIER' => 'bg-yellow-100 text-yellow-700',
                    'MENUNGGU_OWNER' => 'bg-blue-100 text-blue-700',
                    'DISETUJUI' => 'bg-green-100 text-green-700',
                    'DITOLAK' => 'bg-red-100 text-red-700',
                    'DITOLAK_OWNER' => 'bg-red-100 text-red-700',
                ];
                $statusLabels = [
                    'MENUNGGU_SUPPLIER' => 'Menunggu Supplier',
                    'MENUNGGU_OWNER' => 'Menunggu Owner',
                    'DISETUJUI' => 'Disetujui',
                    'DITOLAK' => 'Ditolak Supplier',
                    'DITOLAK_OWNER' => 'Ditolak Owner',
                ];
            @endphp
            <span class="px-4 py-2 rounded-full text-sm font-medium {{ $statusColors[$pengadaan->status] ?? 'bg-gray-100 text-gray-700' }}">
                {{ $statusLabels[$pengadaan->status] ?? $pengadaan->status }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Supplier</h3>
                <p class="text-gray-900 font-medium">{{ $pengadaan->supplier->nama ?? '-' }}</p>
                <p class="text-sm text-gray-500">{{ $pengadaan->supplier->telepon ?? '-' }}</p>
                <p class="text-sm text-gray-500">{{ $pengadaan->supplier->email ?? '-' }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Dibuat Oleh</h3>
                <p class="text-gray-900 font-medium">{{ $pengadaan->admin->name }}</p>
                <p class="text-sm text-gray-500">{{ $pengadaan->admin->email }}</p>
            </div>

            @if($pengadaan->validator)
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Divalidasi Oleh</h3>
                <p class="text-gray-900 font-medium">{{ $pengadaan->validator->name }}</p>
                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($pengadaan->tgl_validasi)->format('d F Y, H:i') }}</p>
            </div>
            @endif

            @if($pengadaan->alasan_tolak)
            <div class="col-span-2">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Alasan Penolakan</h3>
                <p class="text-gray-900">{{ $pengadaan->alasan_tolak }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Items Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Daftar Barang</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pengadaan->details as $index => $detail)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $detail->barang->nama }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $detail->qty }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Total:</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-lg font-bold text-[#1A73E8]">
                            Rp {{ number_format($pengadaan->total, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
