<div class="overflow-x-auto">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-6 py-4 text-gray-700">Kode</th>
                <th class="text-left px-6 py-4 text-gray-700">Nama</th>
                <th class="text-left px-6 py-4 text-gray-700">Kategori</th>
                <th class="text-left px-6 py-4 text-gray-700">Harga Beli</th>
                <th class="text-left px-6 py-4 text-gray-700">Harga Jual</th>
                <th class="text-left px-6 py-4 text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($data_barang as $barang)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-900">{{ $barang->kode_barang }}</td>
                    <td class="px-6 py-4 text-gray-900">{{ $barang->nama }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $barang->kategori }}</td>
                    <td class="px-6 py-4 text-gray-900">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-gray-900">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                data-item="{{ base64_encode(json_encode($barang)) }}"
                                onclick="handleOpenEdit(this)"
                                class="p-2 text-[#1A73E8] hover:bg-blue-50 rounded-lg transition-colors">
                                Edit
                            </button>
                            <button
                                type="button"
                                onclick="openDeleteModal('{{ $barang->id }}')"
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center py-4 text-gray-900" colspan="6">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($data_barang->hasPages())
<div class="px-6 py-4 border-t border-gray-200">
    {{ $data_barang->links('vendor.pagination.custom') }}
</div>
@endif