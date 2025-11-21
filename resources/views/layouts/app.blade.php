<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaptopStore - Gadget Pilihan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        primary: {
                            DEFAULT: '#0f766e', // Teal 700
                            dark: '#115e59',    // Teal 800
                            light: '#14b8a6',   // Teal 500
                        },
                        dark: '#1e293b',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }

        /* Transisi Sidebar */
        .sidebar-enter { transform: translateX(0); }
        .sidebar-exit { transform: translateX(100%); }
        .backdrop-enter { opacity: 1; pointer-events: auto; }
        .backdrop-exit { opacity: 0; pointer-events: none; }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-slate-50 text-slate-600">

    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">

                <!-- 1. Logo & Brand -->
                <div class="flex-shrink-0 flex items-center gap-3 group cursor-pointer" onclick="window.location.href='/'">
                    <div class="bg-black text-white p-2.5 rounded-xl shadow-lg shadow-black/30 group-hover:scale-105 transition-transform">
                        <i class="fas fa-laptop-code text-lg"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-dark group-hover:text-primary transition-colors">Wijaya Comp</span>
                </div>

                <!-- 2. Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                       class="text-sm font-bold transition-colors {{ request()->routeIs('home') ? 'text-primary' : 'text-slate-500 hover:text-dark' }}">
                       Beranda
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="text-sm font-bold transition-colors {{ request()->routeIs('products.*') ? 'text-primary' : 'text-slate-500 hover:text-dark' }}">
                       Katalog
                    </a>
                    <a href="{{ url('/#tentang-kami') }}" class="text-sm font-bold text-slate-500 hover:text-dark transition-colors">
                        Tentang Kami
                    </a>
                    <a href="{{ url('/#testimoni') }}" class="text-sm font-bold text-slate-500 hover:text-dark transition-colors">
                        Testimoni
                    </a>
                    <a href="#" class="text-sm font-bold text-slate-500 hover:text-dark transition-colors">
                        Bantuan
                    </a>
                </div>

                <!-- 3. Desktop Auth & Cart -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <!-- Icon Keranjang -->
                        <a href="{{ route('cart.index') }}" class="relative text-slate-400 hover:text-primary transition-colors group p-2">
                            <i class="fas fa-shopping-cart text-xl group-hover:-translate-y-0.5 transition-transform"></i>
                            @php $cartCount = \App\Models\Cart::where('user_id', Auth::id())->count(); @endphp
                            @if($cartCount > 0)
                                <span class="absolute top-0 right-0 bg-orange-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white shadow-sm">{{ $cartCount }}</span>
                            @endif
                        </a>

                        <!-- User Dropdown (Click Trigger) -->
                        <div class="relative">
                            <button onclick="toggleDropdown('user-dropdown')" class="flex items-center gap-3 text-sm font-bold text-dark hover:text-primary transition-colors focus:outline-none p-1 rounded-full hover:bg-slate-50">
                                <span class="hidden lg:block text-right leading-tight">
                                    <span class="block text-[10px] text-slate-400 font-normal">Halo,</span>
                                    {{ Auth::user()->name }}
                                </span>
                                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0f766e&color=fff" class="w-10 h-10 rounded-full ring-2 ring-slate-100 hover:ring-primary transition-all">
                                <i class="fas fa-chevron-down text-xs text-slate-400 ml-1"></i>
                            </button>

                            <!-- Dropdown Content -->
                            <div id="user-dropdown" class="absolute right-0 mt-4 w-56 bg-white rounded-2xl shadow-xl py-2 border border-slate-100 hidden animate-fade-in-down origin-top-right z-50">
                                <div class="px-4 py-3 border-b border-slate-50 bg-slate-50/50 mb-2">
                                    <p class="text-sm font-bold text-dark truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                <a href="{{ route('profile.index') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-primary font-medium transition-colors">
                                    <i class="fas fa-user-circle w-4 mr-2 text-slate-400"></i> Profil Saya
                                </a>

                                @if(Auth::user()->role == 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-primary font-medium transition-colors">
                                        <i class="fas fa-tachometer-alt w-4 mr-2 text-slate-400"></i> Dashboard
                                    </a>
                                @endif

                                <a href="{{ route('my-orders.index') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-primary font-medium transition-colors">
                                    <i class="fas fa-box-open w-4 mr-2 text-slate-400"></i> Pesanan Saya
                                </a>

                                <div class="border-t border-slate-100 my-2"></div>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 hover:text-red-600 font-medium transition-colors flex items-center">
                                        <i class="fas fa-sign-out-alt w-4 mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-500 hover:text-dark transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-dark text-white text-sm font-bold px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-primary/25 hover:shadow-primary/40 transform hover:-translate-y-0.5">
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- 4. Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-4">
                    @auth
                        <!-- Cart Icon Mobile -->
                        <a href="{{ route('cart.index') }}" class="relative text-slate-500 hover:text-primary transition-colors">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-[9px] font-bold w-4 h-4 flex items-center justify-center rounded-full border border-white">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endauth

                    <button onclick="toggleSidebar()" class="text-slate-600 hover:text-primary focus:outline-none p-2">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- 5. Mobile Sidebar Overlay & Menu -->
    <div id="mobile-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/20 backdrop-blur-sm z-[60] opacity-0 pointer-events-none transition-opacity duration-300"></div>

    <div id="mobile-sidebar" class="fixed top-0 right-0 w-[280px] h-full bg-white shadow-2xl z-[70] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
        <!-- Sidebar Header -->
        <div class="flex items-center justify-between p-5 border-b border-slate-100">
            <span class="font-bold text-lg text-dark">Menu</span>
            <button onclick="toggleSidebar()" class="w-8 h-8 rounded-full bg-slate-50 text-slate-500 flex items-center justify-center hover:bg-slate-100 hover:text-red-500 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Sidebar Body -->
        <div class="flex-1 overflow-y-auto py-4 px-4 space-y-1">
            <!-- Link Beranda (Active Logic) -->

            <a href="{{ route('profile.index') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-primary font-medium transition-colors">
                <i class="fas fa-user-circle w-4 mr-2 text-slate-400"></i> Profil Saya
            </a>
            <a href="{{ route('home') }}"
               class="block px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-primary/5 text-primary' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-home w-6 text-center mr-2"></i> Beranda
            </a>

            <!-- Link Katalog (Active Logic) -->
            <a href="{{ route('products.index') }}"
               class="block px-4 py-3 rounded-xl text-sm font-bold {{ request()->routeIs('products.*') ? 'bg-primary/5 text-primary' : 'text-slate-600 hover:bg-slate-50' }}">
                <i class="fas fa-th-large w-6 text-center mr-2"></i> Katalog Produk
            </a>

            <!-- Link Tentang Kami (Anchor Link + Auto Close) -->
            <a href="{{ url('/#tentang-kami') }}" onclick="toggleSidebar()" class="block px-4 py-3 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-primary">
                <i class="fas fa-info-circle w-6 text-center mr-2"></i> Tentang Kami
            </a>

            <!-- Link Bantuan -->
            <a href="#" class="block px-4 py-3 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-primary">
                <i class="fas fa-question-circle w-6 text-center mr-2"></i> Bantuan
            </a>

            <div class="my-4 border-t border-slate-100"></div>

            @auth
                <div class="bg-slate-50 rounded-xl p-4 mb-2">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0f766e&color=fff" class="w-10 h-10 rounded-full">
                        <div class="overflow-hidden">
                            <p class="text-sm font-bold text-dark truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center mb-2 bg-white border border-slate-200 text-slate-700 py-2 rounded-lg font-bold text-xs hover:border-primary hover:text-primary transition-colors">
                            Dashboard Admin
                        </a>
                    @endif

                    <a href="{{ route('my-orders.index') }}" class="block w-full text-center bg-primary text-white py-2 rounded-lg font-bold text-xs shadow-lg shadow-primary/20 hover:bg-primary-dark transition-colors">
                        Pesanan Saya
                    </a>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-3 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 flex items-center transition-colors">
                        <i class="fas fa-sign-out-alt w-6 text-center mr-2"></i> Logout
                    </button>
                </form>
            @else
                <div class="flex flex-col gap-3 mt-2">
                    <a href="{{ route('login') }}" class="w-full text-center py-3 rounded-xl border-2 border-slate-200 text-slate-600 font-bold hover:border-primary hover:text-primary transition-colors">
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}" class="w-full text-center py-3 rounded-xl bg-primary text-white font-bold hover:bg-primary-dark shadow-lg shadow-primary/20 transition-colors">
                        Daftar Sekarang
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Content -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-6">
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-xl flex items-center shadow-sm animate-fade-in-down">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
             <div class="max-w-7xl mx-auto px-4 mt-6">
                <div class="bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl flex items-center shadow-sm animate-fade-in-down">
                    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Clean -->
    <footer class="bg-white border-t border-slate-200 pt-16 pb-8 mt-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="bg-primary text-white p-1.5 rounded-lg">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <span class="font-bold text-xl text-dark">LaptopStore</span>
                    </div>
                    <p class="text-slate-500 text-sm leading-relaxed max-w-sm">
                        Platform jual beli laptop terpercaya dengan kurasi produk terbaik. Kami menjamin kualitas, garansi, dan pengalaman belanja yang aman.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-dark mb-6">Menu</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li><a href="{{ url('/#tentang-kami') }}" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-primary transition-colors">Katalog Produk</a></li>
                        <li><a href="#" class="hover:text-primary transition-colors">Cek Resi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-dark mb-6">Bantuan</h4>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li class="flex items-center gap-3"><i class="fab fa-whatsapp text-green-500 text-lg"></i> 0812-3456-7890</li>
                        <li class="flex items-center gap-3"><i class="far fa-envelope text-primary text-lg"></i> help@laptop.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-100 pt-8 text-center">
                <p class="text-slate-400 text-sm">&copy; {{ date('Y') }} LaptopStore. Clean & Professional.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Toggle Desktop Dropdown
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        // Close Dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const button = e.target.closest('button');
            const dropdown = document.getElementById('user-dropdown');

            if (dropdown && !dropdown.classList.contains('hidden')) {
                // If clicking outside the button and the dropdown itself
                if (!button || !button.getAttribute('onclick')?.includes('toggleDropdown')) {
                    if (!e.target.closest('#user-dropdown')) {
                        dropdown.classList.add('hidden');
                    }
                }
            }
        });

        // Toggle Mobile Sidebar
        function toggleSidebar() {
            const backdrop = document.getElementById('mobile-backdrop');
            const sidebar = document.getElementById('mobile-sidebar');

            if (sidebar.classList.contains('translate-x-full')) {
                // Open
                sidebar.classList.remove('translate-x-full');
                sidebar.classList.add('translate-x-0');
                backdrop.classList.remove('pointer-events-none', 'opacity-0');
                backdrop.classList.add('pointer-events-auto', 'opacity-100');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            } else {
                // Close
                sidebar.classList.add('translate-x-full');
                sidebar.classList.remove('translate-x-0');
                backdrop.classList.remove('pointer-events-auto', 'opacity-100');
                backdrop.classList.add('pointer-events-none', 'opacity-0');
                document.body.style.overflow = 'auto'; // Enable scrolling
            }
        }
    </script>

</body>
</html>
