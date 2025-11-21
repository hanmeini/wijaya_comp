@extends('layouts.app')

@section('content')
<!-- 1. Hero Section (Kembali ke Desain Elegan/Foto Asli) -->
<section class="relative bg-slate-50 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 min-h-[600px]">

            <!-- Left: Text Content -->
            <div class="flex flex-col justify-center px-6 py-20 lg:px-12 z-10 relative">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-primary text-xs font-bold tracking-wide uppercase mb-6 w-fit">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    Koleksi 2024 Tersedia
                </div>

                <h1 class="text-5xl lg:text-7xl font-extrabold text-dark leading-tight mb-6">
                    Kerja Keras.<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-emerald-800">Main Puas.</span>
                </h1>

                <p class="text-slate-500 text-lg mb-8 max-w-md leading-relaxed">
                    Tingkatkan produktivitas dengan laptop performa tinggi. Desain premium untuk profesional, harga masuk akal untuk semua.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#katalog" class="px-8 py-4 bg-dark text-white font-bold rounded-none hover:bg-primary transition-all text-center shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        Mulai Belanja
                    </a>
                    <a href="#tentang-kami" class="px-8 py-4 bg-white border border-slate-300 text-dark font-bold rounded-none hover:bg-slate-50 transition-all text-center">
                        Tentang Kami
                    </a>
                </div>
            </div>

            <!-- Right: Image (Full Cover - Elegan) -->
            <div class="relative h-96 lg:h-auto overflow-hidden group">
                <img src="https://images.unsplash.com/photo-1661961110218-35af7210f803?q=80&w=2070&auto=format&fit=crop"
                     alt="Hero Laptop"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">

                <!-- Overlay Gradient Halus -->
                <div class="absolute inset-0 bg-gradient-to-r from-slate-50/30 via-transparent to-transparent lg:via-transparent"></div>
                <div class="absolute inset-0 bg-dark/5 group-hover:bg-transparent transition-colors duration-500"></div>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter Section (Floating) -->
<section class="relative z-30 -mt-12 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white p-3 rounded-3xl shadow-xl border border-slate-100">
            <form action="{{ route('home') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                <div class="flex-grow relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari MacBook, ThinkPad, atau spesifikasi..."
                           class="w-full pl-12 pr-4 py-4 bg-slate-50 text-dark rounded-2xl border border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder-slate-400 font-medium outline-none">
                </div>
                <div class="md:w-56 relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-filter text-slate-400"></i>
                    </div>
                    <select name="condition" onchange="this.form.submit()"
                            class="w-full pl-12 pr-10 py-4 bg-slate-50 text-dark rounded-2xl border border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 appearance-none cursor-pointer font-medium outline-none">
                        <option value="all" {{ request('condition') == 'all' ? 'selected' : '' }}>Semua Kondisi</option>
                        <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>Baru (New)</option>
                        <option value="used" {{ request('condition') == 'used' ? 'selected' : '' }}>Bekas (Second)</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-5 top-1/2 transform -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                </div>
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-2xl font-bold transition-all shadow-lg shadow-primary/20 hover:shadow-primary/40">
                    Cari
                </button>
            </form>
        </div>
    </div>
</section>

