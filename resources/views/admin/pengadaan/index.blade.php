@extends('admin.layouts.admin')

@section('title', 'Pengadaan Barang')

@section('content')
<div class="space-y-6">
    {{-- Alert Messages --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Action Bar --}}
    <div class="flex items-center justify-end">
        <a 
            href="{{ route('admin.pengadaan.create') }}" 
            class="flex items-center gap-2 px-4 py-2 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Buat Pengadaan Baru</span>
        </a>
    </div>

    {{-- Cards Grid --}}
    @if($pengadaan->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pengadaan as $item)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-200 overflow-hidden">
            {{-- Card Header --}}
            <div class="bg-gradient-to-r from-[#1A73E8] to-[#1557b0] px-6 py-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <p class="text-white text-xs font-medium opacity-90">{{ $item->no_pengadaan }}</p>
                        <h3 class="text-white font-semibold text-lg">{{ $item->supplier->nama ?? 'Supplier tidak ditemukan' }}</h3>
                        <p class="text-white text-sm opacity-90 mt-1">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="px-6 py-4 space-y-3">
                {{-- Status Badge --}}
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Status:</span>
                    @php
                        $statusColors = [
                            'MENUNGGU_SUPPLIER' => 'bg-yellow-100 text-yellow-700',
                            'MENUNGGU_OWNER' => 'bg-blue-100 text-blue-700',
                            'DISETUJUI' => 'bg-green-100 text-green-700',
                            'DITOLAK_SUPPLIER' => 'bg-red-100 text-red-700',
                            'DITOLAK_OWNER' => 'bg-red-100 text-red-700',
                        ];
                        $statusLabels = [
                            'MENUNGGU_SUPPLIER' => 'Menunggu Supplier',
                            'MENUNGGU_OWNER' => 'Menunggu Owner',
                            'DISETUJUI' => 'Disetujui',
                            'DITOLAK_SUPPLIER' => 'Ditolak Supplier',
                            'DITOLAK_OWNER' => 'Ditolak Owner',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $statusLabels[$item->status] ?? $item->status }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="space-y-2">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500">Dibuat oleh</p>
                            <p class="text-sm text-gray-900 truncate">{{ $item->admin->name }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500">Total</p>
                            <p class="text-lg font-semibold text-gray-900">Rp {{ number_format($item->total, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    @if($item->validator)
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500">Divalidasi oleh</p>
                            <p class="text-sm text-gray-900 truncate">{{ $item->validator->name }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Card Footer --}}
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-end">
                <a 
                    href="{{ route('admin.pengadaan.show', $item->id) }}" 
                    class="flex items-center gap-1 px-3 py-1.5 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span>Lihat Detail</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada pengadaan</h3>
        <p class="mt-2 text-sm text-gray-500">Mulai dengan membuat pengadaan baru</p>
        <a 
            href="{{ route('admin.pengadaan.create') }}" 
            class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Buat Pengadaan Baru</span>
        </a>
    </div>
    @endif

    {{-- Pagination --}}
    @if($pengadaan->hasPages())
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-700">
            Menampilkan {{ $pengadaan->firstItem() }} - {{ $pengadaan->lastItem() }} dari {{ $pengadaan->total() }} data
        </div>
        <div>
            {{ $pengadaan->links() }}
        </div>
    </div>
    @endif
</div>
@endsection
