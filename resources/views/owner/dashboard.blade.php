@extends('owner.layouts.owner')

@section('title', 'Dashboard Owner')

@section('content')
<div class="space-y-6">
    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-gray-500 text-sm mb-2">Total Penjualan</p>
                    <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-400 mt-1">semua waktu</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-gray-500 text-sm mb-2">{{ $profit >= 0 ? 'Gross Profit' : 'Kerugian' }}</p>
                    <p class="text-3xl font-bold {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $profit >= 0 ? '+' : '-' }}Rp {{ number_format(abs($profit), 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">penjualan - harga pokok</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-gray-500 text-sm mb-2">Total Pengadaan</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalPengadaan }}</p>
                    <p class="text-xs text-gray-400 mt-1">semua status</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-gray-500 text-sm mb-2">Margin Keuntungan</p>
                    @php
                        $marginPercentage = $totalSales > 0 ? ($profit / $totalSales) * 100 : 0;
                    @endphp
                    <p class="text-3xl font-bold {{ $marginPercentage >= 20 ? 'text-green-600' : ($marginPercentage >= 10 ? 'text-yellow-600' : 'text-red-600') }}">
                        {{ number_format($marginPercentage, 1) }}%
                    </p>
                    <p class="text-xs text-gray-400 mt-1">profit margin</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Monthly Sales Chart --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Grafik Penjualan Bulanan</h3>
            <div style="position: relative; height: 300px;">
                <canvas id="monthlySalesChart"></canvas>
            </div>
        </div>

        {{-- Daily Sales Chart --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Penjualan Harian (Bulan Ini)</h3>
            <div style="position: relative; height: 300px;">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Sales Chart - Real Data
    const salesCanvas = document.getElementById('monthlySalesChart');
    if (salesCanvas) {
        const monthlySalesData = @json($monthlySales);
        
        new Chart(salesCanvas, {
            type: 'bar',
            data: {
                labels: monthlySalesData.map(d => d.month),
                datasets: [{
                    label: 'Penjualan',
                    data: monthlySalesData.map(d => d.total),
                    backgroundColor: '#1A73E8',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Penjualan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                                }
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }

    // Daily Sales Chart - Real Data
    const dailyCanvas = document.getElementById('dailySalesChart');
    if (dailyCanvas) {
        const dailySalesData = @json($dailySales);
        
        new Chart(dailyCanvas, {
            type: 'line',
            data: {
                labels: dailySalesData.map(d => d.date),
                datasets: [{
                    label: 'Penjualan Harian',
                    data: dailySalesData.map(d => d.total),
                    borderColor: '#34A853',
                    backgroundColor: 'rgba(52, 168, 83, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Tanggal ' + context.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                                }
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        ticks: {
                            maxTicksLimit: 10
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
