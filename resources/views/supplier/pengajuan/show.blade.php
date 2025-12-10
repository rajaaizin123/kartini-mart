@extends('supplier.layouts.supplier')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="space-y-6">
    {{-- Info Pengadaan --}}
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <h3 class="text-lg font-semibold mb-4">Informasi Pengadaan</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-medium">{{ \Carbon\Carbon::parse($pengajuan->tanggal)->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                    {{ $pengajuan->status }}
                </span>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total</p>
                <p class="font-medium">Rp {{ number_format($pengajuan->total, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Detail Barang --}}
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Detail Barang</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pengajuan->details ?? [] as $detail)
                    <tr>
                        <td class="px-6 py-4 text-sm">{{ $detail->barang->nama ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $detail->qty ?? 0 }}</td>
                        <td class="px-6 py-4 text-sm">Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm">Rp {{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada detail barang
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Actions --}}
    @if($pengajuan->status == 'MENUNGGU_SUPPLIER')
    <div class="flex gap-4">
        <form action="{{ route('supplier.pengajuan.approve', $pengajuan->id) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                Setujui Pengajuan
            </button>
        </form>
        <button onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="flex-1 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors">
            Tolak Pengajuan
        </button>
    </div>
    @endif

    <a href="{{ route('supplier.pengajuan.index') }}" class="inline-block text-blue-600 hover:text-blue-800">
        ← Kembali
    </a>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold mb-4">Tolak Pengajuan</h3>
        <form action="{{ route('supplier.pengajuan.reject', $pengajuan->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea name="keterangan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2" required></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Tolak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
