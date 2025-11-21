<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - LaptopStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom Scrollbar Hide */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="h-screen bg-white overflow-hidden">

    <div class="flex w-full h-full">

        <!-- BAGIAN KIRI: Form Area -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 lg:p-12 overflow-y-auto no-scrollbar relative">
            <!-- Logo Mobile (Optional) -->
            <div class="absolute top-8 left-8 flex items-center gap-2 lg:hidden">
                <div class="bg-gray-900 text-white p-1.5 rounded-lg">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <span class="font-bold text-lg text-gray-900">LaptopStore</span>
            </div>

            <div class="w-full max-w-md space-y-8">
                @yield('content')
            </div>

            <!-- Footer Kecil -->
            <div class="absolute bottom-6 text-xs text-gray-400 hidden lg:block">
                &copy; {{ date('Y') }} LaptopStore. All rights reserved.
            </div>
        </div>

        <!-- BAGIAN KANAN: Image Area (Desktop Only) -->
        <div class="hidden lg:flex w-1/2 h-full relative bg-gray-900">
            <!-- Background Image -->
            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=2071&auto=format&fit=crop"
                 class="absolute inset-0 w-full h-full object-cover opacity-90"
                 alt="Background Laptop">

            <!-- Gradient Overlay (Black to Top) -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>

            <!-- Content Overlay -->
            <div class="absolute bottom-0 left-0 w-full p-12 text-white z-10">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-2xl shadow-2xl mb-4">
                    <p class="text-lg font-medium leading-relaxed mb-4">
                        "LaptopStore membantu saya menemukan laptop impian dengan harga yang sangat bersahabat. Prosesnya cepat, adminnya ramah, dan barangnya original!"
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name=Sarah+J&background=random" class="w-10 h-10 rounded-full border-2 border-white/50">
                        <div>
                            <h4 class="font-bold text-sm">Sarah Jenkins</h4>
                            <p class="text-xs text-gray-300">Freelance Designer</p>
                        </div>
                    </div>
                </div>

                <!-- Indikator Slider (Hiasan) -->
                <div class="flex justify-between items-end">
                    <div class="flex gap-2">
                        <div class="w-8 h-1 bg-white rounded-full"></div>
                        <div class="w-2 h-1 bg-white/50 rounded-full"></div>
                        <div class="w-2 h-1 bg-white/50 rounded-full"></div>
                    </div>
                    <p class="text-xs text-gray-400">Photo by Unsplash</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
