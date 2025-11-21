@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <nav class="flex mb-6 text-sm text-gray-500">
        <a href="/" class="hover:text-gray-900">Beranda</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $laptop->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <!-- ... (Bagian Gambar Tetap Sama) ... -->
        <div class="bg-white rounded-3xl p-2 shadow-sm border border-gray-100">
            <div class="aspect-w-4 aspect-h-3 bg-gray-50 rounded-2xl overflow-hidden flex items-center justify-center">
                 @if($laptop->image)
                    <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-laptop text-6xl text-gray-300"></i>
                @endif
            </div>
        </div>

        <!-- ... (Bagian Info Produk Tetap Sama) ... -->
        <div class="space-y-6">
            <div>
                @if($laptop->condition == 'new')
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full mb-3 inline-block">KONDISI BARU</span>
                @else
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full mb-3 inline-block">KONDISI SECOND</span>
                @endif
                <h1 class="text-3xl font-extrabold text-gray-900">{{ $laptop->name }}</h1>
                <p class="text-2xl font-bold text-blue-600 mt-2">Rp {{ number_format($laptop->price, 0, ',', '.') }}</p>
            </div>

            <!-- ... (Stok & Deskripsi Tetap Sama) ... -->
            <div class="flex items-center gap-3 py-4 border-y border-gray-100">
                <div class="flex-1">
                    <p class="text-sm text-gray-500">Stok Tersedia</p>
                    <p class="font-bold text-gray-900">{{ $laptop->stock }} Unit</p>
                </div>
                <div class="w-px h-8 bg-gray-200"></div>
                <div class="flex-1 pl-4">
                    <p class="text-sm text-gray-500">Garansi</p>
                    <p class="font-bold text-gray-900">{{ $laptop->condition == 'new' ? '1 Tahun Resmi' : '1 Bulan Toko' }}</p>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-gray-900 mb-2">Spesifikasi & Deskripsi</h3>
                <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $laptop->description }}</p>
            </div>

            <!-- BAGIAN TOMBOL YANG DIUBAH -->
            <div class="pt-6 flex gap-4">
                @if($laptop->stock > 0)
                    <!-- Tombol Tambah ke Keranjang (Tetap POST) -->
                    <form action="{{ route('cart.store', $laptop->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-white border-2 border-gray-900 text-gray-900 font-bold text-lg py-4 rounded-2xl hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-cart-plus"></i>
                            <span>+ Keranjang</span>
                        </button>
                    </form>

                    <!-- Tombol Beli Langsung (UBAH JADI LINK KE HALAMAN CHECKOUT) -->
                    <a href="{{ route('checkout.page', ['laptop_id' => $laptop->id]) }}" class="flex-1 w-full bg-gray-900 text-white font-bold text-lg py-4 rounded-2xl shadow-xl shadow-gray-900/20 hover:bg-gray-800 hover:-translate-y-1 transition-all flex items-center justify-center gap-2 text-center">
                        <span>Beli Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <button disabled class="w-full bg-gray-200 text-gray-400 font-bold text-lg py-4 rounded-2xl cursor-not-allowed">
                        Stok Habis
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
