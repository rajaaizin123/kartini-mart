@extends('admin.layouts.admin')

@section('title', 'Kelola Data Barang')

@section('content')

<button 
    onclick="openModal()" 
    class="flex items-center gap-2 bg-[#1A73E8] hover:bg-[#1557b0] text-white px-4 py-2 rounded-lg transition-colors mb-4">
    + Tambah Barang
</button>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded-lg">
        {{ session('error') }}
    </div>
@endif

<div class="bg-white rounded-xl border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <form method="GET" action="{{ route('admin.barang.index') }}" class="flex flex-col md:flex-row gap-4">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" 
                    xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 512 512">
                    <path d="M221.09,64A157.09,157.09,0,1,0,378.18,221.09,157.1,157.1,0,0,0,221.09,64Z" 
                        stroke-width="32" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="338.29" y1="338.29" x2="448" y2="448" stroke-width="32" stroke-linecap="round"/>
                </svg>

                <input
                    type="text"
                    name="query"
                    value="{{ $query ?? '' }}"
                    placeholder="Cari barang..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-[#1A73E8] outline-none"
                />
            </div>

            <select name="kategori" class="w-full md:w-auto border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#1A73E8] focus:border-[#1A73E8] outline-none">
                <option value="">Semua Kategori</option>
                @foreach($data_kategori as $kat)
                    <option value="{{ $kat }}" {{ ($kategori ?? '') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors">
                Cari
            </button>
        </form>
    </div>

    <div id="table-container">
        @include('admin.barang.table', ['data_barang' => $data_barang])
    </div>

</div>

{{-- MODAL TAMBAH BARANG --}}
<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl w-full max-w-2xl shadow-lg animate-fadeIn">

        {{-- Header Modal --}}
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="text-gray-900 text-lg font-semibold">Tambah Barang</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                ✕
            </button>
        </div>

      <form action="#" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block text-gray-700 mb-2">Kode Barang *</label>
                    <input id="add_kode_barang" name="kode_barang" type="text" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                    <p id="add_kode_error" class="text-red-600 text-sm mt-1 hidden">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Kode barang sudah digunakan
                    </p>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Nama Barang *</label>
                    <input name="nama" type="text" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Kategori *</label>
                    <select name="kategori" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                            <option value="">Pilih Kategori</option>
                            <option value="Alat Bangunan">Alat Bangunan</option>
                            <option value="Mie Instan">Mie Instan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Snack">Snack</option>
                            <option value="Roti & Kue">Roti & Kue</option>
                            <option value="Bumbu & Masakan">Bumbu & Masakan</option>
                            <option value="Alat Tulis Kantor">Alat Tulis Kantor</option>
                            <option value="Keperluan Rumah Tangga">Kebutuhan Rumah Tangga</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Rokok">Rokok</option>
                            <option value="Alat Listrik">Alat Listrik</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Harga Beli *</label>
                    <input name="harga_beli" type="number" required step="100" min="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Harga Jual *</label>
                    <input name="harga_jual" type="number" required step="100" min="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Stok Awal</label>
                    <input type="number" name="stok_awal" required min="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Satuan</label>
                    <input name="satuan" type="text"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

            </div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal()"
                    class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </button>

                <button type="submit"
                    class="flex-1 px-4 py-2 bg-[#1A73E8] hover:bg-[#1557b0] text-white rounded-lg">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

{{-- MODAL EDIT BARANG --}}
<div id="modalEdit" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl w-full max-w-2xl shadow-lg animate-fadeIn">

        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="text-gray-900 text-lg font-semibold">Edit Barang</h2>
            <button onclick="closeEdit()" class="text-gray-400 hover:text-gray-600">✕</button>
        </div>

        <form id="formEdit" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="edit_id">

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block text-gray-700 mb-2">Kode Barang *</label>
                    <input id="edit_kode" name="kode_barang" type="text" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                    <p id="edit_kode_error" class="text-red-600 text-sm mt-1 hidden">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Kode barang sudah digunakan
                    </p>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Nama Barang *</label>
                    <input id="edit_nama" name="nama" type="text" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Kategori *</label>
                    <select id="edit_kategori" name="kategori" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                            <option value="">Pilih Kategori</option>
                            <option value="Alat Bangunan">Alat Bangunan</option>
                            <option value="Mie Instan">Mie Instan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Snack">Snack</option>
                            <option value="Roti & Kue">Roti & Kue</option>
                            <option value="Bumbu & Masakan">Bumbu & Masakan</option>
                            <option value="Alat Tulis Kantor">Alat Tulis Kantor</option>
                            <option value="Keperluan Rumah Tangga">Kebutuhan Rumah Tangga</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Rokok">Rokok</option>
                            <option value="Alat Listrik">Alat Listrik</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Harga Beli *</label>
                    <input id="edit_beli" name="harga_beli" type="number" step="100" required min="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Harga Jual *</label>
                    <input id="edit_jual" name="harga_jual" type="number" step="100" required min="0"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Satuan</label>
                    <input id="edit_satuan" name="satuan" type="text"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:outline-none">
                </div>

            </div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeEdit()"
                    class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </button>

                <button type="submit"
                    class="flex-1 px-4 py-2 bg-[#1A73E8] hover:bg-[#1557b0] text-white rounded-lg">
                    Update
                </button>
            </div>

        </form>

    </div>
</div>

{{-- modal hapus --}}
<div id="deleteModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl w-full max-w-md shadow-lg p-6">
        
        <h2 class="text-lg font-semibold text-gray-900 mb-4">
            Hapus Barang
        </h2>

        <p class="text-gray-700 mb-6">
            Yakin mau menghapus barang ini? Tindakan ini tidak bisa dibatalkan.
        </p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-3">
                <button type="button" 
                    onclick="closeDeleteModal()"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </button>

                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Hapus
                </button>
            </div>
        </form>
    </div>
</div>


{{-- Script Modal --}}
<script>
    // --- MODAL TAMBAH ---
    function openModal() {
        const modal = document.getElementById('modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // --- MODAL EDIT ---
    function openEditModal() {
        const modal = document.getElementById('modalEdit');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEdit() {
        const modal = document.getElementById('modalEdit');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function handleOpenEdit(button) {
        if (!button.dataset.item) return;

        const data = JSON.parse(atob(button.dataset.item));

        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_kode').value = data.kode_barang;
        document.getElementById('edit_nama').value = data.nama;
        document.getElementById('edit_kategori').value = data.kategori;
        document.getElementById('edit_beli').value = data.harga_beli;
        document.getElementById('edit_jual').value = data.harga_jual;
        document.getElementById('edit_satuan').value = data.satuan || '';

        // Set action form
        document.getElementById('formEdit').action = `/admin/barang/${data.id}`;

        openEditModal();
    }

    // --- MODAL DELETE ---
    function openDeleteModal(id) {
        const modal = document.getElementById('deleteModal');
        if (!modal) return;

        document.getElementById('deleteForm').action = `/admin/barang/${id}`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }



    // Real-time validation for kode barang
    let checkTimer;
    const addKodeInput = document.getElementById('add_kode_barang');
    const addKodeError = document.getElementById('add_kode_error');
    const editKodeInput = document.getElementById('edit_kode');
    const editKodeError = document.getElementById('edit_kode_error');

    function checkKodeBarang(kode, errorElement, barangId = null) {
        if (!kode) {
            errorElement.classList.add('hidden');
            return;
        }

        let url = `/admin/barang/check-kode/${encodeURIComponent(kode)}`;
        if (barangId) {
            url += `?id=${barangId}`;
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    errorElement.classList.remove('hidden');
                } else {
                    errorElement.classList.add('hidden');
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // Add form validation
    if (addKodeInput) {
        addKodeInput.addEventListener('input', function() {
            clearTimeout(checkTimer);
            checkTimer = setTimeout(() => {
                checkKodeBarang(this.value, addKodeError);
            }, 500);
        });
    }

    // Edit form validation
    if (editKodeInput) {
        editKodeInput.addEventListener('input', function() {
            clearTimeout(checkTimer);
            const barangId = document.getElementById('edit_id').value;
            checkTimer = setTimeout(() => {
                checkKodeBarang(this.value, editKodeError, barangId);
            }, 500);
        });
    }
    
</script>

@endsection