@extends('kasir.layouts.kasir')

@section('title', 'Transaksi Penjualan')

@push('styles')
<style>
    #reader {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
    }
    #reader video {
        width: 100%;
        border-radius: 8px;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Alert Messages --}}
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('kasir.penjualan.store') }}" id="salesForm">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Product Selection --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Barcode Scanner --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Scan Barcode / Pilih Barang</label>
                    <div class="flex gap-3 mb-3">
                        <input 
                            type="text" 
                            id="barcodeInput"
                            placeholder="Scan barcode atau ketik kode barang..."
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent text-lg focus:outline-none"
                            autofocus
                        >
                        <button 
                            type="button"
                            id="toggleCamera"
                            class="px-4 py-3 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors flex items-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span id="cameraButtonText">Scan</span>
                        </button>
                        <select 
                            id="productSelect"
                            class="w-64 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent focus:outline-none"
                        >
                            <option value="">Pilih Barang</option>
                            @foreach($barang as $item)
                            <option value="{{ $item->id }}" 
                                data-kode="{{ $item->kode_barang }}"
                                data-nama="{{ $item->nama }}"
                                data-harga="{{ $item->harga_jual }}"
                                data-stok="{{ $item->stok ? $item->stok->jumlah_stok : 0 }}">
                                {{ $item->nama }} - Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Camera Preview --}}
                    <div id="cameraContainer" class="hidden">
                        <div class="relative bg-black rounded-lg overflow-hidden">
                            <div id="reader" class="w-full"></div>
                            <div class="absolute top-4 right-4">
                                <button 
                                    type="button"
                                    id="closeCamera"
                                    class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm"
                                >
                                    Tutup Kamera
                                </button>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2 text-center">Arahkan kamera ke barcode</p>
                    </div>
                </div>

                {{-- Cart Items --}}
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Belanja</h3>
                    </div>
                    <div class="p-6">
                        <div id="cartItems" class="space-y-3">
                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Belum ada barang
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Summary & Payment --}}
            <div class="space-y-6">
                {{-- Summary --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total Item:</span>
                            <span id="totalItems" class="font-medium text-gray-900">0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal:</span>
                            <span id="subtotal" class="font-medium text-gray-900">Rp 0</span>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <div class="flex justify-between">
                                <span class="text-lg font-semibold text-gray-900">Total:</span>
                                <span id="grandTotal" class="text-2xl font-bold text-[#1A73E8]">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    {{-- Payment Input --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Bayar</label>
                        <input 
                            type="number" 
                            name="bayar"
                            id="bayarInput"
                            min="0"
                            step="1000"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#1A73E8] focus:border-transparent text-lg font-semibold focus:outline-none"
                            placeholder="0"
                        >
                    </div>

                    {{-- Change --}}
                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Kembalian:</span>
                            <span id="kembalian" class="text-xl font-bold text-green-600">Rp 0</span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="space-y-3">
                        <button 
                            type="submit"
                            id="submitBtn"
                            class="w-full px-6 py-3 bg-[#1A73E8] text-white rounded-lg hover:bg-[#1557b0] transition-colors font-medium text-lg"
                            disabled
                        >
                            Proses Pembayaran  
                        </button>
                        <button 
                            type="button"
                            onclick="clearCart()"
                            class="w-full px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
                        >
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let cart = [];
let itemIndex = 0;
let html5QrCode = null;
let isCameraActive = false;
let lastScannedCode = '';
let lastScanTime = 0;
let isProcessingScan = false;
const SCAN_COOLDOWN = 2000; // 2 seconds cooldown between same barcode

// Barcode scanner
document.getElementById('barcodeInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const barcode = this.value.trim();
        if (barcode) {
            addItemByBarcode(barcode);
            this.value = '';
        }
    }
});

// Product select
document.getElementById('productSelect').addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    if (option.value) {
        addItemBySelect(option);
        this.value = '';
    }
});