<!-- 2. Kategori Pilihan (Mobile Slider Auto) -->
<section class="py-16 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-bold text-dark">Kategori Pilihan</h2>
                <p class="text-slate-500 text-sm">Cari laptop sesuai kebutuhanmu</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-bold text-primary hover:text-primary-dark transition-colors hidden md:block">
                Lihat Semua &rarr;
            </a>
        </div>
        <!-- Mobile: Single-image-per-slide slider (visible only on small screens) -->
        <div id="category-slider-mobile" class="md:hidden flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-4">
            <!-- Slide 1: Gaming -->
            <div class="min-w-[85%] snap-center relative group overflow-hidden rounded-3xl bg-slate-100">
                <a href="{{ route('products.index', ['search' => 'gaming']) }}" class="block h-64 w-full relative rounded-3xl overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?q=80&w=2042&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-90 group-hover:opacity-100 rounded-3xl">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent rounded-3xl"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <span class="inline-block px-3 py-1 bg-red-600 text-white text-[10px] font-bold uppercase tracking-wider rounded-full mb-2">High Performance</span>
                        <h3 class="text-2xl font-bold text-white">Laptop Gaming</h3>
                    </div>
                </a>
            </div>

            <!-- Slide 2: Ultrabook -->
            <div class="min-w-[85%] snap-center relative group overflow-hidden rounded-3xl bg-slate-100">
                <a href="{{ route('products.index', ['search' => 'macbook']) }}" class="block h-64 w-full relative rounded-3xl overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fGxhcHRvcHxlbnwwfHwwfHx8MA%3D%3D" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 rounded-3xl">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent rounded-3xl"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h3 class="text-xl font-bold text-white">Tipis & Ringan</h3>
                        <p class="text-gray-300 text-xs">Cocok untuk WFH & Pelajar</p>
                    </div>
                </a>
            </div>

            <!-- Slide 3: Budget -->
            <div class="min-w-[85%] snap-center relative group overflow-hidden rounded-3xl bg-slate-100">
                <a href="{{ route('products.index', ['condition' => 'used']) }}" class="block h-64 w-full relative rounded-3xl overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 rounded-3xl">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent rounded-3xl"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h3 class="text-xl font-bold text-white">Hemat Budget</h3>
                        <p class="text-gray-300 text-xs">Laptop Second Berkualitas</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Desktop: Grid biasa (hidden on mobile) -->
        <div id="category-slider-desktop" class="hidden md:grid md:grid-cols-3 gap-4 overflow-visible">

            <!-- Card 1: Gaming -->
            <div class="md:col-span-2 relative group overflow-hidden rounded-3xl bg-slate-100">
                <a href="{{ route('products.index', ['search' => 'gaming']) }}" class="block h-64 md:h-[400px] w-full relative rounded-3xl overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?q=80&w=2042&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-90 group-hover:opacity-100 rounded-3xl">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent rounded-3xl"></div>
                    <div class="absolute bottom-0 left-0 p-6 md:p-8 w-full">
                        <span class="inline-block px-3 py-1 bg-red-600 text-white text-[10px] font-bold uppercase tracking-wider rounded-full mb-2">High Performance</span>
                        <h3 class="text-2xl md:text-3xl font-bold text-white">Laptop Gaming</h3>
                        <p class="text-gray-300 text-sm mt-1 hidden md:block">Libas semua game berat rata kanan.</p>
                    </div>
                </a>
            </div>

            <div class="flex flex-col gap-4">
                <!-- Card 2: Ultrabook -->
                <div class="relative group overflow-hidden rounded-3xl bg-slate-100 flex-1">
                    <a href="{{ route('products.index', ['search' => 'macbook']) }}" class="block h-full w-full relative rounded-3xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fGxhcHRvcHxlbnwwfHwwfHx8MA%3D%3D" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 rounded-3xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent rounded-3xl"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h3 class="text-xl font-bold text-white">Tipis & Ringan</h3>
                            <p class="text-gray-300 text-xs">Cocok untuk WFH & Pelajar</p>
                        </div>
                    </a>
                </div>
                <!-- Card 3: Budget -->
                <div class="relative group overflow-hidden rounded-3xl bg-slate-100 flex-1">
                    <a href="{{ route('products.index', ['condition' => 'used']) }}" class="block h-full w-full relative rounded-3xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 rounded-3xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent rounded-3xl"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h3 class="text-xl font-bold text-white">Hemat Budget</h3>
                            <p class="text-gray-300 text-xs">Laptop Second Berkualitas</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Swipe Indicator -->
        <div class="flex justify-center gap-2 mt-2 md:hidden">
            <div class="w-2 h-2 rounded-full bg-primary"></div>
            <div class="w-2 h-2 rounded-full bg-slate-200"></div>
            <div class="w-2 h-2 rounded-full bg-slate-200"></div>
        </div>
    </div>
</section>

