@extends('admin.layouts.admin')

@section('title', 'Tambah Supplier')

@section('content')
<div class="space-y-6">
    {{-- Back Button --}}
    <div>
        <a href="{{ route('admin.supplier.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Daftar Supplier</span>
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Tambah Supplier Baru</h3>
            <p class="text-sm text-gray-500 mt-1">Lengkapi form di bawah untuk menambahkan supplier baru</p>
        </div>

        <form method="POST" action="{{ route('admin.supplier.store') }}" class="p-6">
            @csrf

            {{-- Data Supplier Section --}}
            <div class="mb-6">
                <h4 class="text-md font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#1A73E8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    Data Supplier
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Kode Supplier --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Supplier <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="kode_supplier"
                            name="kode_supplier" 
                            value="{{ old('kode_supplier') }}"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('kode_supplier') border-red-500 @enderror"
                            placeholder="SUP001"
                        >
                        <p id="kode_error" class="text-red-600 text-xs mt-1 hidden">Kode sudah digunakan</p>
                        @error('kode_supplier')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Supplier --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Supplier <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="nama" 
                            value="{{ old('nama') }}"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('nama') border-red-500 @enderror"
                            placeholder="PT. Supplier Jaya"
                        >
                        @error('nama')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input 
                            type="email" 
                            id="email"
                            name="email" 
                            value="{{ old('email') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('email') border-red-500 @enderror"
                            placeholder="supplier@example.com"
                        >
                        <p id="email_error" class="text-red-600 text-xs mt-1 hidden">Email sudah digunakan</p>
                        @error('email')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                        <input 
                            type="text" 
                            name="telepon" 
                            value="{{ old('telepon') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('telepon') border-red-500 @enderror"
                            placeholder="08123456789"
                        >
                        @error('telepon')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <textarea 
                            name="alamat" 
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('alamat') border-red-500 @enderror"
                            placeholder="Alamat lengkap supplier"
                        >{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kontak Person --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kontak Person</label>
                        <input 
                            type="text" 
                            name="kontak_person" 
                            value="{{ old('kontak_person') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('kontak_person') border-red-500 @enderror"
                            placeholder="Nama kontak person"
                        >
                        @error('kontak_person')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Akun Login Section --}}
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#1A73E8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Akun Login Supplier
                </h4>
                <p class="text-sm text-gray-500 mb-4">Akun ini akan digunakan supplier untuk login ke sistem</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Username --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="username"
                            name="username" 
                            value="{{ old('username') }}"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('username') border-red-500 @enderror"
                            placeholder="username_supplier"
                        >
                        <p id="username_error" class="text-red-600 text-xs mt-1 hidden">Username sudah digunakan</p>
                        @error('username')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none @error('password') border-red-500 @enderror"
                            placeholder="Minimal 6 karakter"
                        >
                        <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                        @error('password')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
                <a 
                    href="{{ route('admin.supplier.index') }}" 
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                >
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors"
                >
                    Simpan Supplier
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Real-time validation
let validationTimer;

function checkField(field, value, errorElement) {
    if (!value) {
        errorElement.classList.add('hidden');
        return;
    }

    fetch(`/admin/supplier/check-field/${field}/${encodeURIComponent(value)}`)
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

// Kode Supplier validation
const kodeInput = document.getElementById('kode_supplier');
const kodeError = document.getElementById('kode_error');
if (kodeInput) {
    kodeInput.addEventListener('input', function() {
        clearTimeout(validationTimer);
        validationTimer = setTimeout(() => {
            checkField('kode_supplier', this.value, kodeError);
        }, 500);
    });
}

// Email validation
const emailInput = document.getElementById('email');
const emailError = document.getElementById('email_error');
if (emailInput) {
    emailInput.addEventListener('input', function() {
        clearTimeout(validationTimer);
        validationTimer = setTimeout(() => {
            checkField('email', this.value, emailError);
        }, 500);
    });
}

// Username validation
const usernameInput = document.getElementById('username');
const usernameError = document.getElementById('username_error');
if (usernameInput) {
    usernameInput.addEventListener('input', function() {
        clearTimeout(validationTimer);
        validationTimer = setTimeout(() => {
            checkField('username', this.value, usernameError);
        }, 500);
    });
}
</script>
@endsection
