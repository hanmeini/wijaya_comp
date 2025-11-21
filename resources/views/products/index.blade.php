@extends('layouts.app')

@section('content')
<!-- Header Katalog -->
<div class="bg-white border-b border-slate-200 py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-3xl font-bold text-dark mb-2">All Products</h1>
        <p class="text-slate-500">Temukan laptop impianmu dari koleksi terbaik kami.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-col lg:flex-row gap-10">

        <!-- Sidebar Filter -->
        <aside class="w-full lg:w-64 flex-shrink-0 space-y-8">
            <!-- Search -->
            <div>
                <h3 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider">Search</h3>
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Type to search..."
                               class="w-full border border-slate-200 py-2.5 pl-4 pr-10 text-sm focus:border-dark focus:ring-0 outline-none transition-colors rounded-lg">
                        <button class="absolute right-3 top-2.5 text-slate-400 hover:text-dark">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Filter Condition -->
            <div>
                <h3 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider">Condition</h3>
                <div class="space-y-2">
                    <a href="{{ route('products.index') }}" class="block text-sm {{ !request('condition') ? 'text-primary font-bold' : 'text-slate-500 hover:text-dark' }}">All Conditions</a>
                    <a href="{{ route('products.index', ['condition' => 'new']) }}" class="block text-sm {{ request('condition') == 'new' ? 'text-primary font-bold' : 'text-slate-500 hover:text-dark' }}">New (Baru)</a>
                    <a href="{{ route('products.index', ['condition' => 'used']) }}" class="block text-sm {{ request('condition') == 'used' ? 'text-primary font-bold' : 'text-slate-500 hover:text-dark' }}">Used (Bekas)</a>
                </div>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="flex-grow">
            <!-- Sort & Info -->
            <div class="flex justify-between items-center mb-6 lg:mb-8">
                <p class="text-slate-500 text-xs lg:text-sm">Showing {{ $laptops->count() }} results</p>
                <select onchange="window.location.href=this.value" class="border-none text-xs lg:text-sm font-bold text-dark focus:ring-0 cursor-pointer bg-transparent text-right">
                    <option value="{{ route('products.index', array_merge(request()->all(), ['sort' => 'latest'])) }}">Latest</option>
                    <option value="{{ route('products.index', array_merge(request()->all(), ['sort' => 'price_asc'])) }}">Price: Low to High</option>
                    <option value="{{ route('products.index', array_merge(request()->all(), ['sort' => 'price_desc'])) }}">Price: High to Low</option>
                </select>
            </div>

            <!-- GRID UTAMA: grid-cols-2 (Mobile) -> grid-cols-3 (Desktop) -->
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-8">
                @forelse($laptops as $laptop)
                    <div class="group flex flex-col h-full">
                        <!-- Image Container -->
                        <!-- Tinggi gambar disesuaikan untuk mobile (h-36 atau h-40) -->
                        <div class="relative h-40 lg:h-64 bg-slate-50 overflow-hidden mb-3 rounded-xl border border-slate-100">
                            @if($laptop->condition == 'new')
                                <span class="absolute top-2 left-2 bg-dark text-white text-[9px] lg:text-[10px] font-bold px-2 py-1 uppercase tracking-wider z-10 rounded-md">New</span>
                            @else
                                <span class="absolute top-2 left-2 bg-slate-200 text-slate-600 text-[9px] lg:text-[10px] font-bold px-2 py-1 uppercase tracking-wider z-10 rounded-md">Used</span>
                            @endif

                            <a href="{{ route('product.detail', $laptop->slug) }}" class="block w-full h-full">
                                @if($laptop->image)
                                    <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fas fa-laptop text-3xl lg:text-4xl"></i></div>
                                @endif
                            </a>

                            <!-- Tombol Add Cart (Overlay) -->
                            <div class="absolute bottom-0 left-0 w-full p-2 lg:p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                <form action="{{ route('cart.store', $laptop->id) }}" method="POST">
                                    @csrf
                                    <button class="w-full bg-dark text-white py-2 lg:py-3 text-xs lg:text-sm font-bold hover:bg-primary transition-colors rounded-lg shadow-lg">
                                        + Cart
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Info Produk -->
                        <div>
                            <h3 class="text-sm lg:text-lg font-bold text-dark mb-1 leading-tight">
                                <a href="{{ route('product.detail', $laptop->slug) }}" class="hover:text-primary transition-colors line-clamp-2">
                                    {{ $laptop->name }}
                                </a>
                            </h3>
                            <p class="text-slate-500 text-sm font-semibold">Rp {{ number_format($laptop->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="inline-block p-4 rounded-full bg-slate-50 mb-3">
                            <i class="fas fa-search text-slate-300 text-2xl"></i>
                        </div>
                        <p class="text-slate-400 text-sm">Tidak ada produk yang ditemukan.</p>
                        <a href="{{ route('products.index') }}" class="text-dark font-bold hover:underline mt-2 inline-block text-sm">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $laptops->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection
