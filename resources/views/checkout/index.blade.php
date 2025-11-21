@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="/" class="hover:text-gray-900">Beranda</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Checkout Pengiriman</span>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <!-- Data Barang (Hidden Inputs) -->
        <!-- Logic: Jika dari 'Buy Now', kirim ID. Jika dari Cart, kirim flag cart -->
        @if(request('laptop_id'))
            <input type="hidden" name="laptop_id" value="{{ request('laptop_id') }}">
        @elseif(request('from_cart'))
            <input type="hidden" name="from_cart" value="true">
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Kolom Kiri: Form Alamat -->
            <div class="lg:col-span-2">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        Alamat Pengiriman
                    </h2>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima</label>
                            <input type="text" name="receiver_name" value="{{ Auth::user()->name }}" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp / HP <span class="text-red-500">*</span></label>
                            <input type="number" name="phone" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900" placeholder="08xxxxxxxxxx" value="{{ Auth::user()->phone }}" required>
                            <p class="text-xs text-gray-500 mt-1">Penting untuk konfirmasi pengiriman.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="address" rows="3" class="w-full rounded-xl border-gray-200 focus:border-gray-900 focus:ring-gray-900" placeholder="Nama Jalan, No Rumah, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos" required>{{ Auth::user()->address }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Ringkasan Pesanan</h3>

                    <div class="space-y-4 mb-6">
                        @php $grandTotal = 0; @endphp

                        @if(isset($items))
                            @foreach($items as $item)
                                @php
                                    // Logic handle beda struktur data (Cart vs Laptop Model)
                                    $product = $item->laptop ?? $item;
                                    $qty = $item->quantity ?? 1;
                                    $subtotal = $product->price * $qty;
                                    $grandTotal += $subtotal;
                                @endphp
                                <div class="flex gap-4">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                                    @endif
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-900 line-clamp-1">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $qty }} Barang x Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-gray-900">Total Tagihan</span>
                            <span class="font-bold text-xl text-blue-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 rounded-xl shadow-lg shadow-gray-900/20 transition-all">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