<!-- 3. Produk Terbaru (2 Kolom di Mobile) -->
<section id="katalog" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-dark mb-3">Pendatang Baru 🔥</h2>
            <p class="text-slate-500">Stok terbatas! Produk terbaru yang baru saja mendarat di gudang kami.</p>
        </div>

        <!-- Grid: grid-cols-2 (Mobile) -> grid-cols-4 (Desktop) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-8">
            @foreach($latestLaptops as $laptop)
                <div class="group bg-white rounded-2xl p-3 md:p-4 transition-all hover:shadow-xl border border-slate-100 flex flex-col h-full">
                    <!-- Image -->
                    <div class="relative aspect-square bg-slate-50 rounded-xl overflow-hidden mb-3 flex items-center justify-center">
                        @if($laptop->condition == 'new')
                            <span class="absolute top-2 left-2 bg-dark text-white text-[9px] md:text-[10px] font-bold px-2 py-1 rounded md:rounded-md uppercase tracking-wider z-10">Baru</span>
                        @else
                            <span class="absolute top-2 left-2 bg-orange-500 text-white text-[9px] md:text-[10px] font-bold px-2 py-1 rounded md:rounded-md uppercase tracking-wider z-10">Second</span>
                        @endif

                        <a href="{{ route('product.detail', $laptop->slug) }}" class="block w-full h-full">
                            @if($laptop->image)
                                <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fas fa-laptop text-3xl md:text-4xl"></i></div>
                            @endif
                        </a>
                    </div>

                    <!-- Info -->
                    <div class="flex flex-col flex-grow">
                        <h3 class="text-sm md:text-lg font-bold text-dark mb-1 leading-tight">
                            <a href="{{ route('product.detail', $laptop->slug) }}" class="hover:text-primary transition-colors line-clamp-2">{{ $laptop->name }}</a>
                        </h3>
                        <p class="text-slate-500 text-xs line-clamp-1 mb-2 hidden md:block">{{ $laptop->description }}</p>

                        <div class="mt-auto">
                            <p class="text-sm md:text-base font-extrabold text-dark mb-2">Rp {{ number_format($laptop->price, 0, ',', '.') }}</p>

                            <!-- Tombol Mobile: Icon Cart -->
                            <div class="md:hidden">
                                <form action="{{ route('cart.store', $laptop->id) }}" method="POST">
                                    @csrf
                                    <button class="w-full bg-primary/10 text-primary hover:bg-primary hover:text-white py-2 rounded-lg text-xs font-bold transition-colors flex items-center justify-center gap-1">
                                        <i class="fas fa-plus"></i> Keranjang
                                    </button>
                                </form>
                            </div>

                            <!-- Tombol Desktop: Full Button -->
                            <div class="hidden md:block">
                                <form action="{{ route('cart.store', $laptop->id) }}" method="POST">
                                    @csrf
                                    <button class="w-full bg-dark text-white py-2.5 rounded-lg text-sm font-bold hover:bg-primary transition-colors">
                                        + Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-slate-300 text-dark font-bold rounded-xl hover:bg-slate-50 hover:border-dark transition-all shadow-sm">
                Lihat Semua Produk <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- 4. Tentang Kami (Baru) -->
<section id="tentang-kami" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <div class="absolute inset-0 bg-primary/10 rounded-3xl transform rotate-3"></div>
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop"
                     alt="Tim Kami"
                     class="relative rounded-3xl shadow-2xl transform -rotate-2 hover:rotate-0 transition-transform duration-500">
            </div>
            <div>
                <span class="text-primary font-bold uppercase tracking-wider text-sm mb-2 block">Tentang LaptopStore</span>
                <h2 class="text-3xl md:text-4xl font-bold text-dark mb-6">Solusi Gadget Terpercaya Sejak 2024</h2>
                <div class="space-y-4 text-slate-500 leading-relaxed">
                    <p>
                        Kami hadir untuk mempermudah kamu mendapatkan laptop berkualitas tanpa rasa khawatir. Berawal dari toko kecil, kini kami melayani pengiriman ke seluruh Indonesia dengan standar *quality control* yang ketat.
                    </p>
                    <p>
                        Setiap unit, baik baru maupun *second*, telah melalui proses pengecekan 20 titik untuk memastikan performa maksimal saat sampai di tanganmu.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-6 mt-8">
                    <div class="text-center">
                        <h4 class="text-2xl font-bold text-dark">1k+</h4>
                        <p class="text-xs text-slate-500 uppercase mt-1">Terjual</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-2xl font-bold text-dark">4.9</h4>
                        <p class="text-xs text-slate-500 uppercase mt-1">Rating</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-2xl font-bold text-dark">24h</h4>
                        <p class="text-xs text-slate-500 uppercase mt-1">Support</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Testimoni (Baru) -->
