@extends('admin.layouts.admin')

@section('title', 'Buat Pengadaan Baru')

@section('content')
<div class="max-w-4xl">
    {{-- Alert Messages --}}
    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <div class="flex items-center gap-3 mb-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-medium">Terdapat kesalahan:</span>
        </div>
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.pengadaan.store') }}" class="space-y-6">
        @csrf

        {{-- Basic Info Card --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengadaan</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Supplier *</label>
                    <select 
                        name="supplier_id" 
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none"
                    >
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                    <input 
                        type="date" 
                        name="tanggal" 
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none"
                    >
                </div>
            </div>
        </div>

        {{-- Items Card --}}
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Daftar Barang</h3>
                <button 
                    type="button" 
                    onclick="addItem()" 
                    class="flex items-center gap-2 px-3 py-1.5 text-sm bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Barang</span>
                </button>
            </div>

            <div id="items-container" class="space-y-3">
                {{-- Items will be added here dynamically --}}
            </div>

            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <span class="text-lg font-semibold text-gray-900">Total:</span>
                    <span id="total-display" class="text-2xl font-bold text-[#1A73E8]">Rp 0</span>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end gap-3">
            <a 
                href="{{ route('admin.pengadaan.index') }}" 
                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
            >
                Batal
            </a>
            <button 
                type="submit" 
                class="px-6 py-2 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors"
            >
                Simpan Pengadaan
            </button>
        </div>
    </form>
</div>

<script>
let itemIndex = 0;
const barangData = @json($barang);

function addItem() {
    const container = document.getElementById('items-container');
    const itemHtml = `
        <div class="item-row bg-gray-50 p-4 rounded-lg" data-index="${itemIndex}">
            <div class="grid grid-cols-12 gap-3">
                <div class="col-span-5">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Barang</label>
                    <select 
                        name="items[${itemIndex}][barang_id]" 
                        required
                        onchange="updateBarangInfo(${itemIndex})"
                        class="barang-select w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none"
                    >
                        <option value="">Pilih Barang</option>
                        ${barangData.map(b => `<option value="${b.id}" data-harga="${b.harga_beli}">${b.nama}</option>`).join('')}
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Qty</label>
                    <input 
                        type="number" 
                        name="items[${itemIndex}][qty]" 
                        min="1"
                        value="1"
                        required
                        onchange="calculateSubtotal(${itemIndex})"
                        class="qty-input w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none"
                    >
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Harga</label>
                    <input 
                        type="number" 
                        name="items[${itemIndex}][harga]" 
                        min="0"
                        required
                        onchange="calculateSubtotal(${itemIndex})"
                        class="harga-input w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none"
                    >
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Subtotal</label>
                    <input 
                        type="text" 
                        readonly
                        class="subtotal-display w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-gray-100"
                        value="Rp 0"
                    >
                </div>
                <div class="col-span-1 flex items-end">
                    <button 
                        type="button" 
                        onclick="removeItem(${itemIndex})" 
                        class="w-full px-2 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                        title="Hapus"
                    >
                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', itemHtml);
    itemIndex++;
}

function updateBarangInfo(index) {
    const row = document.querySelector(`.item-row[data-index="${index}"]`);
    const select = row.querySelector('.barang-select');
    const hargaInput = row.querySelector('.harga-input');
    
    const selectedOption = select.options[select.selectedIndex];
    const harga = selectedOption.getAttribute('data-harga');
    
    if (harga) {
        hargaInput.value = harga;
        calculateSubtotal(index);
    }
}

function calculateSubtotal(index) {
    const row = document.querySelector(`.item-row[data-index="${index}"]`);
    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
    const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
    const subtotal = qty * harga;
    
    row.querySelector('.subtotal-display').value = 'Rp ' + subtotal.toLocaleString('id-ID');
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        total += qty * harga;
    });
    
    document.getElementById('total-display').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function removeItem(index) {
    const row = document.querySelector(`.item-row[data-index="${index}"]`);
    row.remove();
    calculateTotal();
}

// Add first item on page load
document.addEventListener('DOMContentLoaded', function() {
    addItem();
});
</script>
@endsection