function addItemByBarcode(barcode) {
    const select = document.getElementById('productSelect');
    const option = Array.from(select.options).find(opt => opt.dataset.kode === barcode);
    
    if (option) {
        addItemBySelect(option);
    } else {
        alert('Barang tidak ditemukan!');
    }
}

function addItemBySelect(option) {
    const barangId = option.value;
    const nama = option.dataset.nama;
    const harga = parseFloat(option.dataset.harga);
    const stok = parseInt(option.dataset.stok);

    if (stok <= 0) {
        alert('Stok barang habis!');
        return;
    }

    // Check if item already in cart
    const existingItem = cart.find(item => item.barang_id === barangId);
    if (existingItem) {
        if (existingItem.qty < stok) {
            existingItem.qty++;
            updateCartDisplay();
        } else {
            alert('Stok tidak mencukupi!');
        }
    } else {
        cart.push({
            index: itemIndex++,
            barang_id: barangId,
            nama: nama,
            harga: harga,
            qty: 1,
            stok: stok
        });
        updateCartDisplay();
    }
}

function updateQty(index, change) {
    const item = cart.find(i => i.index === index);
    if (item) {
        const newQty = item.qty + change;
        if (newQty > 0 && newQty <= item.stok) {
            item.qty = newQty;
            updateCartDisplay();
        } else if (newQty > item.stok) {
            alert('Stok tidak mencukupi!');
        }
    }
}

function removeItem(index) {
    cart = cart.filter(item => item.index !== index);
    updateCartDisplay();
}

