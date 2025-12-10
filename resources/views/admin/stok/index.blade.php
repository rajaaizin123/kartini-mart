@extends('admin.layouts.admin')

@section('title', 'Kelola Stok Barang')



@section('content')

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    {{-- Search Bar --}}
    <div class="p-6 border-b border-gray-200">
        <form method="GET" action="{{ route('admin.stok.index') }}" class="flex gap-4">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" 
                    xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 512 512">
                    <path d="M221.09,64A157.09,157.09,0,1,0,378.18,221.09,157.1,157.1,0,0,0,221.09,64Z" 
                        stroke-width="32" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="338.29" y1="338.29" x2="448" y2="448" stroke-width="32" stroke-linecap="round"/>
                </svg>

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari barang..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-[#1A73E8] outline-none"
                />
            </div>

            <button type="submit" class="px-4 py-2 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors">
                Cari
            </button>
            

        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-gray-700">Kode</th>
                    <th class="px-6 py-3 text-left text-gray-700">Nama Barang</th>
                    <th class="px-6 py-3 text-left text-gray-700">Kategori</th>
                    <th class="px-6 py-3 text-left text-gray-700">Stok</th>
                    <th class="px-6 py-3 text-left text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($data_barang as $barang)
                <tr class="hover:bg-gray-50" data-id="{{ $barang->id }}" data-nama="{{ $barang->nama }}" data-stok="{{ $barang->stok->jumlah_stok ?? 0 }}">
                    <td class="px-6 py-4">{{ $barang->kode_barang }}</td>
                    <td class="px-6 py-4">{{ $barang->nama }}</td>
                    <td class="px-6 py-4">{{ $barang->kategori }}</td>
                    <td class="px-6 py-4 stok">{{ $barang->stok->jumlah_stok ?? 0 }}</td>
                    <td class="px-6 py-4">
                        @php
                            $stok = $barang->stok->jumlah_stok ?? 0;
                            if ($stok == 0) $status = 'Habis';
                            elseif ($stok < 5) $status = 'Hampir Habis';
                            else $status = 'Aman';
                        @endphp
                        <span class="@if($status=='Habis') text-red-600 @elseif($status=='Hampir Habis') text-yellow-600 @else text-green-600 @endif font-semibold">
                            {{ $status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <button onclick="openModal({
                                id: {{ $barang->id }},
                                nama: '{{ $barang->nama }}',
                                stok: {{ $barang->stok->jumlah_stok ?? 0 }}
                            }, 'tambah')" 
                            class="px-3 py-1 bg-green-100 text-green-700 rounded hover:bg-green-200 btn-tambah">
                            Tambah
                        </button>
                        <button onclick="openModal({
                                id: {{ $barang->id }},
                                nama: '{{ $barang->nama }}',
                                stok: {{ $barang->stok->jumlah_stok ?? 0 }}
                            }, 'kurang')" 
                            class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 btn-kurang">
                            Kurang
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada data barang
                    </td>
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
</div>

{{-- Modal --}}
<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl w-full max-w-md">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 id="modal-title" class="text-gray-900 text-lg font-semibold">Update Stok</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">✕</button>
        </div>
        <form id="formModal" class="p-6">
            @csrf
            @method('PATCH')
            <input type="hidden" id="modal-barang-id" name="id">
            
            <div class="mb-4">
                <p class="text-gray-500 mb-1">Nama Barang</p>
                <p id="modal-barang-nama" class="text-gray-900"></p>
            </div>

            <div class="mb-4">
                <p class="text-gray-500 mb-1">Stok Saat Ini</p>
                <p id="modal-stok" class="text-gray-900"></p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Jumlah <span id="modal-aksi-label">Penambahan</span>*</label>
                <input type="number" id="modal-jumlah" name="jumlah" min="1" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
            </div>
            
            <div class="p-4 bg-gray-50 rounded-lg mb-4">
                <p class="text-gray-500 mb-1">Stok Setelah Update</p>
                <p id="modal-stok-update" class="text-gray-900">0</p>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal()"
                    class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" id="modal-submit" class="flex-1 px-4 py-2 text-white rounded-lg bg-blue-600 hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
let currentStok = 0;
let updateType = 'tambah';

function showToast(message, type = 'success') {
    // Fuck it, just use alert for now
    const icon = type === 'success' ? '✅' : '❌';
    alert(icon + ' ' + message);
}

// Fungsi untuk update status display dari server response
function updateStatusFromServer(barangId, status) {
    const row = document.querySelector(`tr[data-id="${barangId}"]`);
    if (!row) return;
    
    const statusCell = row.querySelector('td:nth-child(5) span');
    if (!statusCell) return;
    
    let statusClass;
    
    if (status === 'Habis') {
        statusClass = 'text-red-600';
    } else if (status === 'Hampir Habis') {
        statusClass = 'text-yellow-600';
    } else {
        statusClass = 'text-green-600';
    }
    
    // Update status text dan class
    statusCell.textContent = status;
    statusCell.className = `${statusClass} font-semibold`;
}

function openModal(barang, type = 'tambah') {
    updateType = type;
    const modal = document.getElementById('modal');
    document.getElementById('modal-title').innerText = type === 'tambah' ? 'Tambah Stok' : 'Kurangi Stok';
    document.getElementById('modal-aksi-label').innerText = type === 'tambah' ? 'Penambahan' : 'Pengurangan';

    document.getElementById('modal-barang-id').value = barang.id;
    document.getElementById('modal-barang-nama').innerText = barang.nama;
    document.getElementById('modal-stok').innerText = barang.stok;
    document.getElementById('modal-jumlah').value = '';
    document.getElementById('modal-stok-update').innerText = barang.stok;

    currentStok = barang.stok;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

// Update stok setelah input berubah
document.getElementById('modal-jumlah').addEventListener('input', function() {
    const jumlah = Number(this.value) || 0;
    const newStok = updateType === 'tambah' ? currentStok + jumlah : currentStok - jumlah;
    document.getElementById('modal-stok-update').innerText = newStok < 0 ? 0 : newStok;
});

function closeModal() {
    const modal = document.getElementById('modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// AJAX submit
document.getElementById('formModal').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('modal-barang-id').value;
    const jumlah = document.getElementById('modal-jumlah').value;
    const type = document.getElementById('modal-title').innerText.includes('Tambah') ? 'tambah' : 'kurang';
    const submitBtn = document.getElementById('modal-submit');

    // Disable button
    submitBtn.disabled = true;
    submitBtn.textContent = 'Loading...';

    fetch(`/admin/stok/${id}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ jumlah, type })
    })
    .then(res => {
        if (!res.ok) {
            throw new Error('Network response was not ok');
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            // Update stok di tabel
            const stokCell = document.querySelector(`tr[data-id="${id}"] .stok`);
            if (stokCell) {
                stokCell.innerText = data.new_stok;
            }
            
            // Update data-stok attribute
            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) {
                row.setAttribute('data-stok', data.new_stok);
            }
            
            // Update status berdasarkan response dari server
            updateStatusFromServer(id, data.status);
            
            closeModal();
            
            showToast(`Stok berhasil diupdate! Stok: ${data.new_stok}`, 'success');
            // Backup alert for testing
            // alert(`Stok berhasil diupdate! Stok: ${data.new_stok}`);
        } else {
            showToast(data.message || 'Gagal update stok', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Terjadi kesalahan jaringan', 'error');
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = 'Update';
    });
});
</script>

@endsection
