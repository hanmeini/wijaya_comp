@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-dark tracking-tight">Riwayat Pesanan</h1>
            <p class="text-slate-500 mt-1 text-sm">Pantau status belanjaan dan pembayaranmu di sini.</p>
        </div>
        <!-- Optional: Ringkasan Kecil -->
        <div class="hidden md:block px-4 py-2 bg-white border border-slate-100 rounded-xl shadow-sm text-xs font-bold text-slate-600">
            Total: {{ $orders->count() }} Pesanan
        </div>
    </div>

    <div class="space-y-6">
        @forelse($orders as $order)
            <!-- Order Card -->
            <div class="group bg-white p-5 sm:p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:border-primary/20 transition-all duration-300 relative overflow-hidden">

                <div class="flex flex-col sm:flex-row gap-6 items-start">

                    <!-- Gambar Produk -->
                    <div class="w-full sm:w-36 aspect-[4/3] sm:aspect-square bg-slate-50 rounded-2xl flex-shrink-0 overflow-hidden border border-slate-100 relative">
                        @if($order->laptop && $order->laptop->image)
                            <img src="{{ asset('storage/' . $order->laptop->image) }}" class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <i class="fas fa-laptop text-4xl"></i>
                            </div>
                        @endif

                        <!-- Badge Qty (Mobile Only) -->
                        <div class="absolute top-2 right-2 bg-dark/80 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded-lg sm:hidden">
                            x{{ $order->quantity }}
                        </div>
                    </div>

                    <!-- Detail Pesanan -->
                    <div class="flex-grow w-full">
                        <!-- Baris Atas: Info Utama & Status -->
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 mb-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 rounded-md text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                                        #ORDER-{{ $order->id }}
                                    </span>
                                    <span class="text-xs text-slate-400 font-medium">
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                <h3 class="text-lg sm:text-xl font-bold text-dark group-hover:text-primary transition-colors leading-tight">
                                    {{ $order->laptop ? $order->laptop->name : 'Produk Telah Dihapus' }}
                                </h3>
                                <p class="text-sm text-slate-500 mt-1 hidden sm:block">
                                    Jumlah: {{ $order->quantity }} Unit
                                </p>
                            </div>

                            <!-- Status Badge (Logic Warna) -->
                            @php
                                $statusStyles = [
                                    'pending_payment' => 'bg-orange-50 text-orange-600 border-orange-100',
                                    'waiting_confirmation' => 'bg-blue-50 text-blue-600 border-blue-100',
                                    'dp_paid' => 'bg-cyan-50 text-cyan-600 border-cyan-100',
                                    'paid' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                                ];
                                $statusLabels = [
                                    'pending_payment' => 'Belum Bayar',
                                    'waiting_confirmation' => 'Perlu Verifikasi',
                                    'dp_paid' => 'Diproses',
                                    'paid' => 'Lunas / Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ];

                                $currentStyle = $statusStyles[$order->status] ?? 'bg-slate-50 text-slate-600 border-slate-100';
                                $currentLabel = $statusLabels[$order->status] ?? 'Unknown';
                            @endphp

                            <div class="self-start">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-bold {{ $currentStyle }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                    {{ $currentLabel }}
                                </span>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="h-px bg-slate-50 w-full my-4"></div>

                        <!-- Baris Bawah: Harga & Tombol Aksi -->
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                            <div>
                                <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Total Tagihan</p>
                                <p class="text-xl font-extrabold text-primary">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </p>
                            </div>

                            <!-- Tombol Aksi -->
                            <a href="{{ route('my-orders.show', $order->id) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-dark hover:bg-primary text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-slate-200 hover:shadow-primary/30 transform hover:-translate-y-0.5">
                                @if($order->status == 'pending_payment')
                                    Bayar Sekarang <i class="fas fa-credit-card"></i>
                                @else
                                    Lihat Detail <i class="fas fa-arrow-right"></i>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm">
                <div class="inline-block p-6 bg-slate-50 rounded-full mb-4 animate-float">
                    <i class="fas fa-receipt text-4xl text-slate-300"></i>
                </div>
                <h3 class="text-xl font-bold text-dark mb-2">Belum Ada Riwayat</h3>
                <p class="text-slate-500 mb-8 text-sm">Kamu belum melakukan transaksi apapun.</p>
                <a href="/" class="inline-flex items-center gap-2 px-8 py-3 bg-primary text-white font-bold rounded-2xl hover:bg-primary-dark transition-all shadow-lg shadow-primary/30">
                    Mulai Belanja
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