<section id="testimoni" class="py-20 bg-slate-50 relative overflow-hidden">
    <!-- Pattern BG -->
    <div class="absolute top-0 right-0 opacity-5">
        <i class="fas fa-quote-right text-9xl"></i>
    </div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-dark mb-3">Kata Mereka ❤️</h2>
            <p class="text-slate-500">Apa kata pelanggan yang sudah belanja di LaptopStore?</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Review 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex text-yellow-400 mb-4 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-slate-600 mb-6 text-sm leading-relaxed">"Awalnya ragu beli laptop second online, tapi pas nyampe barangnya mulus banget kayak baru! Packing kayu super aman."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">R</div>
                    <div>
                        <h4 class="text-sm font-bold text-dark">Rizky A.</h4>
                        <p class="text-xs text-slate-400">Mahasiswa IT</p>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex text-yellow-400 mb-4 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-slate-600 mb-6 text-sm leading-relaxed">"Pelayanan admin fast response banget. Konsultasi spek dilayani sabar sampai nemu yang pas buat editing. Mantap!"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 font-bold">S</div>
                    <div>
                        <h4 class="text-sm font-bold text-dark">Sarah Putri</h4>
                        <p class="text-xs text-slate-400">Desainer Grafis</p>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex text-yellow-400 mb-4 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <p class="text-slate-600 mb-6 text-sm leading-relaxed">"Harga bersaing banget dibanding toko sebelah. Udah dapet bonus tas & mouse lagi. Recommended seller!"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">B</div>
                    <div>
                        <h4 class="text-sm font-bold text-dark">Budi Santoso</h4>
                        <p class="text-xs text-slate-400">Wiraswasta</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Features Strip -->
<section class="py-12 bg-dark text-white border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="p-2">
                <i class="fas fa-truck-fast text-3xl mb-3 text-primary-light"></i>
                <h4 class="font-bold text-sm">Gratis Ongkir</h4>
                <p class="text-slate-400 text-xs">Area Jabodetabek</p>
            </div>
            <div class="p-2">
                <i class="fas fa-shield-check text-3xl mb-3 text-primary-light"></i>
                <h4 class="font-bold text-sm">Garansi Resmi</h4>
                <p class="text-slate-400 text-xs">100% Original</p>
            </div>
            <div class="p-2">
                <i class="fas fa-arrows-rotate text-3xl mb-3 text-primary-light"></i>
                <h4 class="font-bold text-sm">7 Hari Tukar</h4>
                <p class="text-slate-400 text-xs">Jika barang cacat</p>
            </div>
            <div class="p-2">
                <i class="fas fa-headset text-3xl mb-3 text-primary-light"></i>
                <h4 class="font-bold text-sm">CS 24/7</h4>
                <p class="text-slate-400 text-xs">Siap membantu</p>
            </div>
        </div>
    </div>
</section>

<!-- Scripts for Auto Scroll Slider -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Logic Auto Scroll untuk Slider Kategori di Mobile
        const slider = document.getElementById('category-slider');
        let scrollAmount = 0;
        let scrollStep = 1;
        let direction = 1; // 1 = kanan, -1 = kiri
        let isPaused = false;

        // Pause auto scroll saat disentuh user
        slider.addEventListener('touchstart', () => isPaused = true);
        slider.addEventListener('touchend', () => setTimeout(() => isPaused = false, 3000));
        slider.addEventListener('mouseenter', () => isPaused = true);
        slider.addEventListener('mouseleave', () => isPaused = false);

        function autoScroll() {
            // Hanya jalankan di mobile (layar kecil)
            if (window.innerWidth >= 768 || isPaused) return;

            if (direction === 1) {
                slider.scrollLeft += scrollStep;
                // Jika mentok kanan, balik arah
                if (slider.scrollLeft >= (slider.scrollWidth - slider.clientWidth - 1)) {
                    direction = -1;
                }
            } else {
                slider.scrollLeft -= scrollStep;
                // Jika mentok kiri, balik arah
                if (slider.scrollLeft <= 0) {
                    direction = 1;
                }
            }
        }

        // Kecepatan scroll (makin kecil ms, makin halus tapi cepat)
        setInterval(autoScroll, 30);
    });
</script>

<!-- CSS Animation -->
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }

    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    .animate-bounce-slow { animation: bounce-slow 3s infinite; }
</style>
@endsection
