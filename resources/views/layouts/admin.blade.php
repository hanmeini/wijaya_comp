<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Konfigurasi Custom Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        dark: '#1E293B',
                        primary: '#0F172A',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar { -ms-overflow-style: none;  scrollbar-width: none; }
    </style>
</head>
<body class="text-gray-800 antialiased">

    <div class="flex h-screen overflow-hidden bg-gray-100">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white border-r border-gray-200 fixed h-full z-30 hidden md:block">
            <div class="h-full flex flex-col">
                <!-- Logo -->
                <div class="flex items-center justify-center h-20 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="bg-gray-900 text-white p-2 rounded-lg">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h1 class="text-xl font-bold text-gray-800 tracking-tight">Wijaya Comp</h1>
                    </div>
                </div>

                <!-- Menu Items -->
                <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900 text-white shadow-lg shadow-gray-900/20' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-th-large w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-gray-400' }}"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-6">Master Data</p>

                    <a href="{{ route('admin.products.index') }}"
                       class="flex items-center px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-gray-900 text-white shadow-lg shadow-gray-900/20' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-laptop w-5 h-5 mr-3 {{ request()->routeIs('admin.products.*') ? 'text-white' : 'text-gray-400' }}"></i>
                        <span class="font-medium">Data Laptop</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-gray-900 text-white shadow-lg shadow-gray-900/20' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-users w-5 h-5 mr-3 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-gray-400' }}"></i>
                        <span class="font-medium">Pelanggan</span>
                    </a>

                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-6">Transaksi</p>

                    <a href="{{ route('admin.orders.index') }}"
                       class="flex items-center px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-gray-900 text-white shadow-lg shadow-gray-900/20' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-shopping-bag w-5 h-5 mr-3 {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'text-gray-400' }}"></i>
                        <span class="font-medium">Pesanan</span>
                        <!-- Badge Notif Dummy -->
                        @php $pendingCount = \App\Models\Order::where('status', 'waiting_confirmation')->count(); @endphp
                        @if($pendingCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </div>

                <!-- User Profile Bottom -->
                <div class="border-t border-gray-100 p-4">
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0F172A&color=fff" class="w-10 h-10 rounded-full border-2 border-white shadow-sm" alt="Admin">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">Administrator</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 ml-0 md:ml-64 h-full overflow-y-auto bg-gray-100">
            <!-- Top Bar Mobile -->
            <div class="md:hidden bg-white p-4 flex justify-between items-center shadow-sm sticky top-0 z-20">
                <div class="font-bold text-lg">LaptopStore</div>
                <button class="text-gray-600"><i class="fas fa-bars"></i></button>
            </div>

            <!-- Content Wrapper -->
            <div class="p-6 md:p-8 max-w-7xl mx-auto">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
