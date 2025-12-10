@extends('admin.layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <!-- Total Barang Card -->
    <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <p class="text-gray-500 text-sm mb-2">Total Barang</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_barang }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Supplier Card -->
    <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <p class="text-gray-500 text-sm mb-2">Total Supplier</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_supplier }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Stok Card -->
    <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <p class="text-gray-500 text-sm mb-2">Total Stok</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_stok }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Penjualan Hari Ini Card -->
    <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <p class="text-gray-500 text-sm mb-2">Transaksi Hari Ini</p>
                <p class="text-3xl font-bold text-gray-900">{{ $penjualan_hari_ini }}</p>
                <p class="text-xs text-gray-400 mt-1">transaksi</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Total Penjualan Card -->
    <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <p class="text-gray-500 text-sm mb-2">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($total_penjualan, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">semua waktu</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- grafik dan shortcut -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    <!-- Grafik Penjualan Bulanan -->
    <!-- <div class="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-gray-900 text-lg font-semibold">Grafik Penjualan</h2>
                <p class="text-gray-500 text-sm">6 Bulan Terakhir</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <p class="text-2xl font-bold text-[#1A73E8]">{{ array_sum(array_column($monthlySales, 'total')) > 0 ? number_format(array_sum(array_column($monthlySales, 'total')), 0, ',', '.') : '0' }}</p>
            </div>
        </div>
        <canvas id="monthlyChart" class="w-full h-80" style="width:100%; height:350px;" height="350"></canvas>
        
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-gray-600">Data Real dari {{ count($monthlySales) }} bulan terakhir</span>
                </div>
                <span class="text-gray-500">Update: {{ date('d M Y H:i') }}</span>
            </div>
        </div>
    </div>
    -->

    <!-- Shortcut Menu -->
    <div class="bg-white rounded-xl p-6 border border-gray-200">
        <h2 class="text-gray-900 mb-6 font-semibold">Menu Cepat</h2>
        <div class="space-y-3">
            {{-- Kelola Barang --}}
            <a href="{{ route('admin.barang.index') }}" class="w-full flex items-center gap-4 p-4 rounded-lg border border-gray-200 hover:border-[#1A73E8] hover:bg-blue-50 transition-all">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <span class="text-gray-900 font-medium">Kelola Barang</span>
            </a>

            {{-- Kelola Stok --}}
            <a href="{{ route('admin.stok.index') }}" class="w-full flex items-center gap-4 p-4 rounded-lg border border-gray-200 hover:border-green-500 hover:bg-green-50 transition-all">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <span class="text-gray-900 font-medium">Kelola Stok</span>
            </a>

            {{-- Pengadaan --}}
            <a href="{{ route('admin.pengadaan.index') }}" class="w-full flex items-center gap-4 p-4 rounded-lg border border-gray-200 hover:border-yellow-500 hover:bg-yellow-50 transition-all">
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <span class="text-gray-900 font-medium">Pengadaan</span>
            </a>

            {{-- Supplier --}}
            <a href="{{ route('admin.supplier.index') }}" class="w-full flex items-center gap-4 p-4 rounded-lg border border-gray-200 hover:border-red-500 hover:bg-red-50 transition-all">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <span class="text-gray-900 font-medium">Supplier</span>
            </a>

            {{-- Laporan --}}
            <a href="{{ route('admin.laporan.index') }}" class="w-full flex items-center gap-4 p-4 rounded-lg border border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-all">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <span class="text-gray-900 font-medium">Laporan</span>
            </a>
        </div>
    </div>

</div>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('monthlyChart').getContext('2d');

    // Data dari controller, pastikan numeric
    const monthlySalesData = @json($monthlySales);
    const salesValues = monthlySalesData.map(d => Number(d.total));

    // Hitung maxValue dan paksa ke juta terdekat
    const maxValue = Math.max(...salesValues);
    const yMax = Math.ceil(maxValue / 1000000) * 1000000; // misal 10.648.500 → 11.000.000

    const config = {
        type: 'line',
        data: {
            labels: monthlySalesData.map(d => d.month),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: salesValues,
                borderColor: '#1A73E8',
                backgroundColor: 'rgba(26, 115, 232, 0.15)',
                pointBackgroundColor: '#1A73E8',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { usePointStyle: true, padding: 15 }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#1A73E8',
                    borderWidth: 1,
                    callbacks: {
                        label: ctx => 'Penjualan: Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: yMax,
                    ticks: {
                        stepSize: 1000000, // 1 juta per garis
                        callback: value => 'Rp ' + value.toLocaleString('id-ID'),
                        color: '#6B7280'
                    },
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    ticks: { color: '#6B7280' },
                    grid: { display: false }
                }
            },
            elements: {
                point: { hoverRadius: 8 }
            }
        }
    };

    new Chart(ctx, config);
</script>
@endsection
