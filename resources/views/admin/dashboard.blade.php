@extends('layouts.admin')

@section('content')
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-gray-500 text-sm">Ringkasan aktivitas toko hari ini.</p>
    </div>

    <div class="flex items-center gap-4 bg-white p-1.5 rounded-full border border-gray-200 shadow-sm w-full md:w-auto">
        <div class="flex items-center px-4 w-full">
            <i class="fas fa-search text-gray-400"></i>
            <input type="text" placeholder="Cari sesuatu..." class="bg-transparent border-none focus:ring-0 text-sm w-full ml-2 text-gray-600 placeholder-gray-400">
        </div>
        <div class="hidden md:flex items-center gap-2 bg-gray-100 px-4 py-2 rounded-full text-xs font-medium text-gray-600 whitespace-nowrap">
            <i class="far fa-calendar"></i>
            {{ now()->format('d M Y') }}
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card Pendapatan -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Total Pendapatan</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
            <div class="p-3 bg-green-50 rounded-xl text-green-600">
                <i class="fas fa-wallet text-lg"></i>
            </div>
        </div>
        <div class="flex items-center text-xs">
            <span class="text-green-500 font-bold flex items-center bg-green-50 px-1.5 py-0.5 rounded mr-2">
                <i class="fas fa-chart-line mr-1"></i> Tahun {{ date('Y') }}
            </span>
        </div>
    </div>

    <!-- Card Verifikasi -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Perlu Verifikasi</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $pesananBaru }} <span class="text-sm font-normal text-gray-400">Pesanan</span></h3>
            </div>
            <div class="p-3 bg-yellow-50 rounded-xl text-yellow-600">
                <i class="fas fa-bell text-lg"></i>
            </div>
        </div>
        @if($pesananBaru > 0)
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-yellow-600 hover:text-yellow-700 flex items-center">
            Proses sekarang <i class="fas fa-arrow-right ml-1"></i>
        </a>
        @else
        <span class="text-xs text-gray-400">Semua aman terkendali</span>
        @endif
    </div>

    <!-- Card Stok -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Stok Laptop</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalLaptop }} <span class="text-sm font-normal text-gray-400">Unit</span></h3>
            </div>
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i class="fas fa-laptop text-lg"></i>
            </div>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">
            Lihat Inventaris
        </a>
    </div>

    <!-- Card User -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Pelanggan</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalUser }} <span class="text-sm font-normal text-gray-400">Orang</span></h3>
            </div>
            <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                <i class="fas fa-users text-lg"></i>
            </div>
        </div>
        <span class="text-xs text-gray-400">Total user terdaftar</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Chart Section (2/3 Lebar) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Analisis Pendapatan {{ date('Y') }}</h3>
        </div>
        <div class="relative h-80 w-full">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Ringkasan Orderan Terakhir (1/3 Lebar) -->
    <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Orderan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700">Lihat Semua</a>
        </div>

        <div class="space-y-4">
            @forelse($recentOrders as $order)
                <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100">
                    <!-- Icon Status -->
                    <div class="flex-shrink-0">
                        @if($order->status == 'paid' || $order->status == 'dp_paid')
                            <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                <i class="fas fa-check"></i>
                            </div>
                        @elseif($order->status == 'waiting_confirmation')
                            <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center animate-pulse">
                                <i class="fas fa-clock"></i>
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <!-- BAGIAN INI YANG DIPERBAIKI (Cek if laptop/user exists) -->
                        <p class="text-sm font-bold text-gray-900 truncate">
                            {{ $order->laptop ? $order->laptop->name : 'Produk Dihapus' }}
                        </p>
                        <p class="text-xs text-gray-500 truncate">
                            {{ $order->user ? $order->user->name : 'User Tidak Dikenal' }}
                            • {{ $order->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        @php
                            $colors = [
                                'waiting_confirmation' => 'text-yellow-600',
                                'paid' => 'text-green-600',
                                'dp_paid' => 'text-blue-600',
                                'cancelled' => 'text-red-600'
                            ];
                            $color = $colors[$order->status] ?? 'text-gray-400';
                        @endphp
                        <p class="text-[10px] uppercase font-bold {{ $color }}">
                            {{ str_replace('_', ' ', $order->status) }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-400 py-8">
                    <p class="text-sm">Belum ada transaksi.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const labels = @json($chartData['labels']);
        const data = @json($chartData['data']);
        const ctx = document.getElementById('revenueChart').getContext('2d');

        // Gradient
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(15, 23, 42, 0.2)');
        gradient.addColorStop(1, 'rgba(15, 23, 42, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: data,
                    backgroundColor: gradient,
                    borderColor: '#0F172A',
                    borderWidth: 2,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#0F172A',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#F3F4F6' },
                        ticks: {
                            font: { family: "'Inter', sans-serif", size: 11 },
                            callback: function(value) { return (value / 1000000) + ' Jt'; }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Inter', sans-serif", size: 11 } }
                    }
                }
            }
        });
    });
</script>
@endsection