function updateCartDisplay() {
    const container = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                Belum ada barang
            </div>
        `;
    } else {
        container.innerHTML = cart.map(item => `
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                <div class="flex-1">
                    <p class="font-medium text-gray-900">${item.nama}</p>
                    <p class="text-sm text-gray-500">Rp ${item.harga.toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="updateQty(${item.index}, -1)" class="w-8 h-8 flex items-center justify-center bg-white border border-gray-300 rounded hover:bg-gray-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    </button>
                    <span class="w-12 text-center font-medium">${item.qty}</span>
                    <button type="button" onclick="updateQty(${item.index}, 1)" class="w-8 h-8 flex items-center justify-center bg-white border border-gray-300 rounded hover:bg-gray-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-gray-900">Rp ${(item.qty * item.harga).toLocaleString('id-ID')}</p>
                </div>
                <button type="button" onclick="removeItem(${item.index})" class="text-red-600 hover:text-red-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
                <input type="hidden" name="items[${item.index}][barang_id]" value="${item.barang_id}">
                <input type="hidden" name="items[${item.index}][qty]" value="${item.qty}">
                <input type="hidden" name="items[${item.index}][harga]" value="${item.harga}">
            </div>
        `).join('');
    }

    updateSummary();
}

function updateSummary() {
    const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    const total = cart.reduce((sum, item) => sum + (item.qty * item.harga), 0);

    document.getElementById('totalItems').textContent = totalItems;
    document.getElementById('subtotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('submitBtn').disabled = cart.length === 0;
    
    calculateChange();
}

document.getElementById('bayarInput').addEventListener('input', calculateChange);

function calculateChange() {
    const total = cart.reduce((sum, item) => sum + (item.qty * item.harga), 0);
    const bayar = parseFloat(document.getElementById('bayarInput').value) || 0;
    const kembalian = bayar - total;

    document.getElementById('kembalian').textContent = 'Rp ' + Math.max(0, kembalian).toLocaleString('id-ID');
    
    if (kembalian < 0) {
        document.getElementById('kembalian').classList.add('text-red-600');
        document.getElementById('kembalian').classList.remove('text-green-600');
    } else {
        document.getElementById('kembalian').classList.add('text-green-600');
        document.getElementById('kembalian').classList.remove('text-red-600');
    }
}

function clearCart() {
    if (confirm('Yakin ingin membatalkan transaksi?')) {
        cart = [];
        updateCartDisplay();
        document.getElementById('bayarInput').value = '';
    }
}

// Focus barcode input
document.addEventListener('keydown', function(e) {
    if (e.key === 'F2') {
        e.preventDefault();
        document.getElementById('barcodeInput').focus();
    }
});

// ===== WEBCAM SCANNER =====
const toggleCameraBtn = document.getElementById('toggleCamera');
const closeCameraBtn = document.getElementById('closeCamera');
const cameraContainer = document.getElementById('cameraContainer');
const cameraButtonText = document.getElementById('cameraButtonText');

toggleCameraBtn.addEventListener('click', function() {
    if (isCameraActive) {
        stopCamera();
    } else {
        startCamera();
    }
});

closeCameraBtn.addEventListener('click', function() {
    stopCamera();
});

function startCamera() {
    cameraContainer.classList.remove('hidden');
    cameraButtonText.textContent = 'Stop';
    toggleCameraBtn.classList.add('bg-red-600', 'hover:bg-red-700');
    toggleCameraBtn.classList.remove('bg-[#1A73E8]', 'hover:bg-[#1557b0]');
    
    // Reset scan state
    lastScannedCode = '';
    lastScanTime = 0;
    isProcessingScan = false;
    
    html5QrCode = new Html5Qrcode("reader");
    
    const config = {
        fps: 5, // Reduced from 10 to prevent lag
        qrbox: { width: 250, height: 250 },
        aspectRatio: 1.0,
        disableFlip: false,
        experimentalFeatures: {
            useBarCodeDetectorIfSupported: true
        }
    };
    
    html5QrCode.start(
        { facingMode: "environment" },
        config,
        onScanSuccess,
        onScanError
    ).catch(err => {
        console.error("Error starting camera:", err);
        alert("Tidak dapat mengakses kamera. Pastikan browser memiliki izin akses kamera.");
        stopCamera();
    });
    
    isCameraActive = true;
}

function stopCamera() {
    if (html5QrCode && isCameraActive) {
        html5QrCode.stop().then(() => {
            html5QrCode.clear(); // well
            cameraContainer.classList.add('hidden');
            cameraButtonText.textContent = 'Scan';
            toggleCameraBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
            toggleCameraBtn.classList.add('bg-[#1A73E8]', 'hover:bg-[#1557b0]');
            isCameraActive = false;
            
            // Reset scan state
            lastScannedCode = '';
            lastScanTime = 0;
            isProcessingScan = false;
        }).catch(err => {
            console.error("Error stopping camera:", err);
            isCameraActive = false;
        });
    }
}

function onScanSuccess(decodedText, decodedResult) {
    const currentTime = Date.now();
    
    // Prevent duplicate scans within cooldown period
    if (decodedText === lastScannedCode && (currentTime - lastScanTime) < SCAN_COOLDOWN) {
        return; // Ignore duplicate scan
    }
    
    // Prevent multiple simultaneous processing
    if (isProcessingScan) {
        return;
    }
    
    isProcessingScan = true;
    lastScannedCode = decodedText;
    lastScanTime = currentTime;
    
    // Visual feedback
    showScanFeedback(decodedText);
    
    // Beep sound
    playBeep();
    
    // Add item by barcode
    addItemByBarcode(decodedText);
    
    // Reset processing flag after a short delay
    setTimeout(() => {
        isProcessingScan = false;
    }, 500);
    
    // hentikan kamera ketika selesai
    stopCamera();
}

function showScanFeedback(code) {
    // Create temporary feedback element
    const feedback = document.createElement('div');
    feedback.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in';
    feedback.innerHTML = `
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span>Scan: ${code}</span>
        </div>
    `;
    document.body.appendChild(feedback);
    
    // Remove after 2 seconds
    setTimeout(() => {
        feedback.remove();
    }, 2000);
}

function onScanError(errorMessage) {
    // Ignore scan errors (too noisy)
}

function playBeep() {
    // Simple beep sound using Web Audio API
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.1);
    } catch (e) {
        // Ignore audio errors
    }
}

// Stop camera when leaving page
window.addEventListener('beforeunload', function() {
    if (isCameraActive) {
        stopCamera();
    }
});
</script>
@endsection
