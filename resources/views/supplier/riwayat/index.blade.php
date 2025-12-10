@extends('supplier.layouts.supplier')

@section('title', 'Riwayat Pengadaan')

@section('content')
<div class="bg-white rounded-xl border border-gray-200">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($riwayats as $riwayat)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">Rp {{ number_format($riwayat->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($riwayat->status == 'DISETUJUI')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            DISETUJUI
                        </span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            DITOLAK
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <button onclick="showDetail({{ $riwayat->id }})" class="text-blue-600 hover:text-blue-800">
                            Lihat Detail
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Belum ada riwayat pengadaan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Detail Modal --}}
@foreach($riwayats as $riwayat)
<div id="detailModal{{ $riwayat->id }}" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 max-w-2xl w-full mx-4 max-h-[80vh] overflow-y-auto">
        <h3 class="text-lg font-semibold mb-4">Detail Pengadaan</h3>
        
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-medium">{{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                @if($riwayat->status == 'DISETUJUI')
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">DISETUJUI</span>
                @else
                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">DITOLAK</span>
                @endif
            </div>
        </div>

        <table class="w-full mb-4">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Barang</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Jumlah</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Harga</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($riwayat->details as $detail)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $detail->barang->nama }}</td>
                        <td class="px-4 py-2 text-sm">{{ $detail->jumlah }}</td>
                        <td class="px-4 py-2 text-sm">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-sm">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t pt-4">
            <p class="text-right font-semibold">Total: Rp {{ number_format($riwayat->total, 0, ',', '.') }}</p>
        </div>

        <button onclick="hideDetail({{ $riwayat->id }})" class="mt-4 w-full bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
            Tutup
        </button>
    </div>
</div>
@endforeach

<script>
function showDetail(id) {
    document.getElementById('detailModal' + id).classList.remove('hidden');
}

function hideDetail(id) {
    document.getElementById('detailModal' + id).classList.add('hidden');
}
</script>
@endsection
