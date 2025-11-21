@extends('layouts.auth')

@section('content')
    <!-- Header Form -->
    <div class="text-center lg:text-left">
        <div class="flex justify-center lg:justify-start mb-6">
            <div class="bg-gray-900 text-white p-2 rounded-xl inline-flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Selamat Datang Kembali! 👋</h2>
        <p class="mt-2 text-sm text-gray-500">Silakan masuk untuk melanjutkan belanja atau cek pesananmu.</p>
    </div>

    <!-- Error Message -->
    @if($errors->any())
        <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm flex items-center gap-2 border border-red-100">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Form Login -->
    <form class="mt-8 space-y-5" action="{{ route('login.post') }}" method="POST">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
            <input id="email" name="email" type="email" required
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 transition-all outline-none text-sm"
                placeholder="nama@email.com" value="{{ old('email') }}">
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                <a href="#" class="text-xs font-medium text-blue-600 hover:text-blue-500">Lupa sandi?</a>
            </div>
            <input id="password" name="password" type="password" required
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 transition-all outline-none text-sm"
                placeholder="••••••••">
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300 rounded">
            <label for="remember-me" class="ml-2 block text-sm text-gray-600">Ingat saya</label>
        </div>

        <!-- Button Submit -->
        <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all transform hover:scale-[1.02]">
            Masuk Sekarang
        </button>
    </form>

    <!-- Divider -->
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-white text-gray-500">Atau</span>
        </div>
    </div>

    <!-- Social Login (Dummy Style) -->
    <div class="grid grid-cols-2 gap-3">
        <button class="flex items-center justify-center w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="h-5 w-5 mr-2" alt="Google">
            Google
        </button>
        <button class="flex items-center justify-center w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
            <img src="https://www.svgrepo.com/show/448224/facebook.svg" class="h-5 w-5 mr-2" alt="Facebook">
            Facebook
        </button>
    </div>

    <!-- Register Link -->
    <p class="mt-8 text-center text-sm text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-gray-900 hover:text-blue-600 transition-colors border-b-2 border-transparent hover:border-blue-600 pb-0.5">
            Daftar Gratis
        </a>
    </p>
@endsection
