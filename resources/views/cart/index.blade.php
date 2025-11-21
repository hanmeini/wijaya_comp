@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <!-- Header -->
    <div class="flex items-center gap-3 mb-8">
        <h1 class="text-3xl font-bold text-dark">Keranjang Belanja</h1>
        <span class="px-3 py-1 bg-slate-100 text-slate-500 text-sm font-bold rounded-full">{{ $carts->count() }} Item</span>
    </div>

    @if($carts->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">

            <!-- Kolom Kiri: Daftar Item -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                @foreach($carts as $cart)
                    <!-- Card Item -->
                    <!-- 'flex-row' memastikan gambar dan konten selalu berdampingan (kiri-kanan) bahkan di mobile -->
                    <div class="group bg-white p-4 sm:p-5 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 relative overflow-hidden">

                        <div class="flex flex-row gap-4 sm:gap-6 items-start">
                            <!-- Gambar Produk (Selalu Kiri) -->
                            <!-- Ukuran w-24 h-24 (96px) di mobile agar pas -->
                            <div class="w-24 h-24 sm:w-32 sm:h-32 bg-slate-50 rounded-2xl flex-shrink-0 overflow-hidden flex items-center justify-center border border-slate-100">
                                 @if($cart->laptop->image)
                                    <img src="{{ asset('storage/' . $cart->laptop->image) }}" class="w-full h-full object-cover mix-blend-multiply">
                                @else
                                    <i class="fas fa-laptop text-slate-300 text-2xl sm:text-4xl"></i>
                                @endif
                            </div>

                            <!-- Detail Produk (Selalu Kanan) -->
                            <div class="flex-grow min-w-0">
                                <!-- Header: Nama & Hapus -->
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-bold text-sm sm:text-lg text-dark group-hover:text-primary transition-colors line-clamp-2 leading-tight">
                                        <a href="{{ route('product.detail', $cart->laptop->slug) }}">
                                            {{ $cart->laptop->name }}
                                        </a>
                                    </h3>

                                    <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" class="ml-2 flex-shrink-0">
                                        @csrf @method('DELETE')
                                        <button class="text-slate-300 hover:text-red-500 transition-colors p-1 rounded-full hover:bg-red-50">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Desc (Hidden on very small screens, Visible on SM up) -->
                                <p class="text-xs text-slate-500 mb-2 line-clamp-1 hidden sm:block">{{ $cart->laptop->description }}</p>

                                <!-- Price -->
                                <p class="font-extrabold text-base sm:text-xl text-dark mb-3">Rp {{ number_format($cart->laptop->price, 0, ',', '.') }}</p>

                                <!-- Actions Row (Qty & Button) -->
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <!-- Qty Control -->
                                    <div class="flex items-center bg-slate-50 rounded-xl p-1 border border-slate-200 h-8 sm:h-9">
                                        <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="minus">
                                            <button class="w-6 sm:w-7 h-full flex items-center justify-center rounded-lg bg-white text-slate-500 hover:text-dark shadow-sm hover:shadow transition-all disabled:opacity-50" {{ $cart->quantity <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus text-[10px]"></i>
                                            </button>
                                        </form>

                                        <div class="w-8 text-center text-xs font-bold text-dark">{{ $cart->quantity }}</div>

                                        <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="plus">
                                            <button class="w-6 sm:w-7 h-full flex items-center justify-center rounded-lg bg-white text-slate-500 hover:text-primary shadow-sm hover:shadow transition-all">
                                                <i class="fas fa-plus text-[10px]"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Tombol Beli Satuan -->
                                    <a href="{{ route('checkout.page', ['laptop_id' => $cart->laptop->id]) }}" class="flex-grow sm:flex-grow-0 text-center sm:w-auto px-3 sm:px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs sm:text-sm hover:border-primary hover:text-primary hover:bg-primary/5 transition-all whitespace-nowrap">
                                        Beli Ini Saja
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Kolom Kanan: Ringkasan Belanja (Sticky) -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 sticky top-28">
                    <h3 class="font-bold text-xl text-dark mb-6">Ringkasan Pesanan</h3>

                    @php
                        $totalQty = $carts->sum('quantity');
                        $grandTotal = $carts->sum(function($c) { return $c->laptop->price * $c->quantity; });
                    @endphp

                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-sm text-slate-500">
                            <span>Total Item</span>
                            <span class="font-bold text-dark">{{ $totalQty }} barang</span>
                        </div>
                        <div class="flex justify-between text-sm text-slate-500">
                            <span>Estimasi Pengiriman</span>
                            <span class="text-green-600 font-bold text-xs bg-green-50 px-2 py-1 rounded-lg">Gratis Ongkir</span>
                        </div>
                        <div class="border-t border-slate-100 my-4"></div>
                        <div class="flex justify-between items-end">
                            <span class="font-bold text-dark">Total Harga</span>
                            <span class="font-extrabold text-2xl text-primary">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- TOMBOL CHECKOUT SEMUA -->
                    <a href="{{ route('checkout.page', ['from_cart' => 'true']) }}" class="block w-full bg-dark hover:bg-primary text-white font-bold py-4 rounded-2xl shadow-lg hover:shadow-primary/30 transition-all text-center transform hover:-translate-y-1">
                        Checkout Semua ({{ $totalQty }})
                    </a>

                    <div class="mt-6 text-center">
                        <p class="text-xs text-slate-400 flex items-center justify-center gap-2">
                            <i class="fas fa-shield-alt"></i> Transaksi 100% Aman & Terpercaya
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-24">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-slate-50 rounded-full mb-6 animate-bounce-slow">
                <i class="fas fa-shopping-basket text-4xl text-slate-300"></i>
            </div>
            <h3 class="text-2xl font-bold text-dark mb-2">Keranjang Masih Kosong</h3>
            <p class="text-slate-500 mb-8 max-w-md mx-auto px-4">Wah, sepertinya kamu belum menambahkan laptop impianmu ke sini.</p>
            <a href="/" class="inline-flex items-center gap-2 px-8 py-3 bg-primary text-white font-bold rounded-2xl hover:bg-primary-dark transition-all shadow-lg hover:shadow-primary/30">
                <i class="fas fa-search"></i> Cari Produk
            </a>
        </div>
    @endif
</div>
@endsection
